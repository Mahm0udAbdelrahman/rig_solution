<!-- type 11 UT thickness gauge (RS-CAL-P11-F13 REV 02) -->
@php
	$isNew = !isset($model);
	$UT = \App\Models\Inspection\Calibration\CalibrationUtThickness::class;
	$currentUnit = $isNew ? 'inch' : ($model->read_out_unit ?: 'inch');
	$nominalDefaults = [1 => '0', 2 => '0.1', 3 => '0.2', 4 => '0.3', 5 => '0.4', 6 => '0.5'];
	$conditions = [
		'as_found_test' => ['As-Found: Primary Test', 'Pass'],
		'as_found_adjust' => ['As-Found: Adjustments (if Needed)', 'N/A'],
		'as_left_test' => ['As-Left: Final Test', 'Pass'],
		'as_left_adjust' => ['As-Left: Adjustments', 'N/A'],
	];
@endphp
<style>
	.cal-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.cal-results td { padding: 0 !important; vertical-align: middle !important; }
	.cal-results .cell-input { text-align: center; height: 2.1rem; }
	.cal-results .calc { background: #f4f5fa; }
	select.cal-excel-list, select.cal-excel-list:focus { background-color: #ffc000 !important; color: #000 !important; font-weight: 600; border-color: #d39e00; }
	select.cal-excel-list option { background: #fff; }
</style>
<div class="calibration-report-type-partial" id="TYPE_11">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Calibration</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Equipment Description') }}
						{{ Form::text('equipment_description', $isNew ? 'UT Thickness Gauge' : null, ['class' => 'form-control', 'placeholder' => 'UT Thickness Gauge']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('serial_number', 'Serial Number') }}
						{{ Form::text('serial_number', null, ['class' => 'form-control', 'placeholder' => 'Serial Number']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('code_number', 'Code Number') }}
						{{ Form::text('code_number', null, ['class' => 'form-control', 'placeholder' => 'Code Number']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('manufacturer', 'Manufacturer') }}
						{{ Form::text('manufacturer', null, ['class' => 'form-control', 'placeholder' => 'Manufacturer']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('model', 'Model / Type') }}
						{{ Form::text('model', null, ['class' => 'form-control', 'placeholder' => 'Model / Type']) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	@include('layouts.inspection.calibration.partials.form.reference_standard')

	<div class="card">
		<div class="card-body">
			<h3>Calibration Methods and Standard Used</h3>
			<div class="row mt-2">
				<div class="col-12">
					{{ Form::textarea('calibration_method', $isNew ? $UT::CALIBRATION_METHOD : null, ['class' => 'form-control', 'rows' => 3]) }}
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Calibration Results</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('read_out_unit', 'Unit') }}
						{{ Form::select('read_out_unit', $UT::selectOptions($UT::UNITS, $currentUnit), $currentUnit, ['class' => 'form-control cal-excel-list', 'id' => 'ut_unit']) }}
					</div>
				</div>
				<div class="col-12">
					<table class="table table-bordered cal-results text-center mb-0">
						<thead>
							<tr>
								<th>Nominal Value (<span class="js-ut-unit">inch</span>)</th>
								<th>Measured Value (<span class="js-ut-unit">inch</span>)</th>
								<th>Error (± <span class="js-ut-unit">inch</span>) <small>(auto)</small></th>
								<th>Exp Uncertainty (± <span class="js-ut-unit">inch</span>) <small>typed</small></th>
								<th>Tolerance limit is ± <small>(5 % of nominal until typed)</small></th>
							</tr>
						</thead>
						<tbody>
							@foreach(range(1, $UT::ROWS) as $i)
								<tr class="js-ut-row">
									<td>{{ Form::text("calibration_details[readings][$i][nominal]", $isNew ? ($nominalDefaults[$i] ?? null) : null, ['class' => 'form-control cell-input', 'data-role' => 'nominal', 'placeholder' => '...']) }}</td>
									<td>{{ Form::text("calibration_details[readings][$i][measured]", null, ['class' => 'form-control cell-input', 'data-role' => 'measured', 'placeholder' => '...']) }}</td>
									<td><input type="text" class="form-control cell-input calc" data-role="error" readonly tabindex="-1"></td>
									<td>{{ Form::text("calibration_details[readings][$i][uncertainty]", null, ['class' => 'form-control cell-input', 'placeholder' => '...']) }}</td>
									<td>{{ Form::text("calibration_details[readings][$i][tolerance]", null, ['class' => 'form-control cell-input', 'data-role' => 'tolerance', 'placeholder' => '...']) }}</td>
								</tr>
							@endforeach
						</tbody>
					</table>
					<small class="text-muted">Error = measured − nominal (3 decimals). Rows without a nominal value are left out of the certificate.</small>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Calibration &amp; Verification Equipment Condition</h3>
			<div class="row mt-2">
				@foreach($conditions as $key => [$label, $default])
					<div class="col-12 col-sm-3">
						<div class="form-group mb-1">
							{{ Form::label("calibration_details[$key]", $label) }}
							{{ Form::text("calibration_details[$key]", $isNew ? $default : null, ['class' => 'form-control', 'placeholder' => $default]) }}
						</div>
					</div>
				@endforeach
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
		function refresh() {
			$('.js-ut-unit').text($('#ut_unit').val() || 'inch');
			$('.js-ut-row').each(function () {
				var n = num($(this).find('[data-role="nominal"]').val()), m = num($(this).find('[data-role="measured"]').val());
				var error = (n === null || m === null) ? '' : (m - n).toFixed(3);
				if (error !== '' && parseFloat(error) === 0) error = error.replace('-', '');
				$(this).find('[data-role="error"]').val(error);
				// tolerance limit = 5 % of the nominal value (as on the sheet) until typed by hand
				var $tol = $(this).find('[data-role="tolerance"]');
				if (n !== null && (!$.trim($tol.val()) || $tol.data('auto'))) {
					$tol.val(+(n * 0.05).toFixed(4)).data('auto', true);
				}
			});
		}
		$(document).on('input change', '#ut_unit, .js-ut-row [data-role="nominal"], .js-ut-row [data-role="measured"]', refresh);
		$(document).on('input', '.js-ut-row [data-role="tolerance"]', function () { $(this).data('auto', false); });
		refresh();
	})();
</script>
@endpush
