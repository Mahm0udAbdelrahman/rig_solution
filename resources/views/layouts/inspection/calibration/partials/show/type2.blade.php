{{-- Pressure Gauge calibration certificate — mirrors the "Calibration Certificate" sheet of RS-CAL-P11-F01 Pressure Gauge.xlsx (columns B..L).
     Header, client and environmental conditions are shared by all calibration certificates (partials/show/certificate).
     'pgVacuum' => true: page 1 of the Pressure - Vacuum Gauge certificate: the pressure results, or the vacuum results when
     only those are written in. With both, the vacuum page (partials/show/type5_vacuum) follows and carries the specification
     statement and the Approve / Issue buttons; with one table this is the whole certificate. --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$unit = $model->read_out_unit ?: 'psi';
	$pgVacuum = $pgVacuum ?? false;
	// 'pgWeight' => true: Weight Indicator Gauge (RS-CAL-P11-F04): UUC also in the weight unit, client captions, no reference due date
	$pgWeight = $pgWeight ?? false;
	$results = $model->calibration_results;

	// Pressure - Vacuum Gauge: page 1 shows the first table written in; it is the only page when the other one is empty
	$vacuumFirst = $pgVacuum && $model->certificateTables()[0] === 'vacuum_results';
	$singlePage = !$pgVacuum || count($model->certificateTables()) === 1;
	$method = $model->calibration_method;
	if ($vacuumFirst) {
		$results = $model->vacuum_results;
		$method = $model->vacuum_calibration_method ?: $model::CALIBRATION_METHODS['Vacuum'];
	}

	$pt = fn ($points) => $cert::rowHeight($points);
	$pct = fn ($v) => is_numeric(trim((string) $v)) ? trim((string) $v) . '%' : $v;

	// calibration range = lowest / highest measured UUC value of the results table
	$rangeMin = $results['range_min'] ?? $model->range_from;
	$rangeMax = $results['range_max'] ?? $model->range_to;
	if ($vacuumFirst) {
		// vacuum range from 0 down to the deepest vacuum (0 TO -14), as on the vacuum page
		[$rangeMin, $rangeMax] = [$results['range_max'] ?? '0', $results['range_min'] ?? $model->range_from];
	}

	$colgroup = $cert::colgroup();
@endphp
@include('layouts.inspection.calibration.partials.show.certificate.styles')

<div class="pgx page_in">
	@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code])

	@include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model, 'labels' => $pgWeight ? ['client' => 'Client Name:', 'address' => 'Address:'] : []])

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

	@include('layouts.inspection.calibration.partials.show.certificate.reference', ['withDueDate' => !$pgWeight])

	{{-- Rows 30-32: calibration method --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(25.95) }}"><td colspan="11" class="sec">Calibration Method</td></tr>
		<tr style="height: {{ $pt(55.8) }}"><td colspan="11" class="abadi c f18">{!! nl2br(e(rtrim((string) $method, ". \n"))) !!}.</td></tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.results', [
		'title' => $vacuumFirst ? 'Vacuum Calibration Results' : ($pgVacuum ? 'Pressure Calibration Results' : 'Calibration Results'),
		'results' => $results,
		'rangeFrom' => $rangeMin,
		'rangeTo' => $rangeMax,
		'permissibleError' => $vacuumFirst ? $model->vacuum_max_permissible_error : $model->max_permissible_error,
		'uncertainty' => $vacuumFirst ? $model->vacuum_uncertainty : $model->uncertainty,
		'unit' => $unit,
		'remarks' => $model->remarks,
		'weightUnit' => $pgWeight ? (data_get($model, 'calibration_details.weight_unit') ?: 'lbf') : null,
	])

	@if($singlePage)
		@include('layouts.inspection.calibration.partials.show.certificate.statement')
	@endif

	@include('layouts.inspection.calibration.partials.show.certificate.signatures', ['withActions' => $singlePage])

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
