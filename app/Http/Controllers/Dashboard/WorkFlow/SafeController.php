<?php

namespace App\Http\Controllers\Dashboard\WorkFlow;

use App\Http\Controllers\Controller;
use App\Services\WorkFlow\CashLinkService;
use App\Models\WorkFlow\Accountant;
use App\Models\WorkFlow\Safe;
use App\Models\WorkFlow\SafeTransaction;
use App\Models\WorkFlow\ChartAccount;
use App\Models\WorkFlow\Payment;
use Carbon\Carbon;
use DataTables;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SafeController extends Controller
{
    use \App\Http\Controllers\Dashboard\WorkFlow\Concerns\FiltersCashTransactions;

    public $page_name = 'Safe';

    private const SAFE_STATUSES = ['draft', 'pending_approval', 'approved', 'rejected'];

    public function __construct()
    {
        $this->middleware('auth');
        $this->authorizeResource(Safe::class, 'safe');
    }

    public function index()
    {
        return view('layouts.work-flow.safe.index', [
            'page_name' => $this->page_name('All', $this->page_name),
            'safes' => Safe::query()->count(),
        ]);
    }

    public function getDataForDataTable()
    {
        $data = Safe::query()
            ->leftJoin('users', 'safes.user_id', '=', 'users.id')
            ->leftJoin('employees', 'employees.id', '=', 'users.employee_id')
            ->select([
                'safes.id as safe_id',
                'safes.code as code',
                'safes.safe_name as safe_name',
                'safes.custodian as custodian',
                'safes.location as location',
                'safes.currency as currency',
                'safes.current_balance as current_balance',
                'safes.is_active as is_active',
                'employees.name as employee',
            ]);

        return Datatables::of($data)
            ->addColumn('status', function ($row) {
                return (int)$row->is_active === 1 ? 'Active' : 'Inactive';
            })
            ->addColumn('action', function ($row) {
                $safe = Safe::find($row->safe_id);
                if (!$safe) {
                    return '';
                }

                $btn = '';
                if (Auth::user()->can('update', $safe)) {
                    $btn .= '<a href="'.route('safe.edit', $row->safe_id).'" class="btn btn-icon btn-info mr-1"><i class="la la-pencil"></i></a>';
                }
                if (Auth::user()->can('delete', $safe)) {
                    $btn .= '<button type="button" data-id="'.$row->safe_id.'" class="btn btn-icon btn-danger delete"><i class="la la-trash"></i></button>';
                }

                return $btn === '' ? '' : '<div class="wf-inline-actions">'.$btn.'</div>';
            })
            ->editColumn('code', function ($row) {
                $safe = Safe::find($row->safe_id);
                if (!$safe || !Auth::user()->can('view', $safe)) {
                    return $row->code;
                }
                return '<a href="'.route('safe.show', $row->safe_id).'">'.$row->code.'</a>';
            })
            ->editColumn('current_balance', function ($row) {
                return number_format((float)$row->current_balance, 2, '.', '');
            })
            ->orderColumn('code', 'safes.code $1')
            ->orderColumn('safe_name', 'safes.safe_name $1')
            ->orderColumn('custodian', 'safes.custodian $1')
            ->orderColumn('location', 'safes.location $1')
            ->orderColumn('currency', 'safes.currency $1')
            ->orderColumn('current_balance', 'safes.current_balance $1')
            ->orderColumn('status', 'safes.is_active $1')
            ->orderColumn('employee', 'employees.name $1')
            ->filterColumn('code', function ($query, $keyword) {
                $query->whereRaw('safes.code like ?', ["%{$keyword}%"]);
            })
            ->filterColumn('safe_name', function ($query, $keyword) {
                $query->whereRaw('safes.safe_name like ?', ["%{$keyword}%"]);
            })
            ->filterColumn('custodian', function ($query, $keyword) {
                $query->whereRaw('safes.custodian like ?', ["%{$keyword}%"]);
            })
            ->filterColumn('location', function ($query, $keyword) {
                $query->whereRaw('safes.location like ?', ["%{$keyword}%"]);
            })
            ->filterColumn('currency', function ($query, $keyword) {
                $query->whereRaw('safes.currency like ?', ["%{$keyword}%"]);
            })
            ->filterColumn('status', function ($query, $keyword) {
                $query->whereRaw('CASE WHEN safes.is_active = 1 THEN "Active" ELSE "Inactive" END like ?', ["%{$keyword}%"]);
            })
            ->filterColumn('employee', function ($query, $keyword) {
                $query->whereRaw('employees.name like ?', ["%{$keyword}%"]);
            })
            ->rawColumns(['code', 'action'])
            ->make(true);
    }

    public function create()
    {
        return view('layouts.work-flow.safe.add', [
            'page_name' => $this->page_name(0, $this->page_name),
            'opening_date' => now()->format('Y-m-d'),
            'chart_account_options' => $this->getChartAccountOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $payload = $this->validateSafePayload($request);

        $safe = Safe::create([
            'code' => $this->nextSafeCode(),
            'safe_name' => $payload['safe_name'],
            'custodian' => $payload['custodian'] ?? null,
            'location' => $payload['location'] ?? null,
            'currency' => $payload['currency'],
            'chart_account_id' => $payload['chart_account_id'],
            'opening_balance' => $payload['opening_balance'],
            'opening_date' => $payload['opening_date'],
            'current_balance' => $payload['opening_balance'],
            'is_active' => $payload['is_active'],
            'note' => $payload['note'],
            'user_id' => Auth::id(),
            'approved_by' => null,
            'sync' => 0,
            'updated' => null,
        ]);

        return redirect()->route('safe.show', $safe->id)->with('success', $this->action_message(0, $this->page_name));
    }

    public function show(Request $request, Safe $safe)
    {
        $this->recalculateBalance($safe);
        $safe->refresh();

        $transactionFilters = $this->transactionFilters($request);
        $transactionsQuery = $safe->transactions();
        $this->applyTransactionFilters($transactionsQuery, $transactionFilters);

        $transactions = $transactionsQuery
            ->with([
                'jobRequest:id,code',
                'payment:id,code',
                'accountant:id,code,status,is_posted',
                'counterAccount:id,code,name,name_en,name_ar',
                'approvedBy.employee',
                'user.employee',
            ])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return view('layouts.work-flow.safe.show', [
            'page_name' => $this->page_name,
            'safe' => $safe->load(['chartAccount']),
            'transactions' => $transactions,
            'transaction_filters' => $transactionFilters,
            'posted_in_total' => $safe->transactions()->where('is_posted', 1)->where('direction', 'in')->sum('amount'),
            'posted_out_total' => $safe->transactions()->where('is_posted', 1)->where('direction', 'out')->sum('amount'),
            'pending_count' => $safe->transactions()->where('status', 'pending_approval')->count(),
            'chart_account_options' => $this->getChartAccountOptions(),
        ]);
    }

    public function edit(Safe $safe)
    {
        return view('layouts.work-flow.safe.edit', [
            'page_name' => $this->page_name(1, $this->page_name),
            'safe' => $safe,
            'opening_date' => $safe->opening_date ? Carbon::parse($safe->opening_date)->format('Y-m-d') : null,
            'chart_account_options' => $this->getChartAccountOptions(),
        ]);
    }

    public function update(Request $request, Safe $safe)
    {
        $payload = $this->validateSafePayload($request, $safe);

        $safe->update([
            'safe_name' => $payload['safe_name'],
            'custodian' => $payload['custodian'] ?? null,
            'location' => $payload['location'] ?? null,
            'currency' => $payload['currency'],
            'chart_account_id' => $payload['chart_account_id'],
            'opening_balance' => $payload['opening_balance'],
            'opening_date' => $payload['opening_date'],
            'is_active' => $payload['is_active'],
            'note' => $payload['note'],
            'updated' => 1,
        ]);

        $this->recalculateBalance($safe);

        return redirect()->route('safe.show', $safe->id)->with('success', $this->action_message(1, $this->page_name));
    }

    public function destroy(Safe $safe)
    {
        if ($safe->transactions()->count() > 0) {
            return response()->json(['success' => 'Cannot delete safe with transactions.'], 422);
        }

        $removed = $safe->forceDelete();
        if ($removed) {
            return response()->json(['success' => $this->action_message(2, $this->page_name)]);
        }

        return response()->json(['success' => 'Unable to delete this Safe record.'], 422);
    }

    public function storeTransaction(Request $request, Safe $safe)
    {
        $this->authorize('update', $safe);
        $payload = $this->validateTransactionPayload($request);

        DB::transaction(function () use ($safe, $payload) {
            [$resolvedStatus, $resolvedIsPosted, $approvedBy, $approvedAt] = $this->resolveStatusAndPosting(
                null,
                'draft',
                0
            );

            $transaction = SafeTransaction::create([
                'code' => $this->nextTransactionCode(),
                'safe_id' => $safe->id,
                'job_request_id' => $payload['job_request_id'],
                'payment_id' => $payload['payment_id'],
                'accountant_id' => null,
                'counter_account_id' => $payload['counter_account_id'],
                'direction' => $payload['direction'],
                'category' => $payload['category'],
                'source_type' => 'manual',
                'transaction_date' => $payload['transaction_date'],
                'amount' => $payload['amount'],
                'reference_no' => $payload['reference_no'],
                'status' => $resolvedStatus,
                'note' => $payload['note'],
                'approved_by' => $approvedBy,
                'approved_at' => $approvedAt,
                'is_posted' => $resolvedIsPosted,
                'user_id' => Auth::id(),
                'sync' => 0,
                'updated' => null,
            ]);

            if ((int)$resolvedIsPosted === 1) {
                $this->syncAccountantEntryForApprovedTransaction($transaction);
            }

            $this->recalculateBalance($safe);
        });

        return redirect()->route('safe.show', $safe->id)->with('success', 'Safe transaction added successfully.');
    }

    public function submitForApproval(Safe $safe, SafeTransaction $transaction)
    {
        $this->authorize('update', $safe);
        $this->ensureTransactionBelongsToSafe($safe, $transaction);

        if ((int)$transaction->is_posted === 1) {
            throw ValidationException::withMessages([
                'status' => 'Posted transaction is already approved.',
            ]);
        }

        $fromStatus = (string)$transaction->status;
        $this->ensureStatusTransitionAllowed($fromStatus, 'pending_approval');

        $transaction->update([
            'status' => 'pending_approval',
            'approved_by' => null,
            'approved_at' => null,
            'updated' => 1,
        ]);

        return redirect()->route('safe.show', $safe->id)->with('success', 'Transaction submitted for approval.');
    }

    public function approveTransaction(Safe $safe, SafeTransaction $transaction)
    {
        $this->authorize('update', $safe);
        $this->ensureCanApprove();
        $this->ensureTransactionBelongsToSafe($safe, $transaction);

        if ((string)$transaction->status !== 'pending_approval') {
            throw ValidationException::withMessages([
                'status' => 'Only pending approval transactions can be approved.',
            ]);
        }

        DB::transaction(function () use ($transaction, $safe) {
            $transaction->update([
                'status' => 'approved',
                'is_posted' => 1,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'updated' => 1,
            ]);

            $this->syncAccountantEntryForApprovedTransaction($transaction);
            $this->recalculateBalance($safe);
            app(CashLinkService::class)->syncBankFromSafeTransaction($transaction->refresh());
        });

        return redirect()->route('safe.show', $safe->id)->with('success', 'Transaction approved and posted.');
    }

    public function rejectTransaction(Safe $safe, SafeTransaction $transaction)
    {
        $this->authorize('update', $safe);
        $this->ensureCanApprove();
        $this->ensureTransactionBelongsToSafe($safe, $transaction);

        if ((string)$transaction->status !== 'pending_approval') {
            throw ValidationException::withMessages([
                'status' => 'Only pending approval transactions can be rejected.',
            ]);
        }

        $transaction->update([
            'status' => 'rejected',
            'is_posted' => 0,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'updated' => 1,
        ]);

        return redirect()->route('safe.show', $safe->id)->with('success', 'Transaction rejected.');
    }

    public function unpostTransaction(Safe $safe, SafeTransaction $transaction)
    {
        $this->authorize('update', $safe);
        $this->ensureCanApprove();
        $this->ensureTransactionBelongsToSafe($safe, $transaction);

        if ((int)$transaction->is_posted !== 1) {
            throw ValidationException::withMessages([
                'is_posted' => 'Transaction is not posted.',
            ]);
        }
        if (CashLinkService::isAutoSafeTransaction($transaction)) {
            throw ValidationException::withMessages([
                'transaction' => CashLinkService::autoSourceLabel((string)$transaction->source_type),
            ]);
        }

        DB::transaction(function () use ($transaction, $safe) {
            $transaction->update([
                'status' => 'draft',
                'is_posted' => 0,
                'approved_by' => null,
                'approved_at' => null,
                'updated' => 1,
            ]);

            $this->unpostLinkedAccountantEntry($transaction);
            $this->recalculateBalance($safe);
            app(CashLinkService::class)->removeBankFromSafeTransaction($transaction);
        });

        return redirect()->route('safe.show', $safe->id)->with('success', 'Transaction was unposted and moved to draft.');
    }

    public function destroyTransaction(Safe $safe, SafeTransaction $transaction)
    {
        $this->authorize('update', $safe);
        $this->ensureTransactionBelongsToSafe($safe, $transaction);

        if ((int)$transaction->is_posted === 1) {
            throw ValidationException::withMessages([
                'transaction' => 'Posted transaction cannot be deleted.',
            ]);
        }

        $transaction->forceDelete();
        $this->recalculateBalance($safe);

        return redirect()->route('safe.show', $safe->id)->with('success', 'Safe transaction deleted successfully.');
    }

    private function validateSafePayload(Request $request, ?Safe $safe = null): array
    {
        $payload = $request->validate([
            'safe_name' => [
                'required',
                'string',
                'max:191',
                Rule::unique('safes', 'safe_name')->ignore($safe?->id),
            ],
            'custodian' => ['nullable', 'string', 'max:191'],
            'location' => ['nullable', 'string', 'max:191'],
            'currency' => ['required', 'string', 'max:20'],
            'chart_account_id' => ['nullable', 'integer', 'exists:chart_accounts,id'],
            'opening_balance' => ['required', 'numeric'],
            'opening_date' => ['nullable', 'date'],
            'is_active' => ['nullable'],
            'note' => ['nullable', 'string'],
        ]);

        if (!empty($payload['chart_account_id'])) {
            $chartAccount = ChartAccount::query()->where('id', $payload['chart_account_id'])->where('is_active', 1)->first();
            if (!$chartAccount) {
                throw ValidationException::withMessages([
                    'chart_account_id' => 'Selected chart account is not active.',
                ]);
            }
        }

        $payload['opening_balance'] = round((float)$payload['opening_balance'], 2);
        $payload['opening_date'] = !empty($payload['opening_date']) ? Carbon::parse($payload['opening_date'])->format('Y-m-d') : null;
        $payload['is_active'] = (int)$request->boolean('is_active', true);
        $payload['chart_account_id'] = $payload['chart_account_id'] ?? null;

        return $payload;
    }

    private function validateTransactionPayload(Request $request): array
    {
        $payload = $request->validate([
            'job_request_id' => ['nullable', 'integer', 'exists:job_requests,id'],
            'payment_id' => ['nullable', 'integer', 'exists:payments,id'],
            'counter_account_id' => ['nullable', 'integer', 'exists:chart_accounts,id'],
            'direction' => ['required', 'in:in,out'],
            'category' => ['required', 'in:deposit,withdraw,transfer,adjustment,fee,other'],
            'transaction_date' => ['nullable', 'date'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'reference_no' => ['nullable', 'string', 'max:191'],
            'status' => ['nullable', 'in:draft,pending_approval,approved,rejected'],
            'is_posted' => ['nullable'],
            'note' => ['nullable', 'string'],
        ]);

        $payload = array_merge([
            'job_request_id' => null,
            'payment_id' => null,
            'counter_account_id' => null,
            'transaction_date' => null,
            'reference_no' => null,
            'status' => 'draft',
            'is_posted' => null,
            'note' => null,
        ], $payload);

        if (!empty($payload['payment_id'])) {
            $payment = Payment::find($payload['payment_id']);
            if (!$payment) {
                throw ValidationException::withMessages(['payment_id' => 'Selected payment was not found.']);
            }
            if (!empty($payload['job_request_id']) && (int)$payment->job_request_id !== (int)$payload['job_request_id']) {
                throw ValidationException::withMessages(['payment_id' => 'Selected payment does not belong to selected JCF.']);
            }
            if (empty($payload['job_request_id']) && !empty($payment->job_request_id)) {
                $payload['job_request_id'] = (int)$payment->job_request_id;
            }
        }

        if (empty($payload['counter_account_id'])) {
            $payload['counter_account_id'] = $this->defaultCounterAccountIdByDirection((string)$payload['direction']);
        }

        if (!empty($payload['counter_account_id'])) {
            $counterAccount = ChartAccount::query()->where('id', $payload['counter_account_id'])->where('is_active', 1)->first();
            if (!$counterAccount) {
                throw ValidationException::withMessages(['counter_account_id' => 'Selected counter account is not active.']);
            }
        }

        $payload['status'] = $payload['status'] ?? 'draft';
        $payload['is_posted'] = (int)$request->boolean('is_posted', false);
        $payload['transaction_date'] = $payload['transaction_date']
            ? Carbon::parse($payload['transaction_date'])->format('Y-m-d')
            : Carbon::today()->format('Y-m-d');
        $payload['amount'] = round((float)$payload['amount'], 2);
        $payload['reference_no'] = $payload['reference_no'] ?? null;

        return $payload;
    }

    private function ensureTransactionBelongsToSafe(Safe $safe, SafeTransaction $transaction): void
    {
        if ((int)$transaction->safe_id !== (int)$safe->id) {
            throw ValidationException::withMessages([
                'transaction' => 'Transaction does not belong to this safe.',
            ]);
        }
    }

    private function resolveStatusAndPosting(?SafeTransaction $transaction, ?string $requestedStatus, int $requestedIsPosted): array
    {
        $status = ($requestedStatus !== null && $requestedStatus !== '') ? $requestedStatus : 'draft';
        $isPosted = (int)$requestedIsPosted;
        $approvedBy = null;
        $approvedAt = null;

        if ($isPosted === 1 && $status !== 'approved') {
            $status = 'pending_approval';
            $isPosted = 0;
        }

        if ($status === 'approved') {
            $this->ensureCanApprove();
            $isPosted = 1;
            $approvedBy = Auth::id();
            $approvedAt = now();
        } elseif ($status === 'rejected') {
            $this->ensureCanApprove();
            $isPosted = 0;
            $approvedBy = Auth::id();
            $approvedAt = now();
        } elseif (in_array($status, ['pending_approval', 'draft'], true)) {
            $isPosted = 0;
        }

        if ($transaction && (int)$transaction->is_posted === 1 && $isPosted !== 1) {
            throw ValidationException::withMessages([
                'is_posted' => 'Posted transaction must be unposted using the Unpost action.',
            ]);
        }

        return [$status, $isPosted, $approvedBy, $approvedAt];
    }

    private function ensureStatusTransitionAllowed(string $fromStatus, string $toStatus): void
    {
        $allowedTransitions = [
            'draft' => ['draft', 'pending_approval', 'rejected'],
            'pending_approval' => ['pending_approval', 'approved', 'rejected'],
            'approved' => ['approved'],
            'rejected' => ['rejected', 'draft', 'pending_approval'],
        ];

        $fromStatus = in_array($fromStatus, self::SAFE_STATUSES, true) ? $fromStatus : 'draft';
        $toStatus = in_array($toStatus, self::SAFE_STATUSES, true) ? $toStatus : 'draft';

        if (!in_array($toStatus, $allowedTransitions[$fromStatus] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => 'Status transition is not allowed: '.$fromStatus.' -> '.$toStatus,
            ]);
        }
    }

    private function ensureCanApprove(): void
    {
        $user = Auth::user();
        $canApprove = $user && (
            $user->isSuperAdmin() ||
            $user->hasPermission('safe', 'approve') ||
            $user->hasPermission('safe', 'all') ||
            $user->hasPermission('accountant', 'approve') ||
            $user->hasPermission('accountant', 'all')
        );

        if (!$canApprove) {
            throw ValidationException::withMessages([
                'status' => 'Only safe approvers can complete this action.',
            ]);
        }
    }

    private function syncAccountantEntryForApprovedTransaction(SafeTransaction $transaction): void
    {
        $transaction->loadMissing(['safe', 'counterAccount']);
        $safe = $transaction->safe;

        if (!$safe) {
            throw ValidationException::withMessages([
                'transaction' => 'Safe was not found for this transaction.',
            ]);
        }

        if (empty($safe->chart_account_id)) {
            throw ValidationException::withMessages([
                'transaction' => 'Safe is missing chart account mapping. Update the safe first.',
            ]);
        }

        $safeAccount = ChartAccount::query()->where('id', $safe->chart_account_id)->where('is_active', 1)->first();
        if (!$safeAccount) {
            throw ValidationException::withMessages([
                'transaction' => 'Mapped safe chart account is not active.',
            ]);
        }

        $counterAccountId = (int)($transaction->counter_account_id ?? 0);
        if ($counterAccountId <= 0) {
            $counterAccountId = (int)($this->defaultCounterAccountIdByDirection((string)$transaction->direction) ?? 0);
        }
        if ($counterAccountId <= 0) {
            throw ValidationException::withMessages([
                'transaction' => 'Counter account is required for accountant automation.',
            ]);
        }

        $counterAccount = ChartAccount::query()->where('id', $counterAccountId)->where('is_active', 1)->first();
        if (!$counterAccount) {
            throw ValidationException::withMessages([
                'transaction' => 'Counter account is not active.',
            ]);
        }

        $debitAccountId = $transaction->direction === 'out' ? $counterAccountId : (int)$safe->chart_account_id;
        $creditAccountId = $transaction->direction === 'out' ? (int)$safe->chart_account_id : $counterAccountId;

        $accountant = null;
        if (!empty($transaction->accountant_id)) {
            $accountant = Accountant::find($transaction->accountant_id);
        }

        $payload = [
            'job_request_id' => $transaction->job_request_id,
            'invoice_id' => null,
            'payment_id' => $transaction->payment_id,
            'posting_date' => $transaction->transaction_date ?: Carbon::today()->format('Y-m-d'),
            'entry_type' => 'safe',
            'debit_account_id' => $debitAccountId,
            'credit_account_id' => $creditAccountId,
            'amount' => round((float)$transaction->amount, 2),
            'currency' => $safe->currency ?: 'USD',
            'reference_no' => $transaction->reference_no ?: $transaction->code,
            'status' => 'approved',
            'is_posted' => 1,
            'note' => 'Auto-generated from Safe Transaction '.$transaction->code,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'updated' => 1,
        ];

        if ($accountant) {
            $accountant->update($payload);
        } else {
            $accountant = Accountant::create(array_merge($payload, [
                'code' => Accountant::nextTreeSequentialCode(
                    $debitAccountId,
                    $creditAccountId,
                    (string)($payload['posting_date'] ?? '')
                ),
                'user_id' => Auth::id(),
                'sync' => 0,
                'updated' => null,
            ]));
        }

        if ((int)$transaction->accountant_id !== (int)$accountant->id) {
            $transaction->update([
                'accountant_id' => $accountant->id,
                'counter_account_id' => $counterAccountId,
                'updated' => 1,
            ]);
        }
    }

    private function unpostLinkedAccountantEntry(SafeTransaction $transaction): void
    {
        if (empty($transaction->accountant_id)) {
            return;
        }

        $accountant = Accountant::find($transaction->accountant_id);
        if (!$accountant) {
            return;
        }

        $accountant->update([
            'status' => 'draft',
            'is_posted' => 0,
            'approved_by' => null,
            'approved_at' => null,
            'updated' => 1,
        ]);
    }

    private function defaultCounterAccountIdByDirection(string $direction): ?int
    {
        $code = $direction === 'out' ? '2100' : '1200';
        $account = ChartAccount::query()
            ->where('code', $code)
            ->where('is_active', 1)
            ->first(['id']);

        if ($account) {
            return (int)$account->id;
        }

        $fallbackType = $direction === 'out' ? 'liability' : 'asset';
        $fallback = ChartAccount::query()
            ->where('type', $fallbackType)
            ->where('is_active', 1)
            ->orderBy('level')
            ->orderBy('id')
            ->first(['id']);

        return $fallback ? (int)$fallback->id : null;
    }

    private function getChartAccountOptions(): array
    {
        $cashSuffixes = CashLinkService::cashAccountSuffixes();

        return ChartAccount::query()
            ->where('is_active', 1)
            ->orderBy('code')
            ->get(['id', 'code', 'name', 'name_en', 'name_ar'])
            ->mapWithKeys(function (ChartAccount $account) use ($cashSuffixes) {
                $englishName = trim((string)($account->name_en ?: $account->name ?: ''));
                $arabicName = trim((string)($account->name_ar ?: ''));
                $name = $englishName;

                if ($englishName !== '' && $arabicName !== '' && $englishName !== $arabicName) {
                    $name = $englishName.' / '.$arabicName;
                } elseif ($name === '' && $arabicName !== '') {
                    $name = $arabicName;
                }

                return [$account->id => trim($account->code.' - '.$name).($cashSuffixes[(int)$account->id] ?? '')];
            })
            ->toArray();
    }

    private function recalculateBalance(Safe $safe): void
    {
        $postedIn = $safe->transactions()->where('is_posted', 1)->where('direction', 'in')->sum('amount');
        $postedOut = $safe->transactions()->where('is_posted', 1)->where('direction', 'out')->sum('amount');
        $newBalance = round((float)$safe->opening_balance + (float)$postedIn - (float)$postedOut, 2);

        DB::table('safes')
            ->where('id', $safe->id)
            ->update([
                'current_balance' => $newBalance,
                'updated_at' => now(),
            ]);
    }

    private function nextSafeCode(): string
    {
        $prefix = 'SAF-'.date('y').'-';
        $lastCode = Safe::where('code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('code');

        $next = 1;
        if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $next = ((int)$matches[1]) + 1;
        }

        return $prefix.str_pad((string)$next, 3, '0', STR_PAD_LEFT);
    }

    private function nextTransactionCode(): string
    {
        $prefix = 'STX-'.date('y').'-';
        $lastCode = SafeTransaction::where('code', 'like', $prefix.'%')
            ->orderByDesc('id')
            ->value('code');

        $next = 1;
        if ($lastCode && preg_match('/(\d+)$/', $lastCode, $matches)) {
            $next = ((int)$matches[1]) + 1;
        }

        return $prefix.str_pad((string)$next, 4, '0', STR_PAD_LEFT);
    }

}
