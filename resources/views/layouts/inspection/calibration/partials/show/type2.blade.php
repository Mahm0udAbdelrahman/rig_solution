{{-- Pressure Gauge calibration certificate — mirrors the "Calibration Certificate" sheet of RS-CAL-P11-F01 Pressure Gauge.xlsx (columns B..L).
     Header, client and environmental conditions are shared by all calibration certificates (partials/show/certificate).
     'pgVacuum' => true: page 1 of the Pressure - Vacuum Gauge certificate (pressure results; the specification
     statement and the Approve / Issue buttons are on the vacuum page, partials/show/type5_vacuum). --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$unit = $model->read_out_unit ?: 'psi';
	$pgVacuum = $pgVacuum ?? false;
	$results = $model->calibration_results;

	$pt = fn ($points) => $cert::rowHeight($points);
	$pct = fn ($v) => is_numeric(trim((string) $v)) ? trim((string) $v) . '%' : $v;

	// calibration range = lowest / highest measured UUC value of the results table
	$rangeMin = $results['range_min'] ?? $model->range_from;
	$rangeMax = $results['range_max'] ?? $model->range_to;

	$colgroup = $cert::colgroup();
@endphp
@include('layouts.inspection.calibration.partials.show.certificate.styles')

<div class="pgx page_in">
	@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code])

	@include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model])

	{{-- Rows 13-18: equipment under calibration --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27.6) }}"><td colspan="11" class="sec">Equipment Under Calibration</td></tr>
		<tr style="height: {{ $pt(39.75) }}">
			<td colspan="2" class="labt">Description:</td>
			<td colspan="3" class="val">{{ $model->equipment_description }}</td>
			<td colspan="2" class="labt">Resolution:</td>
			<td style="border-right: 0;"></td>
			<td class="val" style="border-left: 0;">{{ $model->resolution }}</td>
			<td colspan="2" class="val l">{{ $unit }}</td>
		</tr>
		<tr style="height: {{ $pt(39.75) }}">
			<td colspan="2" class="labt">Serial No:</td>
			<td colspan="3" class="val">{{ $model->serial_number }}</td>
			<td colspan="2" class="labt">Accuracy Class:</td>
			<td colspan="4" class="val">{{ $pct($model->type) }}</td>
		</tr>
		<tr style="height: {{ $pt(39.75) }}">
			<td colspan="2" class="labt">Asset Number:</td>
			<td colspan="3" class="val">{{ $model->code_number }}</td>
			<td colspan="2" class="labt">Device Range:</td>
			@if($model->range_from !== null || $model->range_to !== null)
				<td class="val r" style="border-right: 0;">{{ $model->range_from }}</td>
				<td class="val pgx-mid" style="border-left: 0; border-right: 0;">TO</td>
				<td class="val l" style="border-left: 0;">{{ $model->range_to }}</td>
				<td class="val l">{{ $unit }}</td>
			@else
				<td colspan="4" class="val">{{ $model->range }}</td>
			@endif
		</tr>
		<tr style="height: {{ $pt(39.75) }}">
			<td colspan="2" class="labt">Manufacturer:</td>
			<td colspan="3" class="val">{{ $model->manufacturer }}</td>
			<td colspan="2" class="labt">Digital Or Analog:</td>
			<td colspan="4" class="val">{{ $model->digital_analog }}</td>
		</tr>
		<tr style="height: {{ $pt(39.75) }}">
			<td colspan="2" class="labt">Model:</td>
			<td colspan="3" class="val">{{ $model->model }}</td>
			<td colspan="2" class="labt">Unit Segment Location:</td>
			<td colspan="4" class="val">{{ $model->unit_segment_location }}</td>
		</tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model])

	{{-- Rows 24-28: reference standards --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(32.25) }}"><td colspan="11" class="sec">Reference Standards Used:</td></tr>
		<tr style="height: {{ $pt(30) }}">
			<td colspan="4" class="hd">Description.</td>
			<td colspan="3" class="hd">Certificate No.</td>
			<td class="hd">Due Date</td>
			<td colspan="3" class="hd">Traceability.</td>
		</tr>
		<tr style="height: {{ $pt(30) }}">
			<td colspan="4" class="verdana c f18 pgx-dark">{{ $model->device_description }}</td>
			<td colspan="3" class="verdana c f18 pgx-dark">{{ $model->certificate_number }}</td>
			<td class="verdana c f18 pgx-dark">{{ $model->certificateDate('device_calibration_date') ?: '--' }}</td>
			<td colspan="3" class="verdana c f18 pgx-mid">{{ $model->device_traceability }}</td>
		</tr>
		<tr style="height: {{ $pt(31.95) }}">
			<td colspan="2" class="hd">Serial,No.</td>
			<td colspan="2" class="hd">Manufacturer.</td>
			<td colspan="2" class="hd">Model.</td>
			<td colspan="2" class="hd">Range.</td>
			<td colspan="3" class="hd">Accuracy</td>
		</tr>
		<tr style="height: {{ $pt(40.2) }}">
			<td colspan="2" class="verdana c f18">{{ $model->device_serial_number }}</td>
			<td colspan="2" class="verdana c f18">{{ $model->device_manufacturer }}</td>
			<td colspan="2" class="verdana c f18">{{ $model->device_model }}</td>
			<td colspan="2" class="verdana c f16">{{ $model->device_range }}</td>
			<td colspan="3" class="verdana c f18">{{ $pct($model->device_accuracy) }}</td>
		</tr>
	</table>

	{{-- Rows 30-32: calibration method --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(25.95) }}"><td colspan="11" class="sec">Calibration Method</td></tr>
		<tr style="height: {{ $pt(55.8) }}"><td colspan="11" class="abadi c f18">{!! nl2br(e(rtrim((string) $model->calibration_method, ". \n"))) !!}.</td></tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.results', [
		'title' => $pgVacuum ? 'Pressure Calibration Results' : 'Calibration Results',
		'results' => $results,
		'rangeFrom' => $rangeMin,
		'rangeTo' => $rangeMax,
		'permissibleError' => $model->max_permissible_error,
		'uncertainty' => $model->uncertainty,
		'unit' => $unit,
		'remarks' => $model->remarks,
	])

	@unless($pgVacuum)
		@include('layouts.inspection.calibration.partials.show.certificate.statement')
	@endunless

	@include('layouts.inspection.calibration.partials.show.certificate.signatures', ['withActions' => !$pgVacuum])

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
