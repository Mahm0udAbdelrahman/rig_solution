{{-- Pressure Relief Valve test certificate — mirrors the "TEST CERTIFICATE" sheet of RS-CAL-P11-F05 Pressure Relief Valve.xlsx
     (columns B..L); results calculated like its Uncertainty sheet (App\Support\ReliefValveCalibration). --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$calc = \App\Support\ReliefValveCalibration::class;
	$unit = $model->read_out_unit ?: 'psi';
	$details = $model->calibration_details ?: [];
	$results = $model->relief_results;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$equipment = [
		['Description:', $model->equipment_description, 'Set Pressure:', trim(data_get($details, 'set_pressure') . ' ' . $unit)],
		['Serial No:', $model->serial_number, 'Medium:', data_get($details, 'medium')],
		['Asset Number:', $model->code_number, 'Type:', data_get($details, 'valve_type')],
		['Manufacturer:', $model->manufacturer, 'Inlet Size:', data_get($details, 'inlet_size')],
		['Model:', $model->model, 'Unit Segment Location:', $model->unit_segment_location],
	];
	$resultRows = [
		'cracking' => 'Cracking Pressure (C)',
		'set' => 'Set Pressure (S)',
		'reset' => 'Reset Pressure (R)',
	];
@endphp
@include('layouts.inspection.calibration.partials.show.certificate.styles')

<div class="pgx page_in">
	@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code, 'title' => 'TEST CERTIFICATE'])

	@include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model, 'labels' => ['location' => 'Test Location:', 'date' => 'Test Date:', 'due' => 'Due Date']])

	{{-- Rows 12-17: equipment under test --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30.75) }}"><td colspan="11" class="sec">Equipment Under Test</td></tr>
		@foreach($equipment as [$leftLabel, $leftValue, $rightLabel, $rightValue])
			<tr style="height: {{ $pt(39) }}">
				<td colspan="2" class="labt">{{ $leftLabel }}</td>
				<td colspan="3" class="val">{{ $leftValue }}</td>
				<td colspan="3" class="labt">{{ $rightLabel }}</td>
				<td colspan="3" class="val">{{ $rightValue }}</td>
			</tr>
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.reference')

	{{-- Rows 25-26: test method --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(24) }}"><td colspan="11" class="sec">Test Method</td></tr>
		<tr style="height: {{ $pt(86.25) }}"><td colspan="11" class="verdana l f16">{!! nl2br(e(trim((string) ($model->calibration_method ?: $model::TEST_METHOD)))) !!}</td></tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model])

	{{-- Rows 32-40: calibration test results --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27.75) }}"><td colspan="11" class="sec">Calibration Test Results</td></tr>
		<tr style="height: {{ $pt(76.5) }}">
			<td colspan="11" class="b l f16" style="font-family: Cambria, Georgia, serif;">FINAL TEST RESULTS:<br>-BELOW INFORMATION TABLE INDICATE ACTUAL READING DURING THE TEST.<br>-THE ABOVE ITEM WAS TESTED AND FOUND OPEN AUTOMATICALLY WITHOUT ANY PRESSURE LEAKAGE OR OTHER VISIBLE DEFECTS AT TIME OF TEST.</td>
		</tr>
		<tr style="height: {{ $pt(25.5) }}">
			<td colspan="2" rowspan="3" class="rh">Applied Pressure</td>
			<td colspan="3" class="rh">Values of Reference Standard</td>
			<td rowspan="2" class="rh">Mean Value<br>UUC</td>
			<td rowspan="2" class="rh">Deviation (C - S)<br>Deviation (R - S)</td>
			<td colspan="2" rowspan="2" class="rh">Expanded Uncertainty</td>
			<td colspan="2" rowspan="3" class="rh">Status</td>
		</tr>
		<tr style="height: {{ $pt(25.5) }}"><td colspan="3" class="val b pgx-mid">{{ $unit }}</td></tr>
		<tr style="height: {{ $pt(25.5) }}">
			<td class="val g15">1</td>
			<td class="val g15">2</td>
			<td class="val g15">3</td>
			<td class="aptos b c f20 pgx-mid g15">{{ $unit }}</td>
			<td class="aptos b c f20 pgx-mid g15">{{ $unit }}</td>
			<td class="aptos b r f20 pgx-dark g15">±</td>
			<td class="aptos b l f20 pgx-mid g15">{{ $unit }}</td>
		</tr>
		@foreach($resultRows as $key => $label)
			@php $row = $results['rows'][$key]; @endphp
			<tr style="height: {{ $pt(30) }}">
				<td colspan="2" class="labt" style="font-family: 'Calibri Light', Calibri, Arial, sans-serif;">{{ $label }}</td>
				@foreach(range(0, $calc::READINGS - 1) as $i)
					<td class="val">{{ trim((string) ($row['readings'][$i] ?? '')) }}</td>
				@endforeach
				<td class="val">{{ $calc::format($row['mean'], 1) }}</td>
				<td class="val">{{ $key === 'set' ? '' : $calc::format($row['deviation'], 3) }}</td>
				<td colspan="2" class="val">{{ $key === 'set' ? '' : $calc::format($row['U'], 3) }}</td>
				<td colspan="2" class="tnr c f18 b" style="{{ ($row['status'] ?? null) === 'Failed' ? 'color: #c00000;' : '' }}">{{ $row['status'] ?? '' }}</td>
			</tr>
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.chart', ['maxHeight' => 150])

	@include('layouts.inspection.calibration.partials.show.certificate.statement')

	@include('layouts.inspection.calibration.partials.show.certificate.signatures')

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')

	@include('layouts.inspection.calibration.partials.show.certificate.validity')
</div>
