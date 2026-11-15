{{-- Pressure chart of the test certificates (the merged picture area under the results table), only when uploaded.
     'maxHeight' (px) keeps the certificate on its one A4 paper (.donw is 1664px high): relief valve 150, hydrostatic test 160.
     Optional 'field' (default test_chart), e.g. test_chart_2 for the second page of the control valve certificate. --}}
@php $chartPath = $model->{$field ?? 'test_chart'} ?? null; @endphp
@if(!empty($chartPath) && Storage::disk('public')->exists($chartPath))
	<table class="blk">
		{!! \App\Support\CalibrationCertificate::colgroup() !!}
		<tr><td colspan="11" class="c" style="padding: 4px;"><img src="{{ Storage::url($chartPath) }}" alt="Pressure chart" style="max-width: 100%; max-height: {{ $maxHeight ?? 150 }}px;"></td></tr>
	</table>
@endif
