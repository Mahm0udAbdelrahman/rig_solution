{{-- Journal lines for an expense (same idea as the accountant entry form).
     Needs: $line_account_options, $initial_entry_lines, $bank_chart_account_map, $default_payable_account_id.
     The page must also include layouts.work-flow._searchable-select-assets (select2). --}}
<div class="card border-light">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Journal Lines</h5>
        <button type="button" class="btn btn-sm btn-outline-primary" id="expense-add-line">Add Line</button>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered mb-0">
                <thead>
                    <tr>
                        <th style="width: 42%;">Account</th>
                        <th style="width: 16%;">Type</th>
                        <th style="width: 16%;">Amount</th>
                        <th style="width: 20%;">Note</th>
                        <th style="width: 6%;">#</th>
                    </tr>
                </thead>
                <tbody id="expense-lines-body">
                    @foreach(($initial_entry_lines ?? []) as $lineIndex => $entryLine)
                        @php($lineType = strtolower((string)($entryLine['line_type'] ?? ($lineIndex === 0 ? 'debit' : 'credit'))))
                        <tr data-line-row>
                            <td>
                                <select class="form-control searchable-select" name="entry_lines[{{ $lineIndex }}][chart_account_id]">
                                    <option value="">Select account</option>
                                    @foreach(($line_account_options ?? []) as $accountOption)
                                        <option value="{{ $accountOption['id'] }}" data-level="{{ $accountOption['level'] }}" data-parent="{{ $accountOption['is_parent'] ? 1 : 0 }}" {{ (string)($entryLine['chart_account_id'] ?? '') === (string)$accountOption['id'] ? 'selected' : '' }}>{{ $accountOption['label'] }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <select class="form-control" name="entry_lines[{{ $lineIndex }}][line_type]">
                                    <option value="debit" {{ $lineType === 'debit' ? 'selected' : '' }}>Debit</option>
                                    <option value="credit" {{ $lineType === 'credit' ? 'selected' : '' }}>Credit</option>
                                </select>
                            </td>
                            <td>
                                <input type="text" class="form-control" name="entry_lines[{{ $lineIndex }}][amount]" value="{{ $entryLine['amount'] ?? '' }}" placeholder="0.00">
                            </td>
                            <td>
                                <input type="text" class="form-control" name="entry_lines[{{ $lineIndex }}][note]" value="{{ $entryLine['note'] ?? '' }}" placeholder="Optional">
                            </td>
                            <td class="text-center align-middle">
                                <button type="button" class="btn btn-sm btn-outline-danger js-remove-line">&times;</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex flex-wrap mt-1">
            <small class="mr-2">Total Debit: <strong id="expense-total-debit">0.00</strong></small>
            <small class="mr-2">Total Credit: <strong id="expense-total-credit">0.00</strong></small>
            <small id="expense-lines-balance-note" class="text-muted">Entry is balanced.</small>
        </div>
        @error('entry_lines')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

<script>
(function () {
    var body = document.getElementById('expense-lines-body');
    var form = body ? body.closest('form') : null;
    if (!body || !form) {
        return;
    }

    var addButton = document.getElementById('expense-add-line');
    var amountInput = form.querySelector('input[name="amount"]');
    var bankSelect = document.getElementById('expense-bank-account');
    var totalDebitEl = document.getElementById('expense-total-debit');
    var totalCreditEl = document.getElementById('expense-total-credit');
    var balanceNote = document.getElementById('expense-lines-balance-note');
    var accountOptions = @json($line_account_options ?? []);
    var bankChartAccounts = @json($bank_chart_account_map ?? []);
    var payableAccountId = @json((string)($default_payable_account_id ?? ''));

    var toNumber = function (value) {
        var parsed = parseFloat(String(value || '').replace(/[^0-9.\-]/g, ''));
        return Number.isFinite(parsed) ? parsed : 0;
    };
    var formatMoney = function (value) {
        return (Math.round((value + Number.EPSILON) * 100) / 100).toFixed(2);
    };
    var escapeHtml = function (value) {
        return String(value).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    };

    // select2 is loaded at the end of the page (shared searchable-select partial), so look it up when needed.
    var enhanceSelect = function (select) {
        if (typeof window.enhanceSearchableSelect === 'function') {
            window.enhanceSearchableSelect(select);
        }
    };
    var setSelectValue = function (select, value) {
        select.value = value;
        if (window.jQuery && jQuery(select).hasClass('select2-hidden-accessible')) {
            jQuery(select).trigger('change.select2');
        }
    };

    var renumberRows = function () {
        body.querySelectorAll('tr[data-line-row]').forEach(function (row, index) {
            row.querySelectorAll('input,select').forEach(function (input) {
                var name = input.getAttribute('name') || '';
                input.setAttribute('name', name.replace(/entry_lines\[\d+\]/, 'entry_lines[' + index + ']'));
            });
        });
    };

    var recalcTotals = function () {
        var debit = 0;
        var credit = 0;
        body.querySelectorAll('tr[data-line-row]').forEach(function (row) {
            var type = row.querySelector('select[name*="[line_type]"]');
            var amount = toNumber((row.querySelector('input[name*="[amount]"]') || {}).value);
            if (type && type.value === 'debit') {
                debit += amount;
            } else {
                credit += amount;
            }
        });

        totalDebitEl.textContent = formatMoney(debit);
        totalCreditEl.textContent = formatMoney(credit);
        if (amountInput) {
            amountInput.value = formatMoney(debit);
        }

        var balanced = debit > 0 && Math.abs(debit - credit) < 0.0001;
        balanceNote.textContent = balanced
            ? 'Entry is balanced.'
            : 'Entry is not balanced. Debit must equal credit and both must be > 0.';
        balanceNote.classList.toggle('text-success', balanced);
        balanceNote.classList.toggle('text-danger', !balanced);
        balanceNote.classList.remove('text-muted');
        return balanced;
    };

    var appendRow = function () {
        var optionsHtml = '<option value="">Select account</option>';
        accountOptions.forEach(function (option) {
            optionsHtml += '<option value="' + option.id + '" data-level="' + option.level + '" data-parent="' + (option.is_parent ? 1 : 0) + '">' + escapeHtml(option.label) + '</option>';
        });

        var row = document.createElement('tr');
        row.setAttribute('data-line-row', '1');
        row.innerHTML = '' +
            '<td><select class="form-control searchable-select" name="entry_lines[0][chart_account_id]">' + optionsHtml + '</select></td>' +
            '<td><select class="form-control" name="entry_lines[0][line_type]"><option value="debit">Debit</option><option value="credit">Credit</option></select></td>' +
            '<td><input type="text" class="form-control" name="entry_lines[0][amount]" placeholder="0.00"></td>' +
            '<td><input type="text" class="form-control" name="entry_lines[0][note]" placeholder="Optional"></td>' +
            '<td class="text-center align-middle"><button type="button" class="btn btn-sm btn-outline-danger js-remove-line">&times;</button></td>';
        body.appendChild(row);
        enhanceSelect(row.querySelector('select.searchable-select'));
        renumberRows();
        recalcTotals();
    };

    // When the bank changes, move the credit line(s) that pointed to the previous default (bank or payable) to the new one.
    var creditAccountForBank = function () {
        var bankId = bankSelect ? String(bankSelect.value || '') : '';
        return bankId !== '' && bankChartAccounts[bankId] ? String(bankChartAccounts[bankId]) : payableAccountId;
    };
    var lastAutoCredit = creditAccountForBank();
    if (bankSelect) {
        bankSelect.addEventListener('change', function () {
            var next = creditAccountForBank();
            body.querySelectorAll('tr[data-line-row]').forEach(function (row) {
                var type = row.querySelector('select[name*="[line_type]"]');
                var account = row.querySelector('select[name*="[chart_account_id]"]');
                if (type && account && type.value === 'credit' && (account.value === lastAutoCredit || account.value === '')) {
                    setSelectValue(account, next);
                }
            });
            lastAutoCredit = next;
        });
    }

    body.addEventListener('click', function (event) {
        var removeButton = event.target.closest('.js-remove-line');
        if (!removeButton || body.querySelectorAll('tr[data-line-row]').length <= 2) {
            return;
        }
        removeButton.closest('tr[data-line-row]').remove();
        renumberRows();
        recalcTotals();
    });
    body.addEventListener('input', function (event) {
        if (event.target.matches('input[name*="[amount]"]')) {
            recalcTotals();
        }
    });
    body.addEventListener('change', function (event) {
        if (event.target.matches('select[name*="[line_type]"]')) {
            recalcTotals();
        }
    });
    if (addButton) {
        addButton.addEventListener('click', appendRow);
    }

    form.addEventListener('submit', function (event) {
        if (recalcTotals()) {
            return;
        }
        event.preventDefault();
        balanceNote.scrollIntoView({ behavior: 'smooth', block: 'center' });
        // The app's duplicate-submit guard has already locked the Save button; unlock it so the user can fix and retry.
        window.setTimeout(function () {
            if (typeof window.releaseDuplicateSubmitGuard === 'function') {
                window.releaseDuplicateSubmitGuard(form);
            }
        }, 0);
    });

    renumberRows();
    recalcTotals();
})();
</script>
