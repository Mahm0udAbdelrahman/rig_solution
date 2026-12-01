<?php

namespace App\Services\WorkFlow;

use App\Models\WorkFlow\Accountant;
use App\Models\WorkFlow\Bank;
use App\Models\WorkFlow\BankTransaction;
use App\Models\WorkFlow\Expense;
use App\Models\WorkFlow\Safe;
use App\Models\WorkFlow\SafeTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Keeps banks, safes and expenses in step with each other.
 *
 * The link is the chart account: every bank and every safe is mapped to a chart account, so
 * - a bank transaction whose counter account is a safe's account is a bank <-> safe transfer,
 * - a safe transaction whose counter account is a bank's account is a safe <-> bank transfer,
 * - an expense with a credit line on a safe's account was paid from that safe.
 * When the source is approved, the other side is created automatically (approved, posted, sharing the
 * same accounting entry, so nothing is booked twice). When the source is unposted, that side is removed.
 */
class CashLinkService
{
    public const SAFE_FROM_BANK = 'bank_transfer';      // safe transaction created from a bank transaction
    public const SAFE_FROM_EXPENSE = 'expense_auto';    // safe transaction created from an expense
    public const BANK_FROM_SAFE = 'safe_transfer';      // bank transaction created from a safe transaction

    public static function isAutoSafeTransaction(SafeTransaction $transaction): bool
    {
        return in_array((string)$transaction->source_type, [self::SAFE_FROM_BANK, self::SAFE_FROM_EXPENSE], true);
    }

    public static function isAutoBankTransaction(BankTransaction $transaction): bool
    {
        return (string)$transaction->source_type === self::BANK_FROM_SAFE;
    }

    /** Message shown when someone tries to unpost/delete an automatic transaction from the wrong side. */
    public static function autoSourceLabel(string $sourceType): string
    {
        return match ($sourceType) {
            self::SAFE_FROM_BANK => 'This transaction was created automatically from a bank transaction. Unpost it from the bank.',
            self::SAFE_FROM_EXPENSE => 'This transaction was created automatically from an expense. Unpost the expense instead.',
            self::BANK_FROM_SAFE => 'This transaction was created automatically from a safe transaction. Unpost it from the safe.',
            default => 'This transaction was created automatically.',
        };
    }

    /**
     * Labels for chart accounts that belong to a bank or a safe, e.g. " — Safe SAF-26-001 Main Safe",
     * so the Counter Account dropdown shows which account moves money to which bank or safe.
     */
    public static function cashAccountSuffixes(): array
    {
        $suffixes = [];
        foreach (Safe::query()->where('is_active', 1)->whereNotNull('chart_account_id')->get(['chart_account_id', 'code', 'safe_name']) as $safe) {
            $suffixes[(int)$safe->chart_account_id][] = 'Safe '.$safe->code.' '.$safe->safe_name;
        }
        foreach (Bank::query()->where('is_active', 1)->whereNotNull('chart_account_id')->get(['chart_account_id', 'code', 'bank_name']) as $bank) {
            $suffixes[(int)$bank->chart_account_id][] = 'Bank '.$bank->code.' '.$bank->bank_name;
        }

        return array_map(fn ($labels) => ' — '.implode(', ', $labels), $suffixes);
    }

    // ---------------------------------------------------------------- bank -> safe

    public function syncSafeFromBankTransaction(BankTransaction $transaction): void
    {
        if ((string)$transaction->source_type !== 'manual' && (string)$transaction->source_type !== '') {
            return; // only hand-entered bank transactions are transfers
        }

        $safe = $this->findSafeByAccount((int)$transaction->counter_account_id);
        if (!$safe) {
            $this->removeSafeFromBankTransaction($transaction);
            return;
        }

        $bank = Bank::find($transaction->bank_account_id);
        $this->assertSameCurrency($bank ? $bank->currency : null, $safe->currency, 'bank', 'safe');

        $mirror = SafeTransaction::query()->where('bank_transaction_id', $transaction->id)->first();
        $payload = [
            'safe_id' => $safe->id,
            'bank_transaction_id' => $transaction->id,
            'accountant_id' => $transaction->accountant_id,
            'counter_account_id' => $bank ? $bank->chart_account_id : null,
            'direction' => $transaction->direction === 'out' ? 'in' : 'out',
            'category' => 'transfer',
            'source_type' => self::SAFE_FROM_BANK,
            'transaction_date' => $transaction->transaction_date ?: Carbon::today()->format('Y-m-d'),
            'amount' => round((float)$transaction->amount, 2),
            'reference_no' => $transaction->code,
            'status' => 'approved',
            'is_posted' => 1,
            'note' => ($transaction->direction === 'out' ? 'Transfer from bank ' : 'Transfer to bank ')
                .($bank ? $bank->code : '').' (bank transaction '.$transaction->code.')',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'updated' => 1,
        ];

        $oldSafeId = $mirror ? (int)$mirror->safe_id : 0;
        if ($mirror) {
            $mirror->update($payload);
        } else {
            SafeTransaction::create(array_merge($payload, [
                'code' => $this->nextSafeTransactionCode(),
                'user_id' => Auth::id(),
                'sync' => 0,
            ]));
        }

        $this->recalculateSafeBalance((int)$safe->id);
        if ($oldSafeId > 0 && $oldSafeId !== (int)$safe->id) {
            $this->recalculateSafeBalance($oldSafeId);
        }
    }

