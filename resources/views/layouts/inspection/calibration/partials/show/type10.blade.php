{{-- Coil verification certificate — mirrors the "Certificate" sheet of RS-CAL-P11-F11 Coil Verfication REV 02.xlsx (columns B..L) --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$points = $model->coil_points;
	// the 5 current points sit on columns E:F, G:H, I, J, K:L of the sheet
	$pointSpans = [2, 2, 1, 1, 2];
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

	{{-- Rows 22-25: reference standards --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30) }}"><td colspan="11" class="sec">Reference Standards Used:</td></tr>
		<tr style="height: {{ $pt(32) }}">
			<td colspan="2" class="hd">Description</td>
			<td colspan="2" class="hd">Manufacturer</td>
			<td colspan="2" class="hd">Model / Type</td>
			<td colspan="2" class="hd">Serial Number</td>
			<td colspan="2" class="hd">Certificate Number</td>
			<td class="hd">Due date</td>
		</tr>
		@foreach($model->coil_references as $ref)
			<tr style="height: {{ $pt(36) }}">
				<td colspan="2" class="verdana b c f16">{{ $ref['description'] ?? '' }}</td>
				<td colspan="2" class="verdana b c f16">{{ $ref['manufacturer'] ?? '' }}</td>
				<td colspan="2" class="verdana b c f16">{{ $ref['model'] ?? '' }}</td>
				<td colspan="2" class="verdana b c f16">{{ $ref['serial_number'] ?? '' }}</td>
				<td colspan="2" class="verdana b c f16">{{ $ref['certificate_number'] ?? '' }}</td>
				<td class="verdana b c f14">{{ $cert::date($ref, 'due_date') }}</td>
			</tr>
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Calibration Methods and Standard Used', 'text' => $model->calibration_method ?: $model::CALIBRATION_METHOD, 'class' => 'abadi b l f18'])

	{{-- Rows 30-34: calibration results --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(30) }}"><td colspan="11" class="sec">Calibration Results</td></tr>
		@foreach(['applied' => 'Applied Amp', 'measured' => 'Measured Amp', 'error' => 'Error ( ΔA)'] as $role => $label)
			<tr style="height: {{ $pt(32) }}">
				@if($loop->first)
					<td rowspan="3" class="hd">Current DC</td>
				@endif
				<td colspan="2" class="labt">{{ $label }}</td>
				@foreach($points as $i => $point)
					<td colspan="{{ $pointSpans[$i - 1] }}" class="val">{{ $point[$role] ?? '' }}</td>
				@endforeach
			</tr>
		@endforeach
		<tr style="height: {{ $pt(32) }}">
			<td colspan="3" class="labt">Exp. Uncertainty (mA DC)</td>
			@foreach($points as $i => $point)
				<td colspan="{{ $pointSpans[$i - 1] }}" class="val">{{ $point['uncertainty'] ?? '' }}</td>
			@endforeach
		</tr>
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Statement', 'text' => $model->statement, 'class' => 'abadi b l f16'])

	@include('layouts.inspection.calibration.partials.show.certificate.signatures')

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
