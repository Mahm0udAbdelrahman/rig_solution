{{-- Control Valve certificate, page 1 — "TEST CERTIFICATE" sheet of RS-CAL-P11-F08 Control Valve (rows 2-57): hydrostatic & pneumatic
     pressure tests and their chart. Page 2 (functional test) is partials/show/type8_page2, with the Approve / Issue buttons. --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$details = $model->calibration_details ?: [];
	$unit = $model->read_out_unit ?: 'psi';
	$tests = array_values(array_filter((array) data_get($details, 'pressure_tests', []), fn ($row) => is_array($row) && trim(($row['name'] ?? '') . ($row['pressure'] ?? '')) !== ''));
	$testCount = max(count($tests), 1);
	$result = data_get($details, 'pressure_result');
@endphp
@include('layouts.inspection.calibration.partials.show.certificate.styles')

<div class="pgx page_in">
	@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code])

	@include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model, 'labels' => [
		'date' => 'Calibration Date',
		'receipt' => 'Receipt Date',
		'due' => 'Due Date (as Required)',
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.equipment', ['title' => 'Equipment Under Test', 'spans' => [2, 3, 3, 3], 'rows' => [
		['Description:', $model->equipment_description, 'Set Pressure:', trim(data_get($details, 'set_pressure') . ' ' . $unit)],
		['Serial No:', $model->serial_number, 'Medium:', data_get($details, 'medium')],
		['Asset Number:', $model->code_number, 'Type:', data_get($details, 'valve_type')],
		['Manufacturer:', $model->manufacturer, 'Inlet Size:', data_get($details, 'inlet_size')],
		['Model:', $model->model, 'Unit Segment Location:', $model->unit_segment_location],
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.reference')

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model])

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Hydrostatic & Pneumatic Test Method', 'text' => $model->calibration_method ?: $model::TEST_METHOD])

	{{-- Rows 34-41: test results --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30) }}"><td colspan="11" class="sec">Test Results</td></tr>
		<tr style="height: {{ $pt(93) }}">
			<td colspan="11" class="b l f16" style="font-family: Cambria, Georgia, serif;">FINAL TEST RESULTS:<br>-BELOW INFORMATION TABLE AND CHART INDICATE ACTUAL READING DURING THE TEST.<br>-THE ABOVE ITEM WAS TESTED WITHOUT ANY PRESSURE LEAKAGE OR OTHER VISIBLE DEFECTS AT TIME OF TEST.<br>-AT THE END OF TABLE I WILL GIVE THE TEST RESULT, WHETHER IT WAS PASSED OR FAILED.</td>
		</tr>
		<tr style="height: {{ $pt(30) }}"><td colspan="11" class="tnr b c f20 pgx-dark g15">Information Test</td></tr>
		<tr style="height: {{ $pt(48) }}">
			<td colspan="4" class="rh">Test Pressure</td>
			<td colspan="2" class="rh">Test Holding Time</td>
			<td class="rh">Medium (Fluid)</td>
			<td colspan="2" class="rh">Test Temp.(˚C)</td>
			<td colspan="2" class="rh">Result</td>
		</tr>
		@foreach($tests as $i => $row)
			<tr style="height: {{ $pt(60) }}">
				<td colspan="2" class="labt" style="font-size: 12.2px;">{{ $row['name'] ?? '' }}@if(!empty($row['note']))<br>{{ $row['note'] }}@endif</td>
				<td class="val">{{ $row['pressure'] ?? '' }}</td>
				<td class="val pgx-mid">{{ $row['unit'] ?? '' }}</td>
				<td class="val">{{ $row['holding'] ?? '' }}</td>
				<td class="val pgx-mid">{{ $row['holding_unit'] ?? '' }}</td>
				<td class="val">{{ $row['medium'] ?? '' }}</td>
				<td class="val">{{ $row['temperature'] ?? '' }}</td>
				@if($i === 0)
					<td rowspan="{{ $testCount }}" class="val pgx-mid">˚C</td>
					<td colspan="2" rowspan="{{ $testCount }}" class="tnr b c f20" style="{{ $result === 'Failed' ? 'color: #c00000;' : '' }}">{{ $result }}</td>
				@endif
			</tr>
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.chart', ['maxHeight' => 150])

	@include('layouts.inspection.calibration.partials.show.certificate.signatures', ['withActions' => false])

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
