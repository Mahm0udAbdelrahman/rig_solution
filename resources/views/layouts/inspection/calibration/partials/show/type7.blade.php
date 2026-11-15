{{-- Breathing Valve certificate — mirrors the "Certificate" sheet of RS-CAL-P11-F07 Breathing Valve Certificate.xls (columns B..L) --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$colgroup = $cert::colgroup();
	$details = $model->calibration_details ?: [];
	$groups = $model::RESULT_GROUPS;
	$resultRows = collect($groups)->sum(fn ($rows) => count($rows) + 1) - 1;
@endphp
@include('layouts.inspection.calibration.partials.show.certificate.styles')

<div class="pgx page_in">
	@include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code])

	@include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model, 'labels' => [
		'client' => 'Name of employer for whom the examination was made',
		'date' => 'Calibration Date',
		'receipt' => 'Receipt Date',
		'due' => 'Due Date (as Required)',
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.equipment', ['title' => 'Equipment Under Calibration', 'rows' => [
		['Equipment Description', $model->equipment_description, 'Serial Number', $model->serial_number],
		['Manufacturer', $model->manufacturer, 'Model', $model->model],
		['Type', data_get($details, 'valve_type'), 'Range', $model->range],
		['Size', data_get($details, 'size'), 'Unit', $model->read_out_unit],
	]])

	@include('layouts.inspection.calibration.partials.show.certificate.environment', ['model' => $model])

	@include('layouts.inspection.calibration.partials.show.certificate.reference')

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Calibration Method', 'text' => $model->calibration_method ?: $model::CALIBRATION_METHOD, 'class' => 'abadi c f18'])

	{{-- Rows 33-42: calibration / test results --}}
	<table class="blk">
		{!! $colgroup !!}
		<tr style="height: {{ $pt(27) }}"><td colspan="11" class="sec">Calibration/ Test Results</td></tr>
		@foreach($groups as $group => $rows)
			<tr style="height: {{ $pt(30) }}">
				<td colspan="2" class="hd">{{ $group }}</td>
				<td colspan="3" class="hd">Value</td>
				<td colspan="2" class="hd">Unit</td>
				<td colspan="2" class="hd">Remarks</td>
				@if($loop->first)
					<td colspan="2" class="hd">Uncertainty</td>
				@endif
			</tr>
			@foreach($rows as $key => [$label, $defaultUnit])
				@php $row = data_get($details, "results.$key", []); @endphp
				<tr style="height: {{ $pt(30) }}">
					<td colspan="2" class="labt">{{ $label }}</td>
					<td colspan="3" class="val">{{ $row['value'] ?? '' }}</td>
					<td colspan="2" class="val">{{ $row['unit'] ?? '' }}</td>
					<td colspan="2" class="val">{{ $row['remarks'] ?? '' }}</td>
					@if($loop->parent->first && $loop->first)
						<td colspan="2" rowspan="{{ $resultRows }}" class="val">{{ $model->uncertainty }}</td>
					@endif
				</tr>
			@endforeach
		@endforeach
	</table>

	@include('layouts.inspection.calibration.partials.show.certificate.text_block', ['text' => $model->statement])

	@include('layouts.inspection.calibration.partials.show.certificate.signatures')

	@include('layouts.inspection.calibration.partials.show.certificate.form_footer')
</div>
