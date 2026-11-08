<!-- type 6 Pressure Relief Valve (RS-CAL-P11-F05 data entry) -->
@php
	$isNew = !isset($model);
	$RV = \App\Models\Inspection\Calibration\CalibrationReliefValve::class;
	$calc = \App\Support\ReliefValveCalibration::class;
	$currentUnit = $isNew ? 'psi' : ($model->read_out_unit ?: 'psi');
	$currentMedium = $isNew ? 'Air' : data_get($model, 'calibration_details.medium');
	$currentRefUnit = $isNew ? 'Bar' : (data_get($model, 'calibration_details.reference.unit') ?: 'Bar');
	$chart = $isNew ? null : $model->test_chart;
	$rows = ['cracking' => 'Cracking Pressure (C)', 'set' => 'Set Pressure (S)', 'reset' => 'Reset Pressure (R)'];
@endphp
<style>
	.rv-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.rv-results td { padding: 0 !important; vertical-align: middle !important; }
	.rv-results .cell-input { text-align: center; height: 2.1rem; }
	.rv-results .calc { background: #f4f5fa; font-weight: 600; }
	select.rv-excel-list, select.rv-excel-list:focus { background-color: #ffc000 !important; color: #000 !important; font-weight: 600; border-color: #d39e00; }
	select.rv-excel-list option { background: #fff; }
</style>
<div class="calibration-report-type-partial" id="TYPE_6">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Test</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Description') }}
						{{ Form::text('equipment_description', $isNew ? 'Pressure Relief Valve (PRV)' : null, ['class' => 'form-control', 'placeholder' => 'Pressure Relief Valve (PRV)']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('serial_number', 'Serial No') }}
						{{ Form::text('serial_number', null, ['class' => 'form-control', 'id' => 'rv_serial', 'placeholder' => 'Serial No']) }}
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
						{{ Form::text('model', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'Model']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[valve_type]', 'Type') }}
						{{ Form::text('calibration_details[valve_type]', $isNew ? 'Direct Spring Loaded' : null, ['class' => 'form-control', 'placeholder' => 'Direct Spring Loaded']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Set Pressure</label>
						<div class="input-group">
							{{ Form::text('calibration_details[set_pressure]', null, ['class' => 'form-control', 'id' => 'rv_set', 'placeholder' => '160']) }}
							<div class="input-group-append" style="min-width: 40%;">
								{{ Form::select('read_out_unit', $RV::selectOptions($RV::UNITS, $currentUnit), $currentUnit, ['class' => 'form-control rv-excel-list', 'id' => 'rv_unit']) }}
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[medium]', 'Medium') }}
						{{ Form::select('calibration_details[medium]', $RV::selectOptions($RV::MEDIUMS, $currentMedium), $currentMedium, ['class' => 'form-control rv-excel-list']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('unit_segment_location', 'Unit Segment Location') }}
						{{ Form::text('unit_segment_location', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'Carrier (Air Tank)']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[inlet_size]', 'Inlet Size') }}
						{{ Form::text('calibration_details[inlet_size]', null, ['class' => 'form-control', 'placeholder' => '1/2" Npt']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[outlet_size]', 'Outlet Size') }}
						{{ Form::text('calibration_details[outlet_size]', null, ['class' => 'form-control', 'placeholder' => '1/2" Npt']) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	@include('layouts.inspection.calibration.partials.form.reference_standard')

	<div class="card">
		<div class="card-body">
			<h3>Reference Standard Uncertainty <small class="text-muted">(Uncertainty sheet)</small></h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Expanded Uncertainty U from the certificate (±)</label>
						<div class="input-group">
							{{ Form::text('calibration_details[reference][uncertainty]', null, ['class' => 'form-control js-rv-input', 'id' => 'rv_ref_u', 'placeholder' => '0.082']) }}
							<div class="input-group-append" style="min-width: 40%;">
								{{ Form::select('calibration_details[reference][unit]', $RV::selectOptions($RV::UNITS, $currentRefUnit), $currentRefUnit, ['class' => 'form-control rv-excel-list js-rv-input', 'id' => 'rv_ref_unit']) }}
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-8">
					<small class="text-muted d-block pt-2">Drift of the standard = (max error of the old certificate − max error of the new certificate) ÷ days between them × 365.25, in the unit of the certificate.</small>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[reference][old_error]', 'Old certificate: max error') }}
						{{ Form::text('calibration_details[reference][old_error]', null, ['class' => 'form-control js-rv-input', 'id' => 'rv_old_error', 'placeholder' => '-0.134']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[reference][old_date]', 'Old certificate: date') }}
						{{ Form::text('calibration_details[reference][old_date]', null, ['class' => 'form-control datepicker-default js-rv-input', 'id' => 'rv_old_date', 'placeholder' => '27-11-2024']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[reference][new_error]', 'New certificate: max error') }}
						{{ Form::text('calibration_details[reference][new_error]', null, ['class' => 'form-control js-rv-input', 'id' => 'rv_new_error', 'placeholder' => '-0.0965']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[reference][new_date]', 'New certificate: date') }}
						{{ Form::text('calibration_details[reference][new_date]', null, ['class' => 'form-control datepicker-default js-rv-input', 'id' => 'rv_new_date', 'placeholder' => '14-10-2025']) }}
					</div>
				</div>
				<div class="col-12"><small class="text-muted">Drift: <b id="rv_drift">-</b> per year &nbsp;|&nbsp; uB1 (U in the UUC unit): <b id="rv_ub1">-</b> &nbsp;|&nbsp; uB3 = drift / √3: <b id="rv_ub3">-</b></small></div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Test Method</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::textarea('calibration_method', $isNew ? $RV::TEST_METHOD : null, ['class' => 'form-control', 'rows' => 4]) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Calibration Test Results <small class="text-muted">(As received condition)</small></h3>
			<div class="row mt-2">
				<div class="col-12">
					<table class="table table-bordered rv-results text-center mb-0">
						<thead>
							<tr>
								<th rowspan="2">Applied Pressure</th>
								<th colspan="3">Values of Reference Standard (<span class="js-rv-unit">psi</span>)</th>
								<th rowspan="2">Mean Value<br>UUC</th>
								<th rowspan="2">Deviation<br>(C − S) / (R − S)</th>
								<th rowspan="2">Expanded<br>Uncertainty (±)</th>
								<th rowspan="2">Status</th>
							</tr>
							<tr><th>1</th><th>2</th><th>3</th></tr>
						</thead>
						<tbody>
							@foreach($rows as $row => $label)
								<tr class="js-rv-row" data-row="{{ $row }}">
									<th class="text-left pl-1">{{ $label }}</th>
									@foreach(range(0, $calc::READINGS - 1) as $i)
										<td>
											@if($row === 'set')
												<input type="text" class="form-control cell-input calc js-rv-set" readonly tabindex="-1">
											@else
												{{ Form::text("calibration_details[readings][$row][$i]", null, ['class' => 'form-control cell-input js-rv-input', 'data-role' => 'reading', 'placeholder' => '...']) }}
											@endif
										</td>
									@endforeach
									<td><input type="text" class="form-control cell-input calc" data-role="mean" readonly tabindex="-1"></td>
									<td><input type="text" class="form-control cell-input calc" data-role="deviation" readonly tabindex="-1"></td>
									<td><input type="text" class="form-control cell-input calc" data-role="u" readonly tabindex="-1"></td>
									<td><input type="text" class="form-control cell-input calc" data-role="status" readonly tabindex="-1"></td>
								</tr>
							@endforeach
						</tbody>
					</table>
					<small class="text-muted">Calculated like the workbook: mean of the 3 readings, U = 2 × √(uA² + uB1² + uB3²) with uA = S.D. / √3. Cracking passes within ±3 % of the set pressure, reset from 75 % of the set pressure up to it.</small>
				</div>
				<div class="col-12 col-sm-6 mt-2">
					<div class="form-group mb-1">
						{{ Form::label('test_chart', 'Pressure chart (image, optional)') }}
						<input type="file" name="test_chart" accept="image/*" class="form-control">
						@if($chart)
							<div class="mt-50 d-flex align-items-center">
								<img src="{{ Storage::url($chart) }}" alt="" style="max-height: 80px; max-width: 220px; border: 1px solid #ddd;" class="mr-1">
								<label class="mb-0"><input type="checkbox" name="remove_test_chart" value="1"> Remove chart</label>
							</div>
						@endif
						<small class="text-muted">Printed under the results table of the certificate.</small>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@push('bottom-child-scripts')
<script>
	(function () {
		var FACTORS = @json($calc::BAR_FACTORS);

		function num(v) {
			v = $.trim(String(v || '')).replace(',', '.');
			return v !== '' && !isNaN(v) ? parseFloat(v) : null;
		}

		function parseDmy(value) {
			var m = /^(\d{1,2})-(\d{1,2})-(\d{4})$/.exec($.trim(value || ''));
			return m ? Date.UTC(+m[3], +m[2] - 1, +m[1]) : null;
		}

		function fixed(v, d) {
			if (v === null || isNaN(v)) return '';
			var s = v.toFixed(d);
			return parseFloat(s) === 0 ? s.replace('-', '') : s;
		}

		function round5(v) { return Math.round(v * 1e5) / 1e5; }

		function refresh() {
			var unit = $('#rv_unit').val() || 'psi';
			$('.js-rv-unit').text(unit);
			var set = num($('#rv_set').val());
			var refU = num($('#rv_ref_u').val());
			var from = FACTORS[$('#rv_ref_unit').val() || 'Bar'], to = FACTORS[unit];
			var uB1 = refU === null ? null : refU * ((from && to) ? to / from : 1);

			var drift = null;
			var oldE = num($('#rv_old_error').val()), newE = num($('#rv_new_error').val());
			var oldD = parseDmy($('#rv_old_date').val()), newD = parseDmy($('#rv_new_date').val());
			if (oldE !== null && newE !== null && oldD !== null && newD !== null && oldD !== newD) {
				drift = ((oldE - newE) / ((oldD - newD) / 86400000)) * 365.25;
			}
			var uB3 = drift === null ? 0 : drift / Math.sqrt(3);
			$('#rv_drift').text(drift === null ? '-' : fixed(drift, 8));
			$('#rv_ub1').text(uB1 === null ? '-' : fixed(uB1, 7));
			$('#rv_ub3').text(fixed(uB3, 7));

			var statuses = [];
			$('.js-rv-row').each(function () {
				var $row = $(this), row = $row.data('row');
				if (row === 'set') {
					$row.find('.js-rv-set').val(set === null ? '' : $('#rv_set').val());
					$row.find('[data-role="mean"]').val(set === null ? '' : fixed(set, 1));
					return;
				}
				var values = $row.find('[data-role="reading"]').map(function () { return num(this.value); }).get().filter(function (v) { return v !== null; });
				var mean = values.length ? values.reduce(function (a, b) { return a + b; }, 0) / values.length : null;
				var U = null;
				if (values.length > 1 && uB1 !== null) {
					var variance = values.reduce(function (a, v) { return a + Math.pow(v - mean, 2); }, 0) / (values.length - 1);
					var uA = Math.sqrt(variance) / Math.sqrt(3);
					U = round5(round5(Math.sqrt(uA * uA + uB1 * uB1 + uB3 * uB3)) * 2);
				}
				var status = '';
				if (mean !== null && set !== null) {
					status = row === 'cracking'
						? ((mean > set * 1.03 || mean < set * 0.97) ? 'Failed' : 'Passed')
						: ((mean < 0.75 * set || mean > set) ? 'Failed' : 'Passed');
					statuses.push(status);
				}
				$row.find('[data-role="mean"]').val(fixed(mean, 1));
				$row.find('[data-role="deviation"]').val(mean !== null && set !== null ? fixed(mean - set, 3) : '');
				$row.find('[data-role="u"]').val(fixed(U, 3));
				$row.find('[data-role="status"]').val(status).css('color', status === 'Failed' ? '#ff4961' : '');
			});
			if (statuses.length) {
				var passed = statuses.every(function (s) { return s === 'Passed'; });
				$('#specification_hint').text('Suggested from results: ' + (passed ? 'in specification' : 'OUT of specification') + ' (cracking / reset: ' + statuses.join(' / ') + ')');
			}
		}

		$(document).on('input change', '.js-rv-input, #rv_set, #rv_unit', refresh);
		refresh();
	})();
</script>
@endpush
