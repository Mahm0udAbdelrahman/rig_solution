{{-- UV Lamp certificate — mirrors the "Certificate" sheet of RS-CAL-P11-F13 UV Lamp Calibration REV 02.xlsx (columns B..L) --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$details = $model->calibration_details ?: [];
	$unit = data_get($details, 'reading_unit') ?: 'µm/cm2';
	$reading = trim((string) data_get($details, 'reading'));
	$condition = trim((string) data_get($details, 'equipment_condition'));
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
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model])

	@include('layouts.inspection.calibration.partials.show.certificate.reference', ['accuracyLabel' => 'Expanded uncertainty', 'accuracyAsTyped' => true])

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Calibration Methods and Standard Used', 'text' => $model->calibration_method ?: $model::CALIBRATION_METHOD, 'class' => 'abadi b l f16'])

	{{-- Rows 32-34: results --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Results</td></tr>
		<tr style="height: {{ $pt(32) }}">
			<td colspan="5" class="hd">Reading Unit ( {{ $unit }})</td>
			<td colspan="6" class="hd">Reading @ {{ data_get($details, 'reading_distance') }}</td>
		</tr>
		<tr style="height: {{ $pt(36) }}">
			<td colspan="5" class="labt c">Reference unit reading</td>
			<td colspan="6" class="val b">{{ $reading === '' ? '' : $reading . ' ' . $unit }}</td>
		</tr>
	</table>

	{{-- Rows 36-39: equipment condition + statement --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Calibration &amp; Verfication Equipment Condition</td></tr>
		@if($condition !== '')
			<tr style="height: {{ $pt(32) }}"><td colspan="11" class="verdana b c f18">{{ $condition }}</td></tr>
		@endif
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Statement', 'text' => $model->statement, 'class' => 'abadi b l f16'])

	@include('layouts.inspection.calibration.partials.show.certificate.signatures')

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
