{{-- Slew Bend machine certificate, page 2 — rows 55-89 of the RS-CAL-P11-F09 sheet: displacement check against the second
     reference standard (calibration_details.reference2), statement, signatures with the Approve / Issue buttons. --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$details = $model->calibration_details ?: [];
	$ref = (array) data_get($details, 'reference2', []);
	$unit = data_get($details, 'displacement_unit') ?: 'mm';
	$rangeText = trim((string) ($ref['range'] ?? ''));
@endphp
<div class="card donw">
	<div class="card-content">
		<div class="card-body">
			<div class="pgx page_in">
				@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code])

				{{-- Rows 60-64: reference standard of the displacement check --}}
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
						<td colspan="4" class="verdana c f18 pgx-dark">{{ $ref['description'] ?? '' }}</td>
						<td colspan="3" class="verdana c f18 pgx-dark">{{ $ref['certificate_number'] ?? '' }}</td>
						<td class="verdana c f16 pgx-dark">{{ $cert::date($ref, 'due_date') ?: '--' }}</td>
						<td colspan="3" class="verdana c f18 pgx-mid">{{ $ref['traceability'] ?? '' }}</td>
					</tr>
					<tr style="height: {{ $pt(31.95) }}">
						<td colspan="2" class="hd">Serial,No.</td>
						<td colspan="2" class="hd">Manufacturer.</td>
						<td colspan="2" class="hd">Model.</td>
						<td colspan="2" class="hd">Range.</td>
						<td colspan="3" class="hd">Resolution</td>
					</tr>
					<tr style="height: {{ $pt(40.2) }}">
						<td colspan="2" class="verdana c f18">{{ $ref['serial_number'] ?? '' }}</td>
						<td colspan="2" class="verdana c f18">{{ $ref['manufacturer'] ?? '' }}</td>
						<td colspan="2" class="verdana c f18">{{ $ref['model'] ?? '' }}</td>
						<td colspan="2" class="verdana c f16">{{ $rangeText === '' ? '' : (is_numeric(str_replace('-', '', $rangeText)) ? $rangeText . ' ' . $unit : $rangeText) }}</td>
						<td colspan="3" class="verdana c f18">{{ $ref['resolution'] ?? '' }}</td>
					</tr>
				</table>

				@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Calibration Method', 'text' => data_get($details, 'displacement_method') ?: $model::DISPLACEMENT_METHOD, 'class' => 'verdana c f18'])

				@include('layouts.inspection.calibration.partials.show.certificate.error_table', [
					'title' => 'Calibration Results',
					'headers' => ['The Reference Value<br>(V ref)', 'The Indicated Average Value<br>(V mas)', 'Erorr<br>(V mas) - (V ref)'],
					'mergeError' => true,
					'unit' => $unit,
					'rows' => $model->displacement_results,
					'first' => 'reference',
					'second' => 'indicated',
					'uncertainty' => data_get($details, 'displacement_uncertainty'),
				])

				@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['text' => $model->statement, 'class' => 'verdana l f14'])

				@include('layouts.inspection.calibration.partials.show.certificate.signatures')

				@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
			</div>
			@include('layouts.inspection.calibration.partials.show.certificate.page_end', ['page' => '2 of 2'])
		</div>
	</div>
</div>
