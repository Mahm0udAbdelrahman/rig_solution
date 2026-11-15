{{--
    Results table of the Slew Bend certificate pages (RS-CAL-P11-F09): two readings, error, error % and one merged expanded
    uncertainty (%) for all rows.
    @include('layouts.inspection.calibration.partials.show.certificate.error_table', [
        'title' => 'Calibration Results', 'headers' => ['Applied Load', 'UUT Reading', 'Erorr', '±3 %'], 'mergeError' => false,
        'unit' => 'KN', 'rows' => $model->load_results, 'first' => 'applied', 'second' => 'reading', 'uncertainty' => '0.36',
    ])
    'mergeError' => true puts the error and error % columns under one header (page 2: "Erorr (V mas) - (V ref)").
--}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$rowCount = max(count($rows), 1);
	$uncertaintyText = trim((string) $uncertainty);
	if (is_numeric($uncertaintyText)) {
		$uncertaintyText .= '%';
	}
@endphp
<table class="blk">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">{{ $title }}</td></tr>
	<tr style="height: {{ $pt(45) }}">
		<td colspan="2" class="rh">{!! $headers[0] !!}</td>
		<td colspan="3" class="rh">{!! $headers[1] !!}</td>
		@if(!empty($mergeError))
			<td colspan="2" class="rh">{!! $headers[2] !!}</td>
		@else
			<td class="rh">{!! $headers[2] !!}</td>
			<td class="rh">{!! $headers[3] !!}</td>
		@endif
		<td colspan="4" class="rh">± Uncertainty<br>(UEXP %)</td>
	</tr>
	<tr style="height: {{ $pt(24) }}">
		<td colspan="2" class="aptos b c f18 pgx-mid g15">{{ $unit }}</td>
		<td colspan="3" class="aptos b c f18 pgx-mid g15">{{ $unit }}</td>
		<td class="aptos b c f18 pgx-mid g15">{{ $unit }}</td>
		<td class="aptos b c f18 pgx-mid g15">%</td>
		<td colspan="4" class="g15"></td>
	</tr>
	@foreach($rows as $i => $row)
		<tr style="height: {{ $pt(28) }}">
			<td colspan="2" class="val">{{ $row[$first] ?? '' }}</td>
			<td colspan="3" class="val">{{ $row[$second] ?? '' }}</td>
			<td class="val">{{ $row['error'] }}</td>
			<td class="val">{{ $row['error_percent'] }}</td>
			@if($i === 0)
				<td colspan="4" rowspan="{{ $rowCount }}" class="val">{{ $uncertaintyText }}</td>
			@endif
		</tr>
	@endforeach
</table>
