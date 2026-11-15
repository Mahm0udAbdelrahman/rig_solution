<!-- type 7 Breathing Valve (RS-CAL-P11-F07) -->
@php
	$isNew = !isset($model);
	$BV = \App\Models\Inspection\Calibration\CalibrationBreathingValve::class;
@endphp
<style>
	.cal-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.cal-results td { padding: 0 !important; vertical-align: middle !important; }
	.cal-results .cell-input { text-align: center; height: 2.1rem; }
</style>
<div class="calibration-report-type-partial" id="TYPE_7">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Calibration</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Equipment Description') }}
						{{ Form::text('equipment_description', $isNew ? 'Breathing Valve' : null, ['class' => 'form-control', 'placeholder' => 'Breathing Valve']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('serial_number', 'Serial Number') }}
						{{ Form::text('serial_number', null, ['class' => 'form-control', 'placeholder' => 'Serial Number']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('manufacturer', 'Manufacturer') }}
						{{ Form::text('manufacturer', null, ['class' => 'form-control', 'placeholder' => 'Manufacturer']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('model', 'Model') }}
						{{ Form::text('model', null, ['class' => 'form-control', 'placeholder' => 'Model']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[valve_type]', 'Type') }}
						{{ Form::text('calibration_details[valve_type]', null, ['class' => 'form-control', 'placeholder' => 'Type']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('range', 'Range') }}
						{{ Form::text('range', null, ['class' => 'form-control', 'placeholder' => 'Range']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[size]', 'Size') }}
						{{ Form::text('calibration_details[size]', null, ['class' => 'form-control', 'placeholder' => 'Size']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('read_out_unit', 'Unit') }}
						{{ Form::text('read_out_unit', $isNew ? 'm bar' : null, ['class' => 'form-control', 'placeholder' => 'm bar']) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	@include('layouts.inspection.calibration.partials.form.reference_standard')

	<div class="card">
		<div class="card-body">
			<h3>Calibration Method</h3>
			<div class="row mt-2">
				<div class="col-12">
					{{ Form::textarea('calibration_method', $isNew ? $BV::CALIBRATION_METHOD : null, ['class' => 'form-control', 'rows' => 3]) }}
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Calibration / Test Results</h3>
			<div class="row mt-2">
				<div class="col-12">
					<table class="table table-bordered cal-results text-center mb-1">
						@foreach($BV::RESULT_GROUPS as $group => $rows)
							<tr><th class="text-left pl-1">{{ $group }}</th><th>Value</th><th>Unit</th><th>Remarks</th></tr>
							@foreach($rows as $key => [$label, $defaultUnit])
								<tr>
									<td class="text-left pl-1">{{ $label }}</td>
									<td>{{ Form::text("calibration_details[results][$key][value]", null, ['class' => 'form-control cell-input', 'placeholder' => '...']) }}</td>
									<td>{{ Form::text("calibration_details[results][$key][unit]", $isNew ? $defaultUnit : null, ['class' => 'form-control cell-input', 'placeholder' => $defaultUnit]) }}</td>
									<td>{{ Form::text("calibration_details[results][$key][remarks]", $isNew ? 'N/A' : null, ['class' => 'form-control cell-input', 'placeholder' => 'N/A']) }}</td>
								</tr>
							@endforeach
						@endforeach
					</table>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('uncertainty', 'Uncertainty (typed)') }}
						{{ Form::text('uncertainty', null, ['class' => 'form-control', 'placeholder' => '± 0.05 m bar']) }}
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