    public function removeSafeFromBankTransaction(BankTransaction $transaction): void
    {
        $this->deleteSafeTransactions(SafeTransaction::query()->where('bank_transaction_id', $transaction->id)->get());
    }

    // ---------------------------------------------------------------- safe -> bank

    public function syncBankFromSafeTransaction(SafeTransaction $transaction): void
    {
        if (self::isAutoSafeTransaction($transaction)) {
            return;
        }

        $bank = $this->findBankByAccount((int)$transaction->counter_account_id);
        if (!$bank) {
            $this->removeBankFromSafeTransaction($transaction);
            return;
        }

        $safe = Safe::find($transaction->safe_id);
        $this->assertSameCurrency($safe ? $safe->currency : null, $bank->currency, 'safe', 'bank');

        $mirror = BankTransaction::query()->where('safe_transaction_id', $transaction->id)->first();
        $payload = [
            'bank_account_id' => $bank->id,
            'safe_transaction_id' => $transaction->id,
            'accountant_id' => $transaction->accountant_id,
            'counter_account_id' => $safe ? $safe->chart_account_id : null,
            'direction' => $transaction->direction === 'out' ? 'in' : 'out',
            'category' => 'transfer',
            'source_type' => self::BANK_FROM_SAFE,
            'transaction_date' => $transaction->transaction_date ?: Carbon::today()->format('Y-m-d'),
            'amount' => round((float)$transaction->amount, 2),
            'reference_no' => $transaction->code,
            'status' => 'approved',
            'is_posted' => 1,
            'note' => ($transaction->direction === 'out' ? 'Transfer from safe ' : 'Transfer to safe ')
                .($safe ? $safe->code : '').' (safe transaction '.$transaction->code.')',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'updated' => 1,
        ];

        $oldBankId = $mirror ? (int)$mirror->bank_account_id : 0;
        if ($mirror) {
            $mirror->update($payload);
        } else {
            BankTransaction::create(array_merge($payload, [
                'code' => $this->nextBankTransactionCode(),
                'user_id' => Auth::id(),
                'sync' => 0,
            ]));
        }

        $this->recalculateBankBalance((int)$bank->id);
        if ($oldBankId > 0 && $oldBankId !== (int)$bank->id) {
            $this->recalculateBankBalance($oldBankId);
        }
    }

    public function removeBankFromSafeTransaction(SafeTransaction $transaction): void
    {
        $mirrors = BankTransaction::query()->where('safe_transaction_id', $transaction->id)->get();
        foreach ($mirrors as $mirror) {
            $bankId = (int)$mirror->bank_account_id;
            $mirror->forceDelete();
            $this->recalculateBankBalance($bankId);
        }
    }

    // ---------------------------------------------------------------- expense -> safe

    /** The single active safe whose account is used on a credit line, or null. */
    public function detectSafeFromEntryLines(array $lines): ?Safe
    {
        $creditAccountIds = collect($lines)
            ->filter(fn ($line) => is_array($line) && strtolower((string)($line['line_type'] ?? '')) === 'credit')
            ->map(fn ($line) => (int)($line['chart_account_id'] ?? 0))
            ->filter()
            ->unique()
            ->values()
            ->all();
        if (count($creditAccountIds) === 0) {
            return null;
        }

        $safes = Safe::query()->where('is_active', 1)->whereIn('chart_account_id', $creditAccountIds)->get();
        if ($safes->count() > 1) {
            throw ValidationException::withMessages([
                'entry_lines' => 'An expense can be paid from one safe only. Use one safe account in the credit lines.',
            ]);
        }

        return $safes->first();
    }

