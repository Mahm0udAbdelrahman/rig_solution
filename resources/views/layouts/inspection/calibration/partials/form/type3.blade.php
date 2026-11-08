<!-- type 3 Yoke (RS-CAL-P11-F08 REV 02) -->
@php
	$isNew = !isset($model);
	$YK = \App\Models\Inspection\Calibration\CalibrationYoke::class;
	$reference = [
		'reference_device' => ['Description', 'yk_ref_description', $YK::REFERENCE_DESCRIPTION, 'col-sm-12'],
		'manufacturer' => ['Manufacturer', 'yk_ref_manufacturer', 'N/A', 'col-sm-4'],
		'serial_number' => ['Serial Number', 'yk_ref_serial', null, 'col-sm-4'],
		'certificate_number' => ['Certificate Number', 'yk_ref_certificate', null, 'col-sm-4'],
		'traceability' => ['Traceability', 'yk_ref_traceability', 'NIS', 'col-sm-4'],
		'calibration_date' => ['Due Date', 'yk_ref_due', null, 'col-sm-4'],
		'expanded_uncertainty' => ['Expanded Uncertainty', 'yk_ref_uncertainty', null, 'col-sm-4'],
	];
@endphp
<div class="calibration-report-type-partial" id="TYPE_3">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Calibration</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Equipment Description') }}
						{{ Form::text('equipment_description', null, ['class' => 'form-control', 'placeholder' => 'AC Magnetic Yoke']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('serial_number', 'Serial Number') }}
						{{ Form::text('serial_number', null, ['class' => 'form-control', 'id' => 'yk_serial', 'placeholder' => 'Serial Number']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('code_number', 'Code Number') }}
						{{ Form::text('code_number', null, ['class' => 'form-control', 'placeholder' => 'Code Number']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('manufacturer', 'Manufacturer') }}
						{{ Form::text('manufacturer', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'Manufacturer']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('model', 'Model / Type') }}
						{{ Form::text('model', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'Model / Type']) }}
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
					<div class="form-group mb-1">
						<label for="yoke_reference_picker">Select Test Block (Equipment Controlled List)</label>
						@include('layouts.repeated.equipment_picker', [
							'id' => 'yoke_reference_picker',
							'fill' => [
								'equipment_no' => '#yk_ref_serial',
								'equipment_description' => '#yk_ref_description',
								'manufacturer' => '#yk_ref_manufacturer',
								'calibration_due_date' => '#yk_ref_due',
							],
						])
						<small class="text-muted">Picking an item fills the fields below from the register. Choose "Other (enter manually)" for a block that is not in the register.</small>
					</div>
				</div>
				@foreach($reference as $key => [$label, $id, $default, $width])
					<div class="col-12 {{ $width }}">
						<div class="form-group mb-1">
							{{ Form::label("calibration_details[traceability][$key]", $label) }}
							{{ Form::text("calibration_details[traceability][$key]", $isNew ? $default : null, ['class' => 'form-control' . ($key === 'calibration_date' ? ' datepicker-default' : ''), 'id' => $id, 'placeholder' => $key === 'expanded_uncertainty' ? '± 54 mg' : $label]) }}
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Calibration Methods and Standard Used</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::textarea('calibration_method', $isNew ? $YK::CALIBRATION_METHOD : null, ['class' => 'form-control', 'rows' => 2]) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="card">
		<div class="card-body">
			<h3>Results</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						<label>Calibrated test blocks lifted</label>
						<div class="input-group">
							{{ Form::text('calibration_details[block_weight]', null, ['class' => 'form-control', 'id' => 'yk_block_weight', 'placeholder' => '4519.128']) }}
							<div class="input-group-append"><span class="input-group-text">g</span></div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-8">
					<small class="text-muted d-block pt-2">The result sentence below is written from the yoke serial number, this weight and the expanded uncertainty of the test block, until you edit it by hand.</small>
				</div>
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[calibration_result]', 'Result') }}
						{{ Form::text('calibration_details[calibration_result]', null, ['class' => 'form-control', 'id' => 'yk_result', 'placeholder' => 'The magnetic yoke ( S.N. ... ) , can lift the calibrated test blocks : ( ... g ± ... mg )']) }}
					</div>
				</div>
				<div class="col-12">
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
		// RS-CAL-P11-F08 result: The magnetic yoke ( S.N.3709 ) , can lift the calibrated test blocks : ( 4519.128 g  ± 54 mg )
		function composeResult() {
			var $result = $('#yk_result');
			var weight = $.trim($('#yk_block_weight').val());
			if (!weight || ($.trim($result.val()) && !$result.data('auto'))) return;
			var uncertainty = $.trim($('#yk_ref_uncertainty').val());
			var text = 'The magnetic yoke ( S.N.' + $.trim($('#yk_serial').val()) + ' ) , can lift the calibrated test blocks : ( ' + weight + ' g' + (uncertainty ? ' ' + uncertainty : '') + ' )';
			$result.val(text).data('auto', true);
		}
		$(document).on('input change', '#yk_block_weight, #yk_serial, #yk_ref_uncertainty', composeResult);
		$(document).on('input', '#yk_result', function () { $(this).data('auto', false); });
	})();
</script>
@endpush
