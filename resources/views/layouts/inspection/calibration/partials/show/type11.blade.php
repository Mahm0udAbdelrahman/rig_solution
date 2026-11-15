{{-- UT thickness gauge certificate — mirrors the "Certificate" sheet of RS-CAL-P11-F13 UT thickness REV 02.xlsx (columns B..L) --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$details = $model->calibration_details ?: [];
	$unit = $model->read_out_unit ?: 'inch';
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

	{{-- Rows 23-25: reference test block --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30) }}"><td colspan="11" class="sec">Reference Equipment Used</td></tr>
		<tr style="height: {{ $pt(33) }}">
			<td colspan="2" class="hd">Equipment Description</td>
			<td colspan="2" class="hd">Manufacturer</td>
			<td class="hd">Serial Number</td>
			<td colspan="3" class="hd">Certificate Number</td>
			<td class="hd">Tracebility</td>
			<td colspan="2" class="hd">Certificate Due date</td>
		</tr>
		<tr style="height: {{ $pt(46.8) }}">
			<td colspan="2" class="verdana b c f16">{{ $model->device_description }}</td>
			<td colspan="2" class="verdana b c f16">{{ $model->device_manufacturer }}</td>
			<td class="verdana b c f16">{{ $model->device_serial_number }}</td>
			<td colspan="3" class="verdana b c f16">{{ $model->certificate_number }}</td>
			<td class="verdana b c f16">{{ $model->device_traceability }}</td>
			<td colspan="2" class="verdana b c f16">{{ $model->certificateDate('device_calibration_date') }}</td>
		</tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Calibration Methods and Standard Used', 'text' => $model->calibration_method ?: $model::CALIBRATION_METHOD, 'class' => 'abadi b l f16'])

	{{-- Rows 30-38: calibration results --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27.6) }}"><td colspan="11" class="sec">Calibration Results</td></tr>
		<tr style="height: {{ $pt(33.75) }}">
			<td colspan="2" class="rh">Norminal Value ({{ $unit }})</td>
			<td colspan="2" class="rh">Measured Value ({{ $unit }})</td>
			<td colspan="2" class="rh">Error (± {{ $unit }})</td>
			<td colspan="2" class="rh">Exp Uncertainty (± {{ $unit }})</td>
			<td colspan="3" class="rh">Tolerance limit is ±</td>
		</tr>
		@foreach($model->ut_results as $row)
			<tr style="height: {{ $pt(30) }}">
				<td colspan="2" class="val">{{ $row['nominal'] ?? '' }}</td>
				<td colspan="2" class="val">{{ $row['measured'] ?? '' }}</td>
				<td colspan="2" class="val">{{ $row['error'] }}</td>
				<td colspan="2" class="val">{{ $row['uncertainty'] ?? '' }}</td>
				<td colspan="3" class="val">{{ $row['tolerance'] ?? '' }}</td>
			</tr>
		@endforeach
		<tr style="height: {{ $pt(37.5) }}"><td colspan="11" class="abadi b c f18">CORRECTION = Instrument Reading + ( - Error )</td></tr>
	</table>

	{{-- Rows 40-42: equipment condition --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Calibration &amp; Verfication Equipment Condition</td></tr>
		<tr style="height: {{ $pt(28) }}">
			<td colspan="6" class="hd">As-Found Conditions</td>
			<td colspan="5" class="hd">As-Left Conditions</td>
		</tr>
		<tr style="height: {{ $pt(36.6) }}">
			<td class="labt">Primary Test</td>
			<td colspan="2" class="val b">{{ data_get($details, 'as_found_test') }}</td>
			<td colspan="2" class="labt">Adjustments (if Needed)</td>
			<td class="val b">{{ data_get($details, 'as_found_adjust') }}</td>
			<td class="labt">Final Test</td>
			<td class="val b">{{ data_get($details, 'as_left_test') }}</td>
			<td class="labt">Adjustments</td>
			<td colspan="2" class="val b">{{ data_get($details, 'as_left_adjust') }}</td>
		</tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Uncertainity of  Measurement', 'text' => $model->statement, 'class' => 'abadi b l f16'])
	<div class="tnr c f14" style="margin-top: 2px;">--------------------------------------------- End ---------------------------------------------</div>

	@include('layouts.inspection.calibration.partials.show.certificate.signatures')

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
