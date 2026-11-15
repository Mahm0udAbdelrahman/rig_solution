{{--
    Pressure results table of the Pressure Gauge / Pressure - Vacuum Gauge certificates (Excel rows 34-51).
    @include('layouts.inspection.calibration.partials.show.certificate.results', [
        'title' => 'Calibration Results', 'results' => $model->calibration_results, 'rangeFrom' => ..., 'rangeTo' => ...,
        'permissibleError' => $model->max_permissible_error, 'uncertainty' => $model->uncertainty, 'unit' => $unit, 'remarks' => $model->remarks,
    ])
    Optional 'weightUnit' (e.g. lbf) splits the UUC column into the pressure reading and the weight reading.
--}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	// numbers are shown exactly as typed (decimals kept)
	$num = fn ($v) => trim((string) $v);
	$resultRows = $results['rows'];
	// Weight Indicator Gauge: the UUC column shows the reading in the pressure unit and in the weight unit (lbf)
	$weightUnit = $weightUnit ?? null;
	$rowCount = max(count($resultRows), 1);
@endphp
{{-- Rows 34-51: calibration results --}}
<table class="blk">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $pt(28.2) }}"><td colspan="11" class="sec">{{ $title }}</td></tr>
	<tr style="height: {{ $pt(48.9) }}">
		<td colspan="11" class="verdana l f16" style="border-bottom: 1px dashed #000;">The instrument was calibrated against laboratory standards whose values are traceable to recognized National Standards. The uncertainty limits quoted refer to the measured values only, with no account being taken of the instruments ability to maintain its calibration.</td>
	</tr>
	<tr class="nb tnr b f18" style="height: {{ $pt(43.2) }}">
		<td colspan="2" class="c pgx-dark">Calibration Range</td>
		<td class="r">{{ $rangeFrom }}</td>
		<td class="pgx-dark">{{ $unit }}</td>
		<td class="c pgx-dark">TO</td>
		<td class="r">{{ $rangeTo }}</td>
		<td class="l pgx-dark">{{ $unit }}</td>
		<td colspan="2" class="c pgx-dark">Permissible error: &nbsp; ±</td>
		<td class="r">{{ $permissibleError }}</td>
		<td class="pgx-dark">{{ $unit }}</td>
	</tr>
	<tr style="height: {{ $pt(72) }}">
		<td colspan="2" class="rh">Measured Current Value<br>UUC</td>
		<td class="rh">Raising Value<br>REF</td>
		<td class="rh">Correction</td>
		<td class="rh">Max Correction<br>Erorr</td>
		<td class="rh">Falling Value<br>REF</td>
		<td class="rh">Correction</td>
		<td class="rh">Max Correction<br>Erorr</td>
		<td colspan="3" class="rh">Expanded Uncertainty</td>
	</tr>
	<tr style="height: {{ $pt(30) }}">
		@if($weightUnit)
			<td class="aptos b c f20 pgx-mid">{{ $unit }}</td>
			<td class="aptos b c f20 pgx-mid">{{ $weightUnit }}</td>
		@else
			<td colspan="2" class="aptos b c f20 pgx-mid">{{ $unit }}</td>
		@endif
		<td colspan="3" class="aptos b c f20 pgx-mid">{{ $unit }}</td>
		<td colspan="3" class="aptos b c f20 pgx-mid">{{ $unit }}</td>
		<td class="aptos b r f20 pgx-dark g15">±</td>
		<td colspan="2" class="aptos b l f20 pgx-mid">{{ $unit }}</td>
	</tr>
	@foreach(range(0, $rowCount - 1) as $i)
		@php $row = $resultRows[$i] ?? []; @endphp
		<tr style="height: {{ $pt(36) }}">
			@if($weightUnit)
				<td class="val">{{ $num($row['instrument_reading'] ?? '') }}</td>
				<td class="val">{{ $num($row['weight_reading'] ?? '') }}</td>
			@else
				<td colspan="2" class="val">{{ $num($row['instrument_reading'] ?? '') }}</td>
			@endif
			<td class="val">{{ $num($row['pressure_rising'] ?? '') }}</td>
			<td class="val">{{ $num($row['p_error_rising'] ?? '') }}</td>
			@if($i === 0)
				<td rowspan="{{ $rowCount }}" class="val">{{ $num($results['max_rising']) }}</td>
			@endif
			<td class="val">{{ $num($row['pressure_falling'] ?? '') }}</td>
			<td class="val">{{ $num($row['p_error_failing'] ?? '') }}</td>
			@if($i === 0)
				<td rowspan="{{ $rowCount }}" class="val">{{ $num($results['max_falling']) }}</td>
				<td rowspan="{{ $rowCount }}" colspan="3" class="val">{{ $num($uncertainty) }}</td>
			@endif
		</tr>
	@endforeach
	<tr class="nb" style="height: {{ $pt(47.4) }}">
		<td class="tnr b c f20 pgx-mid">Remarks:</td>
		<td colspan="10" class="tnr l f16">{{ $remarks ?: 'N/A' }}</td>
	</tr>
</table>
