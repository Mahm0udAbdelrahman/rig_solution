<!-- type 2 Gauge (also the Pressure - Vacuum Gauge form: 'pgVacuum' => true, and the Weight Indicator Gauge form: 'pgWeight' => true) -->
@php
	$isNew = !isset($model);
	$pgVacuum = $pgVacuum ?? false;
	$pgWeight = $pgWeight ?? false;
	$weightUnit = $isNew ? 'lbf' : (data_get($model, 'calibration_details.weight_unit') ?: 'lbf');
	$PG = \App\Models\Inspection\Calibration\CalibrationPressureGauge::class;
	$currentUnit = $isNew ? 'psi' : $model->read_out_unit;
	$currentDigital = $isNew ? 'Analog' : $model->digital_analog;
	$currentMethod = $isNew ? $PG::CALIBRATION_METHODS['Pressure'] : $model->calibration_method;
	$methodOptions = [];
	foreach ($PG::CALIBRATION_METHODS as $label => $text) {
		$methodOptions[$text] = $label . ' — ' . (str_contains($text, 'DKD-R6-2') ? 'DKD-R6-2:2014' : 'DKD-R6-1:2014') . ', RS-WP-401';
	}
	if ($currentMethod && !isset($methodOptions[$currentMethod])) {
		$methodOptions = [$currentMethod => \Illuminate\Support\Str::limit(str_replace("\n", ' ', $currentMethod), 90)] + $methodOptions;
	}
	$resultRows = 11;

	// result tables: calibration_details key, its permissible error / uncertainty / method fields and what the
	// permissible error is auto-calculated from (accuracy class × span, × range "To" or × range "From")
	$resultTables = [[
		'key' => 'results',
		'title' => $pgVacuum ? 'Pressure Calibration Results' : 'Calibration Results',
		'label' => 'pressure',
		'error' => 'max_permissible_error',
		'uncertainty' => 'uncertainty',
		'base' => $pgVacuum ? 'to' : 'span',
	]];
	if ($pgVacuum) {
		// RS-CAL-P11-F03 data entry: pressure error = accuracy × full range To, vacuum error = accuracy × vacuum range (-14 psi)
		$resultTables[] = [
			'key' => 'vacuum_results',
			'title' => 'Vacuum Calibration Results',
			'label' => 'vacuum',
			'error' => 'vacuum_max_permissible_error',
			'uncertainty' => 'vacuum_uncertainty',
			'base' => 'from',
			'method' => 'vacuum_calibration_method',
		];
	}
	$currentVacuumMethod = $isNew ? $PG::CALIBRATION_METHODS['Vacuum'] : ($model->vacuum_calibration_method ?: $PG::CALIBRATION_METHODS['Vacuum']);
	$vacuumMethodOptions = $methodOptions;
	if ($currentVacuumMethod && !isset($vacuumMethodOptions[$currentVacuumMethod])) {
		$vacuumMethodOptions = [$currentVacuumMethod => \Illuminate\Support\Str::limit(str_replace("\n", ' ', $currentVacuumMethod), 90)] + $vacuumMethodOptions;
	}
	$errorBaseHints = ['span' => 'auto = accuracy class × range', 'to' => 'auto = accuracy class × full range (To)', 'from' => 'auto = accuracy class × vacuum range (From)'];
