{{-- Control Valve certificate, page 2 — rows 60-103 of the RS-CAL-P11-F08 sheet: functional & calibration test (input signal,
     target / actual travel, hysteresis), travel chart, specification, signatures with the Approve / Issue buttons. --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$details = $model->calibration_details ?: [];
	$travel = array_values(array_filter((array) data_get($details, 'travel', []), fn ($row) => is_array($row) && trim((string) ($row['signal'] ?? '')) !== ''));
	$percent = fn ($v) => (trim((string) $v) === '') ? '' : (is_numeric(trim((string) $v)) ? trim((string) $v) . '%' : $v);
@endphp
<div class="card donw">
	<div class="card-content">
		<div class="card-body">
			<div class="pgx page_in">
				@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code, 'title' => 'TEST CERTIFICATE'])

				@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Functional & Calibration Test Method', 'text' => data_get($details, 'functional_method') ?: $model::FUNCTIONAL_METHOD])

				{{-- Rows 68-79: calibration test results --}}
				<table class="blk">
					{!! $colgroup !!}
					<tr style="height: {{ $pt(30) }}"><td colspan="11" class="sec">Calibration Test Results</td></tr>
					<tr style="height: {{ $pt(110) }}">
						<td colspan="11" class="b l f16" style="font-family: Cambria, Georgia, serif;">FINAL TEST RESULTS:<br>-BELOW INFORMATION TABLE INDICATE ACTUAL READING DURING THE TEST.<br>-THE ABOVE ITEM WAS TESTED AND FOUND OPEN AND CLOSE AUTOMATICALLY WITHOUT ANY PRESSURE LEAKAGE OR OTHER VISIBLE DEFECTS AT TIME OF TEST.<br>-Action On Air Failure (Fail-Safe Action) : {{ data_get($details, 'fail_safe') }}</td>
					</tr>
					<tr style="height: {{ $pt(45) }}">
						<td colspan="2" class="rh">INPUT SIGNAL</td>
						<td class="rh">PSI</td>
						<td colspan="2" class="rh">TARGET TRAVEL</td>
						<td class="rh">%</td>
						<td colspan="2" class="rh">ACTUAL TRAVEL %</td>
						<td colspan="3" class="rh">HYSTERESIS %</td>
					</tr>
					@foreach($travel as $row)
						<tr style="height: {{ $pt(32) }}">
							<td class="val">{{ $row['signal'] ?? '' }}</td>
							<td class="val pgx-mid">PSI</td>
							<td class="val b">{{ $row['position'] ?? '' }}</td>
							<td class="val">{{ $row['target'] ?? '' }}</td>
							<td class="val pgx-mid">%</td>
							<td class="val b">{{ $row['state'] ?? '' }}</td>
							<td class="val">{{ $row['actual'] ?? '' }}</td>
							<td class="val pgx-mid">{{ trim((string) ($row['actual'] ?? '')) === '' ? '' : '%' }}</td>
							<td colspan="3" class="val">{{ $percent($row['hysteresis'] ?? '') }}</td>
						</tr>
					@endforeach
				</table>

				@include('layouts.inspection.calibration.partials.show.certificate.chart', ['field' => 'test_chart_2', 'maxHeight' => 220])

				@include('layouts.inspection.calibration.partials.show.certificate.statement')

				@include('layouts.inspection.calibration.partials.show.certificate.signatures')

				@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
			</div>
			@include('layouts.inspection.calibration.partials.show.certificate.page_end', ['page' => '2 of 2'])
		</div>
	</div>
</div>
