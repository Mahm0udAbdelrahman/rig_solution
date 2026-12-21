<?php

namespace App\Http\Controllers\Dashboard\WorkFlow\Concerns;

use Illuminate\Http\Request;

/**
 * Column filters of the transactions table on the safe and bank pages (filter row under the table header).
 * The filters are sent as ?tx[column]=value and applied before the "latest 100" limit, so older transactions are found too.
 */
trait FiltersCashTransactions
{
    /** Filterable columns of the transactions table */
    protected array $transactionFilterKeys = [
        'code', 'date', 'direction', 'category', 'amount', 'counter', 'payment', 'accountant', 'status', 'reference', 'by',
    ];

    /**
     * Filters typed in the table header, without the empty ones.
     */
    protected function transactionFilters(Request $request): array
    {
        $filters = array_intersect_key((array) $request->query('tx', []), array_flip($this->transactionFilterKeys));

        return array_filter(array_map(fn ($value) => trim((string) $value), $filters), fn ($value) => $value !== '');
    }

    /**
     * @param \Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Relations\Relation $query
     */
    protected function applyTransactionFilters($query, array $filters): void
    {
        $like = fn ($value) => '%' . addcslashes($value, '\\%_') . '%';

        foreach ($filters as $key => $value) {
            switch ($key) {
                case 'code':
                    $query->where('code', 'like', $like($value));
                    break;
                case 'date':
                    $query->whereDate('transaction_date', $value);
                    break;
                case 'direction':
                    $query->where('direction', strtolower($value));
                    break;
                case 'category':
                    $query->where('category', 'like', $like($value));
                    break;
                case 'amount':
                    $query->where('amount', 'like', $like($value));
                    break;
                case 'counter':
                    $query->whereHas('counterAccount', function ($account) use ($like, $value) {
                        $account->where(function ($q) use ($like, $value) {
                            $q->where('code', 'like', $like($value))
                                ->orWhere('name', 'like', $like($value))
                                ->orWhere('name_en', 'like', $like($value))
                                ->orWhere('name_ar', 'like', $like($value));
                        });
                    });
                    break;
                case 'payment':
                    $query->whereHas('payment', fn ($payment) => $payment->where('code', 'like', $like($value)));
                    break;
                case 'accountant':
                    $query->whereHas('accountant', fn ($accountant) => $accountant->where('code', 'like', $like($value)));
                    break;
                case 'status':
                    // as shown in the table: a posted transaction is "Approved"
                    if ($value === 'approved') {
                        $query->where('is_posted', 1);
                    } else {
                        $query->where(fn ($q) => $q->whereNull('is_posted')->orWhere('is_posted', '!=', 1));
                        if ($value === 'draft') {
                            $query->whereNotIn('status', ['pending_approval', 'rejected']);
                        } else {
                            $query->where('status', $value);
                        }
                    }
                    break;
                case 'reference':
                    $query->where('reference_no', 'like', $like($value));
                    break;
                case 'by':
                    $query->whereHas('user.employee', fn ($employee) => $employee->where('name', 'like', $like($value)));
                    break;
            }
        }
    }
}