@endphp
<style>
	.pg-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.pg-results td { padding: 0 !important; vertical-align: middle !important; }
	.pg-results .cell-input { text-align: center; height: 2.1rem; }
	.pg-results .cell-input.calc { background: #f4f5fa; }
	.pg-results .unit-row th { background-color: #ffff00; }
	.pg-summary span { font-weight: 700; }
	/* the 3 drop-downs are highlighted like the input cells of the Excel data entry sheet */
	select.pg-excel-list, select.pg-excel-list:focus { background-color: #ffc000 !important; color: #000 !important; font-weight: 600; border-color: #d39e00; }
	select.pg-excel-list option { background: #fff; }
</style>
<div class="calibration-report-type-partial" id="TYPE_2">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Calibration</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Description') }}
						{{ Form::text('equipment_description', $isNew ? ($pgWeight ? 'Weight Indicator Gauge' : 'Pressure Gauge') : null, ['class' => 'form-control', 'placeholder' => $pgWeight ? 'Weight Indicator Gauge' : 'Pressure Gauge']) }}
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
						{{ Form::text('model', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'Model']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('digital_analog', 'Digital Or Analog') }}
						{{ Form::select('digital_analog', $PG::selectOptions($PG::DIGITAL_ANALOG, $currentDigital), $currentDigital, ['class' => 'form-control pg-excel-list']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('read_out_unit', 'Unit') }}
						{{ Form::select('read_out_unit', $PG::selectOptions($PG::UNITS, $currentUnit), $currentUnit, ['class' => 'form-control pg-excel-list', 'id' => 'pg_unit']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Device Range</label>
						<div class="input-group">
							{{ Form::text('range_from', $isNew && !$pgVacuum ? '0' : null, ['class' => 'form-control', 'id' => 'pg_range_from', 'placeholder' => $pgVacuum ? '-14' : 'From']) }}
							<div class="input-group-append input-group-prepend"><span class="input-group-text">TO</span></div>
							{{ Form::text('range_to', null, ['class' => 'form-control', 'id' => 'pg_range_to', 'placeholder' => $pgVacuum ? '30' : 'To']) }}
						</div>
						@if(!$isNew && $model->range && !$model->range_to)
							<small class="text-muted">Old value: {{ $model->range }}</small>
						@endif
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('resolution', 'Resolution') }}
						{{ Form::text('resolution', null, ['class' => 'form-control', 'placeholder' => '10.0']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('type', 'Accuracy Class (%)') }}
						{{ Form::text('type', null, ['class' => 'form-control', 'id' => 'pg_accuracy_class', 'placeholder' => '1.0%']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('unit_segment_location', 'Unit Segment Location') }}
						{{ Form::text('unit_segment_location', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'N/A']) }}
					</div>
				</div>
			</div>
		</div>
	</div>
	@include('layouts.inspection.calibration.partials.form.reference_standard')
	<div class="card">
		<div class="card-body">
			<h3>Calibration Method{{ $pgVacuum ? ' (Pressure)' : '' }}</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{-- the list fills the text with a standard method; the text can then be edited or added to --}}
						{{ Form::select(null, ['' => 'Insert a standard method…'] + $methodOptions, null, ['class' => 'form-control pg-excel-list js-pg-method', 'id' => 'pg_calibration_method']) }}
						{{ Form::textarea('calibration_method', $currentMethod, ['class' => 'form-control mt-50 js-pg-method-text', 'rows' => 3]) }}
					</div>
				</div>
			</div>
		</div>
	</div>
	@if($pgVacuum)
		<p class="text-muted mb-1"><i class="la la-info-circle"></i> Fill the pressure results, the vacuum results or both. A results table left empty is hidden: one table gives a one-page certificate, both give two pages.</p>
	@endif
	@foreach($resultTables as $table)
	<div class="card js-pg-results" data-error-base="{{ $table['base'] }}" data-label="{{ $table['label'] }}">
		<div class="card-body">
			<h3>{{ $table['title'] }}</h3>
			<div class="row mt-2">
				@isset($table['method'])
					<div class="col-12">
						<div class="form-group mb-1">
							{{ Form::label($table['method'], 'Calibration Method') }}
							{{ Form::select(null, ['' => 'Insert a standard method…'] + $vacuumMethodOptions, null, ['class' => 'form-control pg-excel-list js-pg-method']) }}
							{{ Form::textarea($table['method'], $currentVacuumMethod, ['class' => 'form-control mt-50 js-pg-method-text', 'rows' => 3]) }}
						</div>
					</div>
				@endisset
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Permissible error (±) <small class="text-muted">{{ $errorBaseHints[$table['base']] }}</small></label>
						<div class="input-group">
							<div class="input-group-prepend"><span class="input-group-text">±</span></div>
							{{ Form::text($table['error'], null, ['class' => 'form-control js-pg-error', 'placeholder' => '58']) }}
							<div class="input-group-append"><span class="input-group-text js-pg-unit">Bar</span></div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Expanded Uncertainty (±)</label>
						<div class="input-group">
							<div class="input-group-prepend"><span class="input-group-text">±</span></div>
							{{ Form::text($table['uncertainty'], null, ['class' => 'form-control', 'placeholder' => '33.35']) }}
							<div class="input-group-append"><span class="input-group-text js-pg-unit">Bar</span></div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-4 pg-summary pt-2">
					Max correction &mdash; Rising: <span class="js-pg-max-rising">-</span> | Falling: <span class="js-pg-max-falling">-</span>
				</div>
				@if($pgWeight)
					<div class="col-12 col-sm-4">
						<div class="form-group mb-1">
							{{ Form::label('calibration_details[weight_unit]', 'UUC weight unit') }}
							{{ Form::text('calibration_details[weight_unit]', $weightUnit, ['class' => 'form-control', 'id' => 'pg_weight_unit', 'placeholder' => 'lbf']) }}
						</div>
					</div>
				@endif
				<div class="col-12">
					<table class="table table-bordered pg-results text-center mb-0">
						<thead>
							<tr>
								<th>Measured Current Value<br>UUC</th>
								@if($pgWeight)
									<th>Measured Current Value<br>UUC (weight)</th>
								@endif
								<th>Raising Value<br>REF</th>
								<th>Correction<br><small>(auto)</small></th>
								<th>Falling Value<br>REF</th>
								<th>Correction<br><small>(auto)</small></th>
							</tr>
							<tr class="unit-row">
								<th class="js-pg-unit">Bar</th>
								@if($pgWeight)
									<th class="js-pg-weight-unit">{{ $weightUnit }}</th>
								@endif
								<th colspan="2" class="js-pg-unit">Bar</th>
								<th colspan="2" class="js-pg-unit">Bar</th>
							</tr>
						</thead>
						<tbody>
							@foreach(range(1, $resultRows) as $index)
								<tr class="js-pg-row">
									@foreach(['instrument_reading' => 'uuc'] + ($pgWeight ? ['weight_reading' => 'weight'] : []) + ['pressure_rising' => 'rising', 'p_error_rising' => 'rising-corr', 'pressure_falling' => 'falling', 'p_error_failing' => 'falling-corr'] as $inputName => $role)
										<td>{{ Form::text("calibration_details[{$table['key']}][$index][$inputName]", null, ['class' => 'form-control cell-input' . (str_ends_with($role, 'corr') ? ' calc' : ''), 'data-role' => $role, 'placeholder' => '...'] + (str_ends_with($role, 'corr') ? ['readonly' => 'readonly', 'tabindex' => '-1'] : [])) }}</td>
									@endforeach
								</tr>
							@endforeach
						</tbody>
					</table>
					<small class="text-muted">Correction = REF − UUC, calculated automatically (+ when REF is above UUC, − when below), with the decimals typed in the row.</small>
				</div>
			</div>
		</div>
	</div>
	@endforeach
</div>

@push('bottom-child-scripts')
<script>
	(function () {
		function num(v) {
			v = $.trim(String(v || '')).replace('%', '').replace(',', '.');
			return v !== '' && !isNaN(v) ? parseFloat(v) : null;
		}

		// decimals as typed: "4.10" -> 2, "11.9" -> 1, "12" -> 0
		function decimals(v) {
			var m = /[.,](\d+)$/.exec($.trim(String(v || '')));
			return m ? m[1].length : 0;
		}

		function maxAbs(values) {
			return values.reduce(function (best, v) { return best === null || Math.abs(v) > Math.abs(best) ? v : best; }, null);
		}

		function refreshUnit() {
			$('.js-pg-unit').text($.trim($('#pg_unit').val()) || 'psi');
		}

		// permissible error = accuracy class × span (Pressure Gauge), × range "To" (pressure) or × range "From" (vacuum)
		function refreshPermissibleError(force) {
			var cls = num($('#pg_accuracy_class').val());
			var from = num($('#pg_range_from').val()) || 0;
			var to = num($('#pg_range_to').val());
			if (cls === null) return;
			$('.js-pg-results').each(function () {
				var base = $(this).data('errorBase');
				var range = base === 'from' ? from : (to === null ? null : (base === 'to' ? to : to - from));
				var $err = $(this).find('.js-pg-error');
				if (range === null || (base === 'from' && !range)) return;
				if (force || !$.trim($err.val()) || $err.data('auto')) {
					var value = +(Math.abs(range) * cls / 100).toFixed(4);
					$err.val(value).data('auto', true);
				}
			});
		}

		function refreshCorrections() {
			var checks = [];
			$('.js-pg-results').each(function () {
				var $table = $(this);
				var rising = [], falling = [];
				$table.find('.js-pg-row').each(function () {
					var $row = $(this);
					var uucText = $row.find('[data-role="uuc"]').val();
					var uuc = num(uucText);
					[['rising', rising], ['falling', falling]].forEach(function (pair) {
						var refText = $row.find('[data-role="' + pair[0] + '"]').val();
						var ref = num(refText);
						var $corr = $row.find('[data-role="' + pair[0] + '-corr"]');
						var value = '';
						if (uuc !== null && ref !== null) {
							value = (ref - uuc).toFixed(Math.max(decimals(uucText), decimals(refText)));
							if (parseFloat(value) === 0) value = value.replace('-', '');
						}
						$corr.val(value);
						if (value !== '') pair[1].push(value);
					});
				});
				// max correction keeps its sign and typed decimals
				var maxR = maxAbs(rising.map(Number)), maxF = maxAbs(falling.map(Number));
				var pick = function (list, max) { return max === null ? '-' : list[list.map(Number).indexOf(max)]; };
				$table.find('.js-pg-max-rising').text(pick(rising, maxR));
				$table.find('.js-pg-max-falling').text(pick(falling, maxF));

				var limit = num($table.find('.js-pg-error').val());
				var worst = maxAbs([maxR, maxF].filter(function (v) { return v !== null; }));
				if (limit !== null && worst !== null) {
					checks.push({ label: $table.data('label'), inSpec: Math.abs(worst) <= Math.abs(limit), text: 'max |correction| ' + Math.abs(worst).toFixed(2) + ' vs ±' + Math.abs(limit) });
				}
			});
			if (checks.length) {
				var inSpec = checks.every(function (c) { return c.inSpec; });
				var details = checks.length === 1 ? checks[0].text : checks.map(function (c) { return c.label + ' ' + c.text; }).join('; ');
				$('#specification_hint').text('Suggested from results: ' + (inSpec ? 'in specification' : 'OUT of specification') + ' (' + details + ')');
			}
		}

		$(document).on('input change', '#pg_unit', refreshUnit);
		$(document).on('input', '#pg_weight_unit', function () { $('.js-pg-weight-unit').text($.trim(this.value) || 'lbf'); });
		$(document).on('input change', '#pg_accuracy_class, #pg_range_from, #pg_range_to', function () { refreshPermissibleError(false); refreshCorrections(); });
		$(document).on('input', '.js-pg-error', function () { $(this).data('auto', false); refreshCorrections(); });
		$(document).on('input change', '.js-pg-row [data-role="uuc"], .js-pg-row [data-role="rising"], .js-pg-row [data-role="falling"]', refreshCorrections);

		// a standard method picked from the list replaces the (editable) calibration method text
		$(document).on('change', '.js-pg-method', function () {
			if ($(this).val()) {
				$(this).siblings('.js-pg-method-text').val($(this).val());
			}
			$(this).val('');
		});

		refreshUnit();
		refreshPermissibleError(false);
		refreshCorrections();
	})();
</script>
@endpush
