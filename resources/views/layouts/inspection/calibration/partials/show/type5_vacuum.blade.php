{{-- Pressure - Vacuum Gauge certificate, page 2 — "Calibration Certificate" sheet of RS-CAL-P11-F03 (rows 69-110):
     header, vacuum calibration method, vacuum results, specification + statement, signatures (with the Approve / Issue
     buttons) and form footer. Rendered as its own paper (.donw) so the PDF gets a second page. --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$unit = $model->read_out_unit ?: 'psi';
	$vacuum = $model->vacuum_results;
	$pt = fn ($points) => $cert::rowHeight($points);
	$footerAddress = \App\Models\GeneralInfo\FooterAddress::getFooterAddress();
@endphp
<div class="card donw">
	<div class="card-content">
		<div class="card-body">
			<div class="pgx page_in">
				@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code])

				{{-- Rows 73-75: calibration method of the vacuum results --}}
				<table class="blk">
					{!! $cert::colgroup() !!}
					<tr style="height: {{ $pt(25.95) }}"><td colspan="11" class="sec">Calibration Method</td></tr>
					<tr style="height: {{ $pt(55.8) }}"><td colspan="11" class="abadi c f18">{!! nl2br(e(rtrim((string) ($model->vacuum_calibration_method ?: $model::CALIBRATION_METHODS['Vacuum']), ". \n"))) !!}.</td></tr>
				</table>

				{{-- Rows 77-94: vacuum results, range from 0 down to the deepest vacuum (0 TO -14) --}}
				@include('layouts.inspection.calibration.partials.show.certificate.results', [
					'title' => 'Vacuum Calibration Results',
					'results' => $vacuum,
					'rangeFrom' => $vacuum['range_max'] ?? '0',
					'rangeTo' => $vacuum['range_min'] ?? $model->range_from,
					'permissibleError' => $model->vacuum_max_permissible_error,
					'uncertainty' => $model->vacuum_uncertainty,
					'unit' => $unit,
					'remarks' => $model->remarks,
				])

				@include('layouts.inspection.calibration.partials.show.certificate.statement')

				@include('layouts.inspection.calibration.partials.show.certificate.signatures')

				@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
			</div>
			<div class="row mt-1 text-center" style="font-size: 8.5px; font-weight: 700; color: #000; justify-content: center; width: 100%;">
				<div class="col-12 text-center">
					<p class="mb-0" style="white-space: nowrap; font-size: 8.5px; font-weight: 700;">
						{!! $footerAddress->getPartsHtml() !!}
					</p>
					<p class="mb-0" style="font-size: 11px; font-weight: 600;">Page 2 of 2</p>
				</div>
			</div>
		</div>
	</div>
</div>
