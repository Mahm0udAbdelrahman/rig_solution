{{-- Control Valve test certificate, page 1 (RS-CAL-P11-F08): client, equipment, references, environment, test methods and the
     first valve table written in (linear, else rotary). With both tables the rotary one is on page 2 (partials/show/type8_page2,
     with the Approve / Issue buttons); with one table the certificate is this single page. --}}
@php
	$details = $model->calibration_details ?: [];
	$unit = $model->read_out_unit ?: 'psi';
	$tables = $model->certificateTables();
	$singlePage = count($tables) === 1;
@endphp
@include('layouts.inspection.calibration.partials.show.certificate.styles')

<div class="pgx page_in">
	@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code, 'title' => 'TEST CERTIFICATE'])

	@include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model, 'labels' => [
		'location' => 'Test Location:',
		'date' => 'Test Date',
		'receipt' => 'Receipt Date',
		'due' => 'Due Date (as Required)',
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.equipment', ['title' => 'Equipment Under Test', 'rows' => [
		['Description:', $model->equipment_description, 'Set Pressure:', trim(data_get($details, 'set_pressure') . ' ' . $unit)],
		['Serial No:', $model->serial_number, 'Medium:', data_get($details, 'medium')],
		['Asset Number:', $model->code_number, 'Type:', data_get($details, 'valve_type')],
		['Manufacturer:', $model->manufacturer, 'Inlet Size:', data_get($details, 'inlet_size')],
		['Model:', $model->model, 'Unit Segment Location:', $model->unit_segment_location],
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.reference')

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model, 'title' => 'Environmental Conditions'])

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Test Methods', 'text' => $model->calibration_method ?: $model::TEST_METHOD])

	@include('layouts.inspection.calibration.partials.show.type8_table', ['table' => $tables[0], 'chartHeight' => $singlePage ? 120 : 150])

	@if($singlePage)
		@include('layouts.inspection.calibration.partials.show.certificate.statement')
		@include('layouts.inspection.calibration.partials.show.certificate.signatures')
	@else
		@include('layouts.inspection.calibration.partials.show.certificate.signatures', ['withActions' => false])
	@endif

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
