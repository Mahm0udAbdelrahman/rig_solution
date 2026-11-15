<!-- type 8 Control Valve (RS-CAL-P11-F08, 2 pages) -->
@php
	$isNew = !isset($model);
	$CV = \App\Models\Inspection\Calibration\CalibrationControlValve::class;
	$currentUnit = $isNew ? 'psi' : ($model->read_out_unit ?: 'psi');
	$currentMedium = $isNew ? 'Air' : data_get($model, 'calibration_details.medium');
	$currentResult = $isNew ? 'Passed' : (data_get($model, 'calibration_details.pressure_result') ?: 'Passed');
	$currentFailSafe = $isNew ? $CV::FAIL_SAFE_ACTIONS[0] : data_get($model, 'calibration_details.fail_safe');
	$charts = ['test_chart' => 'Pressure test chart (page 1)', 'test_chart_2' => 'Valve travel chart (page 2)'];
@endphp
<style>
	.cal-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.cal-results td { padding: 0 !important; vertical-align: middle !important; }
	.cal-results .cell-input { text-align: center; height: 2.1rem; }
	select.cal-excel-list, select.cal-excel-list:focus { background-color: #ffc000 !important; color: #000 !important; font-weight: 600; border-color: #d39e00; }
	select.cal-excel-list option { background: #fff; }
</style>
<div class="calibration-report-type-partial" id="TYPE_8">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Test</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Description') }}
						{{ Form::text('equipment_description', $isNew ? 'Control Valve' : null, ['class' => 'form-control', 'placeholder' => 'Control Valve']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('serial_number', 'Serial No') }}
						{{ Form::text('serial_number', null, ['class' => 'form-control', 'placeholder' => 'Serial No']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('code_number', 'Asset Number') }}
						{{ Form::text('code_number', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'Asset Number']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('manufacturer', 'Manufacturer') }}
						{{ Form::text('manufacturer', null, ['class' => 'form-control', 'placeholder' => 'Manufacturer']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('model', 'Model') }}
						{{ Form::text('model', null, ['class' => 'form-control', 'placeholder' => 'Model']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[valve_type]', 'Type') }}
						{{ Form::text('calibration_details[valve_type]', null, ['class' => 'form-control', 'placeholder' => 'Type']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Set Pressure</label>
						<div class="input-group">
							{{ Form::text('calibration_details[set_pressure]', null, ['class' => 'form-control', 'placeholder' => 'Set Pressure']) }}
							<div class="input-group-append" style="min-width: 40%;">
								{{ Form::select('read_out_unit', $CV::selectOptions($CV::UNITS, $currentUnit), $currentUnit, ['class' => 'form-control cal-excel-list']) }}
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[medium]', 'Medium') }}
						{{ Form::select('calibration_details[medium]', $CV::selectOptions($CV::MEDIUMS, $currentMedium), $currentMedium, ['class' => 'form-control cal-excel-list']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[inlet_size]', 'Inlet Size') }}
						{{ Form::text('calibration_details[inlet_size]', null, ['class' => 'form-control', 'placeholder' => 'Inlet Size']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('unit_segment_location', 'Unit Segment Location') }}
						{{ Form::text('unit_segment_location', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'Unit Segment Location']) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	@include('layouts.inspection.calibration.partials.form.reference_standard')

	<div class="card">
		<div class="card-body">
			<h3>Page 1 — Hydrostatic &amp; Pneumatic Test</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::label('calibration_method', 'Hydrostatic & Pneumatic Test Method') }}
						{{ Form::textarea('calibration_method', $isNew ? $CV::TEST_METHOD : null, ['class' => 'form-control', 'rows' => 2]) }}
					</div>
				</div>
				<div class="col-12">
					<table class="table table-bordered cal-results text-center mb-1">
						<thead>
							<tr>
								<th>Test</th><th>Note</th><th>Test Pressure</th><th>Unit</th><th>Holding Time</th><th>Unit</th><th>Medium</th><th>Test Temp. (˚C)</th>
							</tr>
						</thead>
						<tbody>
							@foreach($CV::PRESSURE_TESTS as $i => [$label, $pressure, $unit, $holding, $holdingUnit, $medium])
								@php [$name, $note] = array_pad(explode("\n", $label, 2), 2, ''); @endphp
								<tr>
									<td>{{ Form::text("calibration_details[pressure_tests][$i][name]", $isNew ? $name : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[pressure_tests][$i][note]", $isNew ? $note : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[pressure_tests][$i][pressure]", $isNew ? $pressure : null, ['class' => 'form-control cell-input', 'placeholder' => '...']) }}</td>
									<td>{{ Form::text("calibration_details[pressure_tests][$i][unit]", $isNew ? $unit : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[pressure_tests][$i][holding]", $isNew ? $holding : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[pressure_tests][$i][holding_unit]", $isNew ? $holdingUnit : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[pressure_tests][$i][medium]", $isNew ? $medium : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[pressure_tests][$i][temperature]", null, ['class' => 'form-control cell-input', 'placeholder' => '...']) }}</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[pressure_result]', 'Result') }}
						{{ Form::select('calibration_details[pressure_result]', $CV::selectOptions($CV::RESULTS, $currentResult), $currentResult, ['class' => 'form-control cal-excel-list']) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Page 2 — Functional &amp; Calibration Test</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[functional_method]', 'Functional & Calibration Test Method') }}
						{{ Form::textarea('calibration_details[functional_method]', $isNew ? $CV::FUNCTIONAL_METHOD : null, ['class' => 'form-control', 'rows' => 3]) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[fail_safe]', 'Action On Air Failure (Fail-Safe Action)') }}
						{{ Form::select('calibration_details[fail_safe]', $CV::selectOptions($CV::FAIL_SAFE_ACTIONS, $currentFailSafe), $currentFailSafe, ['class' => 'form-control cal-excel-list']) }}
					</div>
				</div>
				<div class="col-12">
					<table class="table table-bordered cal-results text-center mb-1">
						<thead>
							<tr><th>Input Signal (PSI)</th><th>Position</th><th>Target Travel (%)</th><th>Open / Closed</th><th>Actual Travel (%)</th><th>Hysteresis (%)</th></tr>
						</thead>
						<tbody>
							@foreach($CV::TRAVEL_POINTS as $i => [$signal, $position, $target, $state])
								<tr>
									<td>{{ Form::text("calibration_details[travel][$i][signal]", $isNew ? $signal : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[travel][$i][position]", $isNew ? $position : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[travel][$i][target]", $isNew ? $target : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[travel][$i][state]", $isNew ? $state : null, ['class' => 'form-control cell-input']) }}</td>
									<td>{{ Form::text("calibration_details[travel][$i][actual]", null, ['class' => 'form-control cell-input', 'placeholder' => '...']) }}</td>
									<td>{{ Form::text("calibration_details[travel][$i][hysteresis]", null, ['class' => 'form-control cell-input', 'placeholder' => '0.1']) }}</td>
								</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Charts (optional images)</h3>
			<div class="row mt-2">
				@foreach($charts as $field => $label)
					<div class="col-12 col-sm-6">
						<div class="form-group mb-1">
							{{ Form::label($field, $label) }}
							<input type="file" name="{{ $field }}" accept="image/*" class="form-control">
							@if(!$isNew && $model->{$field})
								<div class="mt-50 d-flex align-items-center">
									<img src="{{ Storage::url($model->{$field}) }}" alt="" style="max-height: 80px; max-width: 220px; border: 1px solid #ddd;" class="mr-1">
									<label class="mb-0"><input type="checkbox" name="remove_{{ $field }}" value="1"> Remove chart</label>
								</div>
							@endif
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</div>
</div>
