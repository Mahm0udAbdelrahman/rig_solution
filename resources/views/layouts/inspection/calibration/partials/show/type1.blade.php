{{-- Hydrostatic Pressure Test certificate — mirrors the "TEST CERTIFICATE" sheet of RS-CAL-P11-F06 Hydrostatic Pressure Test
     Of Pipe Line.xls (columns B..L). Older Pressure Test reports are shown through CalibrationPressureTest::hydro_test. --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$h = $model->hydro_test;
	$unit = $h['unit'];
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	// older reports typed the unit with the value ("5000 Psi"): only plain numbers get the unit
	$withUnit = fn ($v) => ($v === null || $v === '') ? '' : (is_numeric(str_replace(',', '.', $v)) ? $v . ' ' . $unit : $v);
	$equipment = [
		['Description:', $model->equipment_description, 'Working Pressure:', $withUnit($h['working_pressure'])],
		['Serial No:', $model->serial_number, 'Test Pressure:', $withUnit($h['test_pressure'])],
		['ID Number:', $model->code_number, 'Size & Fitting Type:', $h['size_fitting']],
		['Manufacturer:', $model->manufacturer, 'Length Or Capacity', $h['length_capacity']],
		['Model:', $model->model, 'Medium (Fluid):', $h['medium']],
	];
	$stages = [
		['Low Pressure<br>10% of the actual pressure', $h['low_pressure'], $h['low_holding'], $h['low_temperature']],
		['High Pressure<br>100% of actual pressure', $h['high_pressure'], $h['high_holding'], $h['high_temperature']],
	];
@endphp
@include('layouts.inspection.calibration.partials.show.certificate.styles')

<div class="pgx page_in">
	@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code, 'title' => 'HYDROSTATIC TEST CERTIFICATE'])

	@include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model, 'labels' => ['location' => 'Test Location:', 'date' => 'Test Date:', 'due' => 'Test Due Date:']])

	{{-- Rows 12-17: equipment under test --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30.75) }}"><td colspan="11" class="sec">Equipment Under Test</td></tr>
		@foreach($equipment as [$leftLabel, $leftValue, $rightLabel, $rightValue])
			<tr style="height: {{ $pt(39) }}">
				<td colspan="2" class="labt">{{ $leftLabel }}</td>
				<td colspan="4" class="val">{{ $leftValue }}</td>
				<td colspan="2" class="labt">{{ $rightLabel }}</td>
				<td colspan="3" class="val">{{ $rightValue }}</td>
			</tr>
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.reference')

	{{-- Rows 25-26: test method --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(24) }}"><td colspan="11" class="sec">Test Method</td></tr>
		<tr style="height: {{ $pt(36) }}">
			<td colspan="2" class="labt">Based on Standard:</td>
			<td colspan="9" class="verdana l f18">{{ $model->calibration_method ?: $model::TEST_METHOD }}</td>
		</tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model, 'title' => 'Environmental Conditions During Testing', 'testSite' => $h['test_site']])

	{{-- Rows 33-39: test results --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30) }}"><td colspan="11" class="sec">Test Results</td></tr>
		<tr style="height: {{ $pt(93) }}">
			<td colspan="11" class="b l f16" style="font-family: Cambria, Georgia, serif;">FINAL TEST RESULTS:<br>-BELOW INFORMATION TABLE AND CHART INDICATE ACTUAL READING DURING THE TEST.<br>-THE ABOVE ITEM WAS TESTED WITHOUT ANY PRESSURE LEAKAGE OR OTHER VISIBLE DEFECTS AT TIME OF TEST.<br>-AT THE END OF TABLE I WILL GIVE THE TEST RESULT, WHETHER IT WAS PASSED OR FAILED.</td>
		</tr>
		<tr style="height: {{ $pt(30) }}"><td colspan="11" class="tnr b c f20 pgx-dark g15">Information Test</td></tr>
		<tr style="height: {{ $pt(27.75) }}">
			<td colspan="4" class="rh">Test Pressure</td>
			<td colspan="2" rowspan="2" class="rh">Test Holding Time</td>
			<td rowspan="2" class="rh">Medium (Fluid)</td>
			<td colspan="2" rowspan="2" class="rh">Test Temp.(˚C)</td>
			<td colspan="2" rowspan="2" class="rh">Result</td>
		</tr>
		<tr style="height: {{ $pt(27.75) }}">
			<td colspan="2" class="val b">{{ $h['test_pressure'] }}</td>
			<td colspan="2" class="val b pgx-mid">{{ $unit }}</td>
		</tr>
		@foreach($stages as $i => [$label, $pressure, $holding, $temperature])
			<tr style="height: {{ $pt(68) }}">
				<td colspan="2" class="labt" style="font-size: 12.2px;">{!! $label !!}</td>
				<td class="val">{{ $pressure }}</td>
				<td class="val pgx-mid">{{ ($pressure === null || $pressure === '') ? '' : $unit }}</td>
				<td class="val">{{ $holding }}</td>
				<td class="val pgx-mid">{{ ($holding === null || $holding === '') ? '' : $h['holding_unit'] }}</td>
				@if($i === 0)
					<td rowspan="2" class="val">{{ $h['medium'] }}</td>
				@endif
				<td class="val">{{ $temperature }}</td>
				<td class="val pgx-mid">{{ ($temperature === null || $temperature === '') ? '' : '˚C' }}</td>
				@if($i === 0)
					<td colspan="2" rowspan="2" class="tnr b c f20" style="{{ $h['result'] === 'Failed' ? 'color: #c00000;' : '' }}">{{ $h['result'] }}</td>
				@endif
			</tr>
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.chart', ['maxHeight' => 160])

	@include('layouts.inspection.calibration.partials.show.certificate.statement')

	@include('layouts.inspection.calibration.partials.show.certificate.signatures', ['signLabels' => ['Tested By<br>(Technician)', 'Issued By<br>(QA Officer)', 'Reviewed By<br>(Technical Manager)']])

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')

	@include('layouts.inspection.calibration.partials.show.certificate.validity')
</div>
