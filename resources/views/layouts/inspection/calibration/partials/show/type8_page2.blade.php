{{-- Control Valve test certificate, page 2 — only when both valve tables are written in: the rotary valve table, its chart,
     specification, signatures with the Approve / Issue buttons. --}}
<div class="card donw">
	<div class="card-content">
		<div class="card-body">
			<div class="pgx page_in">
				@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code, 'title' => 'TEST CERTIFICATE'])

				@include('layouts.inspection.calibration.partials.show.type8_table', ['table' => 'rotary', 'chartHeight' => 220])

				@include('layouts.inspection.calibration.partials.show.certificate.statement')

				@include('layouts.inspection.calibration.partials.show.certificate.signatures')

				@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
			</div>
			@include('layouts.inspection.calibration.partials.show.certificate.page_end', ['page' => '2 of 2'])
		</div>
	</div>
</div>