    public function syncSafeFromExpense(Expense $expense, Accountant $accountant): void
    {
        $lines = is_array($expense->entry_lines) ? $expense->entry_lines : [];
        $safe = count($lines) > 0 ? $this->detectSafeFromEntryLines($lines) : null;
        if (!$safe) {
            $this->removeSafeFromExpense($expense);
            return;
        }

        $amount = round((float)collect($lines)
            ->where('line_type', 'credit')
            ->filter(fn ($line) => (int)($line['chart_account_id'] ?? 0) === (int)$safe->chart_account_id)
            ->sum('amount'), 2);

        $mirror = SafeTransaction::query()->where('expense_id', $expense->id)->first();
        $payload = [
            'safe_id' => $safe->id,
            'expense_id' => $expense->id,
            'job_request_id' => $expense->job_request_id,
            'accountant_id' => $accountant->id,
            'counter_account_id' => $expense->expense_account_id,
            'direction' => 'out',
            'category' => 'withdraw',
            'source_type' => self::SAFE_FROM_EXPENSE,
            'transaction_date' => $expense->expense_date ?: Carbon::today()->format('Y-m-d'),
            'amount' => $amount,
            'reference_no' => $expense->reference_no ?: $expense->code,
            'status' => 'approved',
            'is_posted' => 1,
            'note' => 'Paid for expense '.$expense->code,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'updated' => 1,
        ];

        $oldSafeId = $mirror ? (int)$mirror->safe_id : 0;
        if ($mirror) {
            $mirror->update($payload);
        } else {
            SafeTransaction::create(array_merge($payload, [
                'code' => $this->nextSafeTransactionCode(),
                'user_id' => Auth::id(),
                'sync' => 0,
            ]));
        }

        $this->recalculateSafeBalance((int)$safe->id);
        if ($oldSafeId > 0 && $oldSafeId !== (int)$safe->id) {
            $this->recalculateSafeBalance($oldSafeId);
        }
    }

    public function removeSafeFromExpense(Expense $expense): void
    {
        $this->deleteSafeTransactions(SafeTransaction::query()->where('expense_id', $expense->id)->get());
    }

    // ---------------------------------------------------------------- helpers

    public function recalculateSafeBalance(int $safeId): void
    {
        $safe = Safe::find($safeId);
        if (!$safe) {
            return;
        }

        $posted = SafeTransaction::query()->where('safe_id', $safeId)->where('is_posted', 1);
        $in = (float)(clone $posted)->where('direction', 'in')->sum('amount');
        $out = (float)(clone $posted)->where('direction', 'out')->sum('amount');

        DB::table('safes')->where('id', $safeId)->update([
            'current_balance' => round((float)$safe->opening_balance + $in - $out, 2),
            'updated_at' => now(),
        ]);
    }

    public function recalculateBankBalance(int $bankId): void
    {
        $bank = Bank::find($bankId);
        if (!$bank) {
            return;
        }

        $posted = BankTransaction::query()->where('bank_account_id', $bankId)->where('is_posted', 1);
        $in = (float)(clone $posted)->where('direction', 'in')->sum('amount');
        $out = (float)(clone $posted)->where('direction', 'out')->sum('amount');

        DB::table('bank_accounts')->where('id', $bankId)->update([
            'current_balance' => round((float)$bank->opening_balance + $in - $out, 2),
            'updated_at' => now(),
        ]);
    }

    private function deleteSafeTransactions($transactions): void
    {
        foreach ($transactions as $transaction) {
            $safeId = (int)$transaction->safe_id;
            $transaction->forceDelete();
            $this->recalculateSafeBalance($safeId);
        }
    }

    private function findSafeByAccount(int $chartAccountId): ?Safe
    {
        if ($chartAccountId <= 0) {
            return null;
        }

        return Safe::query()->where('is_active', 1)->where('chart_account_id', $chartAccountId)->orderBy('id')->first();
    }

    private function findBankByAccount(int $chartAccountId): ?Bank
    {
        if ($chartAccountId <= 0) {
            return null;
        }

        return Bank::query()->where('is_active', 1)->where('chart_account_id', $chartAccountId)->orderBy('id')->first();
    }

    private function assertSameCurrency(?string $fromCurrency, ?string $toCurrency, string $fromLabel, string $toLabel): void
    {
        $from = strtoupper(trim((string)$fromCurrency));
        $to = strtoupper(trim((string)$toCurrency));
        if ($from !== '' && $to !== '' && $from !== $to) {
            throw ValidationException::withMessages([
                'transaction' => "The {$fromLabel} currency ({$from}) is different from the {$toLabel} currency ({$to}). A transfer needs the same currency on both sides.",
            ]);
        }
    }

    private function nextSafeTransactionCode(): string
    {
        return $this->nextCode(SafeTransaction::class, 'STX-');
    }

    private function nextBankTransactionCode(): string
    {
        return $this->nextCode(BankTransaction::class, 'BTX-');
    }

    private function nextCode(string $model, string $prefixStart): string
    {
        $prefix = $prefixStart.date('y').'-';
        $lastCode = $model::where('code', 'like', $prefix.'%')->orderByDesc('id')->value('code');

        $next = 1;
        if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $next = ((int)$matches[1]) + 1;
        }

        return $prefix.str_pad((string)$next, 4, '0', STR_PAD_LEFT);
    }
}
