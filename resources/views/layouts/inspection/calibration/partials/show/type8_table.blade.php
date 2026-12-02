{{-- Control Valve certificate: one valve table with its results text and chart.
     'table' => 'travel' (linear valve: target / actual travel %) or 'rotary' (rotary valve: duration %, level / actual level °). --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$details = $model->calibration_details ?: [];
	$rows = $model->tableRows($table);
	$filled = fn ($v) => trim((string) $v) !== '';
	$percent = fn ($v) => !$filled($v) ? '' : (is_numeric(trim((string) $v)) ? trim((string) $v) . '%' : $v);
	$degree = fn ($v) => !$filled($v) ? '' : (is_numeric(trim((string) $v)) ? trim((string) $v) . '°' : $v);
@endphp
<table class="blk">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $pt(30) }}"><td colspan="11" class="sec">Test Results</td></tr>
	<tr style="height: {{ $pt(110) }}">
		<td colspan="11" class="b l f16" style="font-family: Cambria, Georgia, serif;">FINAL TEST RESULTS:<br>-BELOW INFORMATION TABLE INDICATE ACTUAL READING DURING THE TEST.<br>-THE ABOVE ITEM WAS TESTED AND FOUND OPEN AND CLOSE AUTOMATICALLY WITHOUT ANY PRESSURE LEAKAGE OR OTHER VISIBLE DEFECTS AT TIME OF TEST.<br>-Action On Air Failure (Fail-Safe Action) : {{ data_get($details, 'fail_safe') }}</td>
	</tr>
	@if($table === 'rotary')
		<tr style="height: {{ $pt(45) }}">
			<td colspan="2" class="rh">INPUT SIGNAL &nbsp; PSI</td>
			<td colspan="2" class="rh">Duration Valve %</td>
			<td colspan="2" class="rh">LEVEL °</td>
			<td colspan="2" class="rh">ACTUAL LEVEL °</td>
			<td colspan="3" class="rh">HYSTERESIS %</td>
		</tr>
		@foreach($rows as $row)
			<tr style="height: {{ $pt(32) }}">
				<td class="val">{{ $row['signal'] ?? '' }}</td>
				<td class="val pgx-mid">PSI</td>
				<td colspan="2" class="val">{{ $percent($row['duration'] ?? '') }}</td>
				<td class="val">{{ $degree($row['level'] ?? '') }}</td>
				<td class="val b">{{ $row['state'] ?? '' }}</td>
				<td colspan="2" class="val">{{ $degree($row['actual'] ?? '') }}</td>
				<td colspan="3" class="val">{{ $percent($row['hysteresis'] ?? '') }}</td>
			</tr>
		@endforeach
	@else
		<tr style="height: {{ $pt(45) }}">
			<td colspan="2" class="rh">INPUT SIGNAL</td>
			<td class="rh">PSI</td>
			<td colspan="2" class="rh">TARGET TRAVEL</td>
			<td class="rh">%</td>
			<td colspan="2" class="rh">ACTUAL TRAVEL %</td>
			<td colspan="3" class="rh">HYSTERESIS %</td>
		</tr>
		@foreach($rows as $row)
			<tr style="height: {{ $pt(32) }}">
				<td class="val">{{ $row['signal'] ?? '' }}</td>
				<td class="val pgx-mid">PSI</td>
				<td class="val b">{{ $row['position'] ?? '' }}</td>
				<td class="val">{{ $row['target'] ?? '' }}</td>
				<td class="val pgx-mid">%</td>
				<td class="val b">{{ $row['state'] ?? '' }}</td>
				<td class="val">{{ $row['actual'] ?? '' }}</td>
				<td class="val pgx-mid">{{ $filled($row['actual'] ?? '') ? '%' : '' }}</td>
				<td colspan="3" class="val">{{ $percent($row['hysteresis'] ?? '') }}</td>
			</tr>
		@endforeach
	@endif
</table>

@include('layouts.inspection.calibration.partials.show.certificate.chart', ['field' => $table === 'rotary' ? 'test_chart_2' : 'test_chart', 'maxHeight' => $chartHeight ?? 150])
