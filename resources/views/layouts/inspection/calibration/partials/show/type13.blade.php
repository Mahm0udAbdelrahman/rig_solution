{{-- Ultrasonic Flaw Detector certificate — mirrors the "Certificate" sheet of RS-CAL-P11-F14 Ultrasonic Flaw Detector REV 02.xlsx (columns B..L) --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$details = $model->calibration_details ?: [];
	$echoes = $model::ECHOES;
	$condition = trim((string) data_get($details, 'equipment_condition'));
	$statementText = trim((string) $model->statement) . "\n" . implode("\n", $model->flaw_statement_lines);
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

	{{-- Rows 23-26: reference blocks --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30) }}"><td colspan="11" class="sec">Reference Equipment Used</td></tr>
		<tr style="height: {{ $pt(33) }}">
			<td colspan="2" class="hd">Refrence Device Description</td>
			<td colspan="2" class="hd">Serial Number</td>
			<td colspan="2" class="hd">Certificate Number</td>
			<td class="hd">Due Date</td>
			<td colspan="2" class="hd">Tracebility</td>
			<td colspan="2" class="hd">Expanded uncertainty</td>
		</tr>
		@foreach($model->flaw_references as $ref)
			<tr style="height: {{ $pt(36) }}">
				<td colspan="2" class="verdana b c f16">{{ $ref['description'] ?? '' }}</td>
				<td colspan="2" class="verdana b c f16">{{ $ref['serial_number'] ?? '' }}</td>
				<td colspan="2" class="verdana b c f14">{{ $ref['certificate_number'] ?? '' }}</td>
				<td class="verdana b c f14">{{ $cert::date($ref, 'due_date') }}</td>
				<td colspan="2" class="verdana b c f16">{{ $ref['traceability'] ?? '' }}</td>
				<td colspan="2" class="verdana b c f16">{{ $ref['expanded_uncertainty'] ?? '' }}</td>
			</tr>
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Calibration Methods and Standard Used', 'text' => $model->calibration_method ?: $model::CALIBRATION_METHOD, 'class' => 'abadi b l f16'])

	{{-- Rows 31-37: deviation from linearity of echoes 1-5 and 6-10 --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Results</td></tr>
		<tr style="height: {{ $pt(30) }}">
			<td colspan="2" class="hd">Echo's No</td>
			<td colspan="3" class="hd">Deviation from linearity</td>
			<td class="nb"></td>
			<td colspan="2" class="hd">Echo's No</td>
			<td colspan="3" class="hd">Deviation from linearity</td>
		</tr>
		@foreach(range(1, 5) as $i)
			<tr style="height: {{ $pt(28) }}">
				<td colspan="2" class="labt c">{{ $echoes[$i] }}</td>
				<td colspan="3" class="val">{{ data_get($details, "deviations.$i") }}</td>
				<td class="nb"></td>
				<td colspan="2" class="labt c">{{ $echoes[$i + 5] }}</td>
				<td colspan="3" class="val">{{ data_get($details, 'deviations.' . ($i + 5)) }}</td>
			</tr>
		@endforeach
	</table>

	{{-- Rows 39-42: equipment condition + statement --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Calibration &amp; Verfication Equipment Condition</td></tr>
		@if($condition !== '')
			<tr style="height: {{ $pt(32) }}"><td colspan="11" class="verdana b c f18">{{ $condition }}</td></tr>
		@endif
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Statement', 'text' => $statementText, 'class' => 'abadi b l f16'])

	@include('layouts.inspection.calibration.partials.show.certificate.signatures')

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
