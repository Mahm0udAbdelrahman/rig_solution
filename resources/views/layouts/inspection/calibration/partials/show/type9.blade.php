{{-- Slew Bend machine certificate, page 1 — "Comprision Certificate" sheet of RS-CAL-P11-F09 REV 02 (rows 2-52): force calibration
     against the load cell. Page 2 (displacement) is partials/show/type9_page2, with the Approve / Issue buttons. --}}
@php
	$details = $model->calibration_details ?: [];
	$unit = $model->read_out_unit ?: 'KN';
	$accuracy = trim((string) $model->accuracy);
@endphp
@include('layouts.inspection.calibration.partials.show.certificate.styles')

<div class="pgx page_in">
	@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code])

	@include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model, 'labels' => [
		'client' => 'Name of employer for whom the examination was made',
		'address' => 'Address of employer whom the examination was made:',
		'location' => 'Calibration Location',
		'date' => 'Calibration Date',
		'receipt' => 'Receipt Date',
		'due' => 'Due Date (as Required)',
		'contact_info' => 'Contact information',
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.equipment', ['title' => 'Equipment Under Calibration', 'rows' => [
		['Equipment Description', $model->equipment_description],
		['Serial Number:', $model->serial_number, 'Code Number', $model->code_number],
		['Manufacturer', $model->manufacturer, 'Model / Type:', $model->model],
		['Range', trim($model->range . ' ' . $unit), 'Grade', data_get($details, 'grade')],
		['Resolution :', trim($model->resolution . ' ' . ($model->resolution !== null && $model->resolution !== '' ? $unit : '')), 'Accuracy:', $accuracy === '' ? '' : $accuracy . ' Of Applied Load'],
		['Calibration Figure:', data_get($details, 'calibration_figure'), 'Calibration Mode:', data_get($details, 'calibration_mode')],
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model])

	@include('layouts.inspection.calibration.partials.show.certificate.reference', ['accuracyLabel' => 'Resolution'])

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Calibration Method', 'text' => $model->calibration_method ?: $model::LOAD_METHOD, 'class' => 'verdana c f18'])

	@include('layouts.inspection.calibration.partials.show.certificate.error_table', [
		'title' => 'Calibration Results',
		'headers' => ['Applied Load', 'UUT Reading', 'Erorr', e($accuracy ?: '%')],
		'unit' => $unit,
		'rows' => $model->load_results,
		'first' => 'applied',
		'second' => 'reading',
		'uncertainty' => $model->uncertainty,
	])

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['text' => data_get($details, 'load_notes') ?: $model::LOAD_NOTES, 'class' => 'verdana l f14'])

	@include('layouts.inspection.calibration.partials.show.certificate.signatures', ['withActions' => false])

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
