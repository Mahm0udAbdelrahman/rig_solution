<!-- type 13 Ultrasonic Flaw Detector (RS-CAL-P11-F14 REV 02) -->
@php
	$isNew = !isset($model);
	$UF = \App\Models\Inspection\Calibration\CalibrationUltrasonicFlawDetector::class;
	$referenceDefaults = [
		1 => ['UT Reference Block VI', 'BL1', '642/15006/7/149/2024', '', 'NIS', '± 0.04 mm.'],
		2 => ['UT Reference Block VII', 'BLV2', '642/15C006/5/147/2024', '', 'NIS', '± 0.04 mm.'],
	];
	$referenceFields = ['description' => 'Refrence Device Description', 'serial_number' => 'Serial Number', 'certificate_number' => 'Certificate Number', 'due_date' => 'Due Date', 'traceability' => 'Tracebility', 'expanded_uncertainty' => 'Expanded uncertainty'];
@endphp
<style>
	.cal-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.cal-results td { padding: 0 !important; vertical-align: middle !important; }
	.cal-results .cell-input { text-align: center; height: 2.1rem; }
</style>
<div class="calibration-report-type-partial" id="TYPE_13">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Calibration</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Equipment Description') }}
						{{ Form::text('equipment_description', $isNew ? 'Ultrasonic Flaw Detector' : null, ['class' => 'form-control', 'placeholder' => 'Ultrasonic Flaw Detector']) }}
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
			<h3>Reference Equipment Used</h3>
			<div class="row mt-2">
				<div class="col-12">
					<table class="table table-bordered cal-results text-center mb-0">
						<thead><tr>@foreach($referenceFields as $label)<th>{{ $label }}</th>@endforeach</tr></thead>
						<tbody>
							@foreach(range(1, $UF::REFERENCES) as $i)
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
					{{ Form::textarea('calibration_method', $isNew ? $UF::CALIBRATION_METHOD : null, ['class' => 'form-control', 'rows' => 2]) }}
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Results <small class="text-muted">(deviation from linearity)</small></h3>
			<div class="row mt-2">
				@foreach([[1, 5], [6, 10]] as [$from, $to])
					<div class="col-12 col-sm-6">
						<table class="table table-bordered cal-results text-center mb-1">
							<thead><tr><th>Echo's No</th><th>Deviation from linearity</th></tr></thead>
							<tbody>
								@foreach(range($from, $to) as $i)
									<tr>
										<th>{{ $UF::ECHOES[$i] }}</th>
										<td>{{ Form::text("calibration_details[deviations][$i]", null, ['class' => 'form-control cell-input js-uf-deviation', 'placeholder' => '...']) }}</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>
				@endforeach
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						<label>Average deviation <small class="text-muted">(average of the echoes until typed)</small></label>
						{{ Form::text('calibration_details[average_deviation]', null, ['class' => 'form-control', 'id' => 'uf_average', 'placeholder' => '0.015']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						<label>Expanded uncertainty Uexp (±) <small class="text-muted">typed</small></label>
						{{ Form::text('uncertainty', null, ['class' => 'form-control', 'placeholder' => '0.011']) }}
					</div>
				</div>
				<div class="col-12 col-sm-2">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[probe_delay]', 'Probe delay') }}
						{{ Form::text('calibration_details[probe_delay]', null, ['class' => 'form-control', 'placeholder' => '0.69']) }}
					</div>
				</div>
				<div class="col-12 col-sm-2">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[display_delay]', 'Display delay (mm)') }}
						{{ Form::text('calibration_details[display_delay]', $isNew ? '0' : null, ['class' => 'form-control', 'placeholder' => '0']) }}
					</div>
				</div>
				<div class="col-12 col-sm-2">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[penetration_echoes]', 'Penetration echoes') }}
						{{ Form::text('calibration_details[penetration_echoes]', $isNew ? 'five' : null, ['class' => 'form-control', 'placeholder' => 'five']) }}
					</div>
				</div>
				<div class="col-12">
					<small class="text-muted">These values write the measured lines of the certificate statement (amplifier linearity and Uexp, time base, penetration power).</small>
				</div>
				<div class="col-12 mt-1">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[equipment_condition]', 'Calibration & Verification Equipment Condition (optional)') }}
						{{ Form::text('calibration_details[equipment_condition]', null, ['class' => 'form-control', 'placeholder' => 'e.g. Satisfactory']) }}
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
		// average deviation = average of the entered echoes, until typed by hand
		function refreshAverage() {
			var $avg = $('#uf_average');
			if ($.trim($avg.val()) && !$avg.data('auto')) return;
			var values = $('.js-uf-deviation').map(function () { return num(this.value); }).get().filter(function (v) { return v !== null; });
			if (!values.length) return;
			var avg = values.reduce(function (a, b) { return a + b; }, 0) / values.length;
			$avg.val(+avg.toFixed(4)).data('auto', true);
		}
		$(document).on('input change', '.js-uf-deviation', refreshAverage);
		$(document).on('input', '#uf_average', function () { $(this).data('auto', false); });
	})();
</script>
@endpush
