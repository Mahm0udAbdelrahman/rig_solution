{{-- Yoke calibration certificate — mirrors the "Certificate" sheet of RS-CAL-P11-F08 Yoke Calibration REV 02.xlsx (columns B..L).
     Header, client, environment, signatures and footer are the shared calibration certificate partials. --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$ref = $model->yoke_reference;
	$details = $model->calibration_details ?: [];
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$statementLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $model->statement)), fn ($line) => $line !== '' && $line !== '.'));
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

	{{-- Rows 14-17: equipment under calibration --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30.75) }}"><td colspan="11" class="sec">Equipment Under Calibration</td></tr>
		<tr style="height: {{ $pt(39) }}">
			<td colspan="2" class="labt">Equipment Description</td>
			<td colspan="9" class="val">{{ $model->equipment_description }}</td>
		</tr>
		<tr style="height: {{ $pt(39) }}">
			<td colspan="2" class="labt">Serial Number:</td>
			<td colspan="3" class="val">{{ $model->serial_number }}</td>
			<td colspan="2" class="labt">Code Number</td>
			<td colspan="4" class="val">{{ $model->code_number }}</td>
		</tr>
		<tr style="height: {{ $pt(39) }}">
			<td colspan="2" class="labt">Manufacturer</td>
			<td colspan="3" class="val">{{ $model->manufacturer }}</td>
			<td colspan="2" class="labt">Model / Type:</td>
			<td colspan="4" class="val">{{ $model->model }}</td>
		</tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model])

	{{-- Rows 23-26: reference test block --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(32.25) }}"><td colspan="11" class="sec">Reference Equipment Used</td></tr>
		<tr style="height: {{ $pt(36) }}">
			<td colspan="2" class="hd">Description</td>
			<td colspan="9" class="verdana b c f18">{{ $ref['description'] }}</td>
		</tr>
		<tr style="height: {{ $pt(36) }}">
			<td colspan="2" class="hd">Manufacturer</td>
			<td colspan="2" class="hd">Serial Number</td>
			<td colspan="2" class="hd">Certificate Number</td>
			<td class="hd">Tracebility</td>
			<td class="hd">Due Date</td>
			<td colspan="3" class="hd">Expanded uncertainty</td>
		</tr>
		<tr style="height: {{ $pt(45) }}">
			<td colspan="2" class="verdana b c f18">{{ $ref['manufacturer'] }}</td>
			<td colspan="2" class="verdana b c f18">{{ $ref['serial_number'] }}</td>
			<td colspan="2" class="verdana b c f16">{{ $ref['certificate_number'] }}</td>
			<td class="verdana b c f18">{{ $ref['traceability'] }}</td>
			<td class="verdana b c f16">{{ $cert::date($ref, 'due_date') ?: '--' }}</td>
			<td colspan="3" class="verdana b c f18">{{ $ref['expanded_uncertainty'] }}</td>
		</tr>
	</table>

	{{-- Rows 28-29: calibration methods --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Calibration Methods and Standard Used</td></tr>
		<tr style="height: {{ $pt(55) }}"><td colspan="11" class="abadi b l f18">{!! nl2br(e(trim((string) ($model->calibration_method ?: $model::CALIBRATION_METHOD)))) !!}</td></tr>
	</table>

	{{-- Rows 31-32: results --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Results</td></tr>
		<tr style="height: {{ $pt(45) }}"><td colspan="11" class="verdana b c f18">{{ data_get($details, 'calibration_result') }}</td></tr>
	</table>

	{{-- Rows 34-37: equipment condition + statement --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Calibration &amp; Verfication Equipment Condition</td></tr>
		@if($condition !== '')
			<tr style="height: {{ $pt(36) }}"><td colspan="11" class="verdana b c f18">{{ $condition }}</td></tr>
		@endif
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Statement</td></tr>
		@foreach($statementLines as $line)
			<tr class="nb"><td colspan="11" class="abadi b l f16" style="padding: 3px 6px;">{{ $line }}</td></tr>
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.signatures')

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
