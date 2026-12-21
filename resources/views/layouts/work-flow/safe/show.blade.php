@extends('layouts.app')

@include('layouts.work-flow._searchable-select-assets')

@section('content')
<section class="users-list-wrapper">
    <div class="card">
        @if(session('success'))
            <div class="alert alert-success mb-0">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger mb-0">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="card-title mb-0">Safe {{ $safe->code }}</h4>
            <div>
                @can('update', $safe)
                    <a href="{{ route('safe.edit', $safe->id) }}" class="btn btn-sm btn-info">Edit</a>
                @endcan
                <a href="{{ route('safe.index') }}" class="btn btn-sm btn-light border">Back</a>
            </div>
        </div>
        <div class="card-content">
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-4 col-12">
                        <div class="border rounded p-1">
                            <div class="text-muted">Current Balance</div>
                            <div class="h4 mb-0">{{ number_format((float)$safe->current_balance, 2, '.', '') }} {{ $safe->currency }}</div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="border rounded p-1">
                            <div class="text-muted">Posted Inflow</div>
                            <div class="h5 mb-0 text-success">{{ number_format((float)$posted_in_total, 2, '.', '') }}</div>
                        </div>
                    </div>
                    <div class="col-md-4 col-12">
                        <div class="border rounded p-1">
                            <div class="text-muted">Posted Outflow</div>
                            <div class="h5 mb-0 text-danger">{{ number_format((float)$posted_out_total, 2, '.', '') }}</div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tbody>
                        <tr>
                            <th width="25%">Safe Name</th>
                            <td>{{ $safe->safe_name }}</td>
                        </tr>
                        <tr>
                            <th>Custodian</th>
                            <td>{{ $safe->custodian ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Location</th>
                            <td>{{ $safe->location ?: '-' }}</td>
                        </tr>
                        <tr>
                            <th>Currency</th>
                            <td>{{ $safe->currency }}</td>
                        </tr>
                        <tr>
                            <th>Safe Chart Account</th>
                            <td>{{ optional($safe->chartAccount)->code ? (optional($safe->chartAccount)->code.' - '.optional($safe->chartAccount)->display_name) : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Opening Balance</th>
                            <td>{{ number_format((float)$safe->opening_balance, 2, '.', '') }}</td>
                        </tr>
                        <tr>
                            <th>Opening Date</th>
                            <td>{{ $safe->opening_date ? \Carbon\Carbon::parse($safe->opening_date)->format('d-m-Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <th>Status</th>
                            <td>{{ (int)$safe->is_active === 1 ? 'Active' : 'Inactive' }}</td>
                        </tr>
                        <tr>
                            <th>Pending Approval Transactions</th>
                            <td>{{ (int)$pending_count }}</td>
                        </tr>
                        <tr>
                            <th>Note</th>
                            <td>{{ $safe->note ?: '-' }}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                @can('update', $safe)
                    <hr>
                    <h5 class="mb-1">Add Safe Transaction</h5>
                    <form method="POST" action="{{ route('safe.transactions.store', $safe->id) }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-2 col-12">
                                <div class="form-group">
                                    <label>Direction</label>
                                    <select class="form-control" name="direction" required>
                                        <option value="in" {{ old('direction', 'in') === 'in' ? 'selected' : '' }}>In</option>
                                        <option value="out" {{ old('direction') === 'out' ? 'selected' : '' }}>Out</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group">
                                    <label>Category</label>
                                    <select class="form-control" name="category" required>
                                        @foreach(['deposit','withdraw','transfer','adjustment','fee','other'] as $cat)
                                            <option value="{{ $cat }}" {{ old('category', 'deposit') === $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group">
                                    <label>Date</label>
                                    <input type="date" name="transaction_date" class="form-control" value="{{ old('transaction_date', date('Y-m-d')) }}">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group">
                                    <label>Amount</label>
                                    <input type="number" step="0.01" name="amount" class="form-control" value="{{ old('amount') }}" required>
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group">
                                    <label>Status</label>
                                    <input type="text" class="form-control" value="Draft" readonly>
                                    <input type="hidden" name="status" value="draft">
                                </div>
                            </div>
                            <div class="col-md-2 col-12">
                                <div class="form-group">
                                    <label>Reference</label>
                                    <input type="text" name="reference_no" class="form-control" value="{{ old('reference_no') }}">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Counter Account</label>
                                    <select class="form-control searchable-select" name="counter_account_id">
                                        <option value="">Auto by direction</option>
                                        @foreach(($chart_account_options ?? []) as $accountId => $accountLabel)
                                            <option value="{{ $accountId }}" {{ (string)old('counter_account_id') === (string)$accountId ? 'selected' : '' }}>{{ $accountLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 col-12">
                                <div class="form-group">
                                    <label>Note</label>
                                    <textarea class="form-control" name="note" rows="2">{{ old('note') }}</textarea>
                                </div>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Add Transaction</button>
                    </form>
                @endcan

                <hr>
                <h5 class="mb-1">Transactions (Latest 100{{ !empty($transaction_filters) ? ' matching the filters' : '' }})</h5>
                {{-- the filter boxes in the table header belong to this form --}}
                <form id="tx-filter-form" method="GET" action="{{ url()->current() }}" class="d-none"></form>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead>
                        <tr>
                            <th>Code</th>
                            <th>Date</th>
                            <th>Direction</th>
                            <th>Category</th>
                            <th>Amount</th>
                            <th>Counter Account</th>
                            <th>Payment</th>
                            <th>Accountant</th>
                            <th>Status</th>
                            <th>Reference</th>
                            <th>By</th>
                            <th>Action</th>
                        </tr>
                        @include('layouts.work-flow._transaction-filters', ['filters' => $transaction_filters ?? []])
                        </thead>
                        <tbody>
                        @php
                            $canApproveSafeTx = auth()->user()->isSuperAdmin()
                                || auth()->user()->hasPermission('safe', 'approve')
                                || auth()->user()->hasPermission('safe', 'all')
                                || auth()->user()->hasPermission('accountant', 'approve')
                                || auth()->user()->hasPermission('accountant', 'all');
                        @endphp
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>
                                    {{ $transaction->code }}
                                    @if(\App\Services\WorkFlow\CashLinkService::isAutoSafeTransaction($transaction) || (string)$transaction->source_type === 'expense_auto')
                                        <small class="d-block text-muted" title="{{ $transaction->note }}">Auto: {{ str_replace('_', ' ', $transaction->source_type) }}</small>
                                    @endif
                                </td>
                                <td>{{ $transaction->transaction_date ? \Carbon\Carbon::parse($transaction->transaction_date)->format('d-m-Y') : '-' }}</td>
                                <td>{{ strtoupper($transaction->direction) }}</td>
                                <td>{{ ucfirst($transaction->category) }}</td>
                                <td class="{{ $transaction->direction === 'out' ? 'text-danger' : 'text-success' }}">
                                    {{ number_format((float)$transaction->amount, 2, '.', '') }}
                                </td>
                                <td>
                                    @if($transaction->counterAccount)
                                        {{ $transaction->counterAccount->code }} - {{ $transaction->counterAccount->display_name }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->payment)
                                        <a href="{{ route('payment.show', $transaction->payment->id) }}">{{ $transaction->payment->code }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($transaction->accountant)
                                        <a href="{{ route('accountant.show', $transaction->accountant->id) }}">{{ $transaction->accountant->code }}</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if((int)$transaction->is_posted === 1)
                                        <span class="badge badge-success">Approved</span>
                                    @elseif($transaction->status === 'pending_approval')
                                        <span class="badge badge-warning">Pending</span>
                                    @elseif($transaction->status === 'rejected')
                                        <span class="badge badge-danger">Rejected</span>
                                    @else
                                        <span class="badge badge-secondary">Draft</span>
                                    @endif
                                </td>
                                <td>{{ $transaction->reference_no ?: '-' }}</td>
                                <td>{{ optional(optional($transaction->user)->employee)->name ?: 'System' }}</td>
                                <td>
                                    @can('update', $safe)
                                        @if((int)$transaction->is_posted !== 1 && in_array((string)$transaction->status, ['draft', 'rejected'], true))
                                            <form method="POST" action="{{ route('safe.transactions.submitForApproval', [$safe->id, $transaction->id]) }}" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-primary">Submit</button>
                                            </form>
                                        @endif

                                        @if($transaction->status === 'pending_approval' && $canApproveSafeTx)
                                            <form method="POST" action="{{ route('safe.transactions.approve', [$safe->id, $transaction->id]) }}" class="d-inline js-confirm-action" data-confirm-title="Approve Transaction" data-confirm-text="Approve and post this safe transaction?" data-confirm-icon="question" data-confirm-confirm="Approve">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success">Approve</button>
                                            </form>
                                            <form method="POST" action="{{ route('safe.transactions.reject', [$safe->id, $transaction->id]) }}" class="d-inline js-confirm-action" data-confirm-title="Reject Transaction" data-confirm-text="Reject this safe transaction?" data-confirm-icon="warning" data-confirm-confirm="Reject" data-confirm-class="btn btn-warning">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-warning">Reject</button>
                                            </form>
                                        @endif

                                        @if((int)$transaction->is_posted === 1 && $canApproveSafeTx && !\App\Services\WorkFlow\CashLinkService::isAutoSafeTransaction($transaction))
                                            <form method="POST" action="{{ route('safe.transactions.unpost', [$safe->id, $transaction->id]) }}" class="d-inline js-confirm-action" data-confirm-title="Unpost Transaction" data-confirm-text="Unpost this transaction and move it back to Draft?" data-confirm-icon="warning" data-confirm-confirm="Unpost" data-confirm-class="btn btn-dark">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-dark">Unpost</button>
                                            </form>
                                        @endif

                                        @if((int)$transaction->is_posted !== 1)
                                            <form method="POST" action="{{ route('safe.transactions.destroy', [$safe->id, $transaction->id]) }}" class="d-inline js-confirm-action" data-confirm-title="Delete Transaction" data-confirm-text="Delete this draft transaction?" data-confirm-icon="warning" data-confirm-confirm="Delete" data-confirm-class="btn btn-danger">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12" class="text-center text-muted">{{ !empty($transaction_filters) ? 'No transactions match the filters.' : 'No transactions.' }}</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
