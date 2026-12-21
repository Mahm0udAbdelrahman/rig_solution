{{-- Filter row under the header of the safe / bank transactions table (one box per column, Action excluded).
     Filters are applied on the server (?tx[...]) before the latest-100 limit.
     @include('layouts.work-flow._transaction-filters', ['filters' => $transaction_filters ?? []]) inside <thead>, after the header row. --}}
@php
	$filters = $filters ?? [];
	$text = function ($key, $placeholder) use ($filters) {
		return '<input type="text" form="tx-filter-form" name="tx[' . $key . ']" value="' . e($filters[$key] ?? '') . '" class="form-control form-control-sm js-tx-filter" placeholder="' . e($placeholder) . '">';
	};
	$select = function ($key, array $options) use ($filters) {
		$html = '<select form="tx-filter-form" name="tx[' . $key . ']" class="form-control form-control-sm js-tx-filter"><option value="">All</option>';
		foreach ($options as $value => $label) {
			$html .= '<option value="' . e($value) . '"' . ((string) ($filters[$key] ?? '') === (string) $value ? ' selected' : '') . '>' . e($label) . '</option>';
		}
		return $html . '</select>';
	};
@endphp
<tr class="tx-filter-row">
	<th>{!! $text('code', 'Code') !!}</th>
	<th><input type="date" form="tx-filter-form" name="tx[date]" value="{{ $filters['date'] ?? '' }}" class="form-control form-control-sm js-tx-filter"></th>
	<th>{!! $select('direction', ['in' => 'IN', 'out' => 'OUT']) !!}</th>
	<th>{!! $text('category', 'Category') !!}</th>
	<th>{!! $text('amount', 'Amount') !!}</th>
	<th>{!! $text('counter', 'Counter Account') !!}</th>
	<th>{!! $text('payment', 'Payment') !!}</th>
	<th>{!! $text('accountant', 'Accountant') !!}</th>
	<th>{!! $select('status', ['approved' => 'Approved', 'pending_approval' => 'Pending', 'rejected' => 'Rejected', 'draft' => 'Draft']) !!}</th>
	<th>{!! $text('reference', 'Reference') !!}</th>
	<th>{!! $text('by', 'By') !!}</th>
	<th class="align-middle">
		@if(!empty($filters))
			<a href="{{ url()->current() }}" class="btn btn-sm btn-light border">Clear</a>
		@endif
	</th>
</tr>
@once
	<style>
		.tx-filter-row th { padding: 4px !important; background: #f9fafc; }
		.tx-filter-row .form-control-sm { min-width: 80px; font-weight: 400; }
	</style>
	<script>
		// a list filter applies at once; a text filter applies on Enter (the form submits) or when the box is left
		(function () {
			var submitted = false;
			var applyFilters = function (event) {
				var form = document.getElementById('tx-filter-form');
				if (!form || submitted || !event.target.classList || !event.target.classList.contains('js-tx-filter')) {
					return;
				}
				submitted = true;
				form.submit();
			};
			document.addEventListener('change', applyFilters);
			document.addEventListener('keydown', function (event) {
				if (event.key === 'Enter' && event.target.classList && event.target.classList.contains('js-tx-filter')) {
					event.preventDefault();
					applyFilters(event);
				}
			});
		})();
	</script>
@endonce
