<!-- type 10 Coil verification (RS-CAL-P11-F11 REV 02) -->
@php
	$isNew = !isset($model);
	$CO = \App\Models\Inspection\Calibration\CalibrationCoil::class;
	$referenceDefaults = [
		1 => ['Reference Gauss Meter', 'F.W. BELL', '5170'],
		2 => ['Multimeter Calibrator', 'PROSKIT', 'MT-1706'],
	];
	$referenceFields = ['description' => 'Description', 'manufacturer' => 'Manufacturer', 'model' => 'Model / Type', 'serial_number' => 'Serial Number', 'certificate_number' => 'Certificate Number', 'due_date' => 'Due date'];
	$pointDefaults = [1 => '0', 2 => '1', 3 => '2.5', 4 => '3', 5 => '3.5'];
@endphp
<style>
	.cal-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.cal-results td { padding: 0 !important; vertical-align: middle !important; }
	.cal-results .cell-input { text-align: center; height: 2.1rem; }
	.cal-results .calc { background: #f4f5fa; }
</style>
<div class="calibration-report-type-partial" id="TYPE_10">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Calibration</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Equipment Description') }}
						{{ Form::text('equipment_description', null, ['class' => 'form-control', 'placeholder' => 'Shooting Flux Coil 12"/220V/9Amp/21Ohm']) }}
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

	<div class="card">
		<div class="card-body">
			<h3>Reference Standards Used</h3>
			<div class="row mt-2">
				<div class="col-12">
					<table class="table table-bordered cal-results text-center mb-0">
						<thead><tr>@foreach($referenceFields as $label)<th>{{ $label }}</th>@endforeach</tr></thead>
						<tbody>
							@foreach(range(1, $CO::REFERENCES) as $i)
								<tr>
									@foreach(array_keys($referenceFields) as $f => $key)
										<td>{{ Form::text("calibration_details[references][$i][$key]", $isNew ? ($referenceDefaults[$i][$f] ?? null) : null, ['class' => 'form-control cell-input' . ($key === 'due_date' ? ' datepicker-default' : ''), 'placeholder' => '...']) }}</td>
									@endforeach
								</tr>
							@endforeach
						</tbody>
					</table>
					<small class="text-muted">Rows without a description are left out of the certificate.</small>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Calibration Methods and Standard Used</h3>
			<div class="row mt-2">
				<div class="col-12">
					{{ Form::textarea('calibration_method', $isNew ? $CO::CALIBRATION_METHOD : null, ['class' => 'form-control', 'rows' => 2]) }}
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Calibration Results <small class="text-muted">(Current DC)</small></h3>
			<div class="row mt-2">
				<div class="col-12">
					<table class="table table-bordered cal-results text-center mb-0">
						<tbody>
							@foreach(['applied' => 'Applied Amp', 'measured' => 'Measured Amp', 'error' => 'Error ( ΔA) (auto)', 'uncertainty' => 'Exp. Uncertainty (mA DC)'] as $role => $label)
								<tr>
									<th class="text-left pl-1" style="width: 20%;">{{ $label }}</th>
									@foreach(range(1, $CO::POINTS) as $i)
										<td class="js-co-point" data-point="{{ $i }}">
											@if($role === 'error')
												<input type="text" class="form-control cell-input calc" data-role="error" readonly tabindex="-1">
											@else
												{{ Form::text("calibration_details[points][$i][$role]", $isNew && $role === 'applied' ? $pointDefaults[$i] : null, ['class' => 'form-control cell-input', 'data-role' => $role, 'placeholder' => '...']) }}
											@endif
										</td>
									@endforeach
								</tr>
							@endforeach
						</tbody>
					</table>
					<small class="text-muted">Error = measured − applied, with the decimals typed. The expanded uncertainty is typed (not calculated).</small>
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
		function decimals(v) {
			var m = /[.,](\d+)$/.exec($.trim(String(v || '')));
			return m ? m[1].length : 0;
		}
		function refresh() {
			for (var i = 1; i <= {{ $CO::POINTS }}; i++) {
				var $cells = $('.js-co-point[data-point="' + i + '"]');
				var appliedText = $cells.find('[data-role="applied"]').val(), measuredText = $cells.find('[data-role="measured"]').val();
				var a = num(appliedText), m = num(measuredText), value = '';
				if (a !== null && m !== null) {
					value = (m - a).toFixed(Math.max(decimals(appliedText), decimals(measuredText)));
					if (parseFloat(value) === 0) value = value.replace('-', '');
				}
				$cells.find('[data-role="error"]').val(value);
			}
		}
		$(document).on('input change', '.js-co-point [data-role="applied"], .js-co-point [data-role="measured"]', refresh);
		refresh();
	})();
</script>
@endpush
