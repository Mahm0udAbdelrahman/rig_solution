<!-- type 1 Hydrostatic Pressure Test (RS-CAL-P11-F06 data entry) -->
@php
	$isNew = !isset($model);
	$PT = \App\Models\Inspection\Calibration\CalibrationPressureTest::class;
	// older reports keep their test in calibration_details.test_parameters: the accessor maps them onto the new fields
	$h = $isNew ? [] : $model->hydro_test;
	$value = fn (string $key, $default = null) => $isNew ? $default : ($h[$key] ?? null);
	$currentUnit = $isNew ? 'psi' : (in_array($h['unit'], $PT::UNITS, true) ? $h['unit'] : ($model->read_out_unit ?: $h['unit']));
	$currentMedium = $value('medium', 'Water');
	$currentSite = $value('test_site', 'lab');
	$currentResult = $value('result', 'Passed');
	$currentHoldingUnit = $value('holding_unit', 'min') ?: 'min';
	$chart = $isNew ? null : $model->test_chart;
@endphp
<style>
	.pt-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.pt-results td { padding: 0 !important; vertical-align: middle !important; }
	.pt-results .cell-input { text-align: center; height: 2.1rem; }
	select.pt-excel-list, select.pt-excel-list:focus { background-color: #ffc000 !important; color: #000 !important; font-weight: 600; border-color: #d39e00; }
	select.pt-excel-list option { background: #fff; }
</style>
<div class="calibration-report-type-partial" id="TYPE_1">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Test</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Description') }}
						{{ Form::text('equipment_description', $isNew ? 'Pipe Line' : null, ['class' => 'form-control', 'placeholder' => 'Pipe Line']) }}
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
						{{ Form::label('code_number', 'ID Number') }}
						{{ Form::text('code_number', null, ['class' => 'form-control', 'placeholder' => 'ID Number']) }}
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
						{{ Form::label('read_out_unit', 'Unit') }}
						{{ Form::select('read_out_unit', $PT::selectOptions($PT::UNITS, $currentUnit), $currentUnit, ['class' => 'form-control pt-excel-list', 'id' => 'pt_unit']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Working Pressure</label>
						<div class="input-group">
							{{ Form::text('calibration_details[working_pressure]', $value('working_pressure'), ['class' => 'form-control', 'placeholder' => 'Working Pressure']) }}
							<div class="input-group-append"><span class="input-group-text js-pt-unit">psi</span></div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Test Pressure</label>
						<div class="input-group">
							{{ Form::text('calibration_details[test_pressure]', $value('test_pressure'), ['class' => 'form-control', 'id' => 'pt_test_pressure', 'placeholder' => 'Test Pressure']) }}
							<div class="input-group-append"><span class="input-group-text js-pt-unit">psi</span></div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[medium]', 'Medium (Fluid)') }}
						{{ Form::select('calibration_details[medium]', $PT::selectOptions($PT::MEDIUMS, $currentMedium), $currentMedium, ['class' => 'form-control pt-excel-list']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[size_fitting]', 'Size & Fitting Type') }}
						{{ Form::text('calibration_details[size_fitting]', $value('size_fitting'), ['class' => 'form-control', 'placeholder' => 'Size & Fitting Type']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[length_capacity]', 'Length Or Capacity') }}
						{{ Form::text('calibration_details[length_capacity]', $value('length_capacity'), ['class' => 'form-control', 'placeholder' => 'Length Or Capacity']) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	@include('layouts.inspection.calibration.partials.form.reference_standard')

	<div class="card">
		<div class="card-body">
			<h3>Test Method</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-8">
					<div class="form-group mb-1">
						{{ Form::label('calibration_method', 'Based on Standard') }}
						{{ Form::textarea('calibration_method', $isNew ? $PT::TEST_METHOD : null, ['class' => 'form-control', 'rows' => 2, 'placeholder' => $PT::TEST_METHOD]) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[test_site]', 'Testing Performed at') }}
						{{ Form::select('calibration_details[test_site]', ['site' => 'Site', 'lab' => 'Lab'], $currentSite, ['class' => 'form-control pt-excel-list']) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Test Results</h3>
			<div class="row mt-2">
				<div class="col-12">
					<table class="table table-bordered pt-results text-center mb-0">
						<thead>
							<tr>
								<th>Information Test</th>
								<th>Test Pressure (<span class="js-pt-unit">psi</span>)</th>
								<th>Test Holding Time</th>
								<th>Test Temp. (˚C)</th>
							</tr>
						</thead>
						<tbody>
							<tr>
								<th class="text-left pl-1">Low Pressure<br><small>10% of the actual pressure (auto)</small></th>
								<td>{{ Form::text('calibration_details[low_pressure]', $value('low_pressure'), ['class' => 'form-control cell-input', 'id' => 'pt_low_pressure', 'placeholder' => '...']) }}</td>
								<td>{{ Form::text('calibration_details[low_holding]', $value('low_holding', '3'), ['class' => 'form-control cell-input', 'placeholder' => '3']) }}</td>
								<td>{{ Form::text('calibration_details[low_temperature]', $value('low_temperature'), ['class' => 'form-control cell-input', 'placeholder' => '...']) }}</td>
							</tr>
							<tr>
								<th class="text-left pl-1">High Pressure<br><small>100% of actual pressure (auto)</small></th>
								<td>{{ Form::text('calibration_details[high_pressure]', $value('high_pressure'), ['class' => 'form-control cell-input', 'id' => 'pt_high_pressure', 'placeholder' => '...']) }}</td>
								<td>{{ Form::text('calibration_details[high_holding]', $value('high_holding', '15'), ['class' => 'form-control cell-input', 'placeholder' => '15']) }}</td>
								<td>{{ Form::text('calibration_details[high_temperature]', $value('high_temperature'), ['class' => 'form-control cell-input', 'placeholder' => '...']) }}</td>
							</tr>
						</tbody>
					</table>
				</div>
				<div class="col-12 col-sm-4 mt-1">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[holding_unit]', 'Holding Time Unit') }}
						{{ Form::select('calibration_details[holding_unit]', ['min' => 'min', 'sec' => 'sec'], $currentHoldingUnit, ['class' => 'form-control']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4 mt-1">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[result]', 'Result') }}
						{{ Form::select('calibration_details[result]', $PT::selectOptions($PT::RESULTS, $currentResult), $currentResult, ['class' => 'form-control pt-excel-list', 'id' => 'pt_result']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4 mt-1">
					<div class="form-group mb-1">
						{{ Form::label('test_chart', 'Pressure chart (image, optional)') }}
						<input type="file" name="test_chart" accept="image/*" class="form-control">
						@if($chart)
							<div class="mt-50 d-flex align-items-center">
								<img src="{{ Storage::url($chart) }}" alt="" style="max-height: 80px; max-width: 220px; border: 1px solid #ddd;" class="mr-1">
								<label class="mb-0"><input type="checkbox" name="remove_test_chart" value="1"> Remove chart</label>
							</div>
						@endif
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@push('bottom-child-scripts')
<script>
	(function () {
		function num(v) {
			v = $.trim(String(v || '')).replace(',', '.');
			return v !== '' && !isNaN(v) ? parseFloat(v) : null;
		}

		function refreshUnit() {
			$('.js-pt-unit').text($('#pt_unit').val() || 'psi');
		}

		// low pressure = 10 % and high pressure = 100 % of the test pressure, until typed by hand
		function refreshStages(force) {
			var test = num($('#pt_test_pressure').val());
			if (test === null) return;
			[['#pt_low_pressure', 0.1], ['#pt_high_pressure', 1]].forEach(function (pair) {
				var $input = $(pair[0]);
				if (force || !$.trim($input.val()) || $input.data('auto')) {
					$input.val(+(test * pair[1]).toFixed(4)).data('auto', true);
				}
			});
		}

		function refreshHint() {
			$('#specification_hint').text('Suggested from the test result: ' + ($('#pt_result').val() === 'Failed' ? 'OUT of specification' : 'in specification'));
		}

		$(document).on('input change', '#pt_unit', refreshUnit);
		$(document).on('input', '#pt_test_pressure', function () { refreshStages(false); });
		$(document).on('input', '#pt_low_pressure, #pt_high_pressure', function () { $(this).data('auto', false); });
		$(document).on('change', '#pt_result', refreshHint);
		refreshUnit();
		refreshStages(false);
		refreshHint();
	})();
</script>
@endpush
