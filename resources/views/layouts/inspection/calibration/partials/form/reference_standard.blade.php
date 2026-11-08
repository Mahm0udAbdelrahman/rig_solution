{{-- Reference standard card of the calibration forms: picked from the Equipment Controlled List (fills the device_* fields) --}}
<div class="card">
	<div class="card-body">
		<h3>Reference Standards Used</h3>
		<div class="row mt-2">
			<div class="col-12">
				<div class="form-group mb-1">
					<label for="reference_standard_picker">Select Reference Standard (Equipment Controlled List)</label>
					@include('layouts.repeated.equipment_picker', [
						'id' => 'reference_standard_picker',
						'fill' => [
							'equipment_no' => '#device_serial_number',
							'equipment_description' => '#device_description',
							'manufacturer' => '#device_manufacturer',
							'model_type' => '#device_model',
							'capacity_range' => '#device_range',
							'calibration_due_date' => '#device_calibration_date',
						],
					])
					<small class="text-muted">Picking an item fills the fields below from the register. Choose "Other (enter manually)" for equipment that is not in the register.</small>
				</div>
			</div>
			<div class="col-12 col-sm-4">
				<div class="form-group mb-1">
					{{ Form::label('device_serial_number', 'Serial No.') }}
					{{ Form::text('device_serial_number', null, ['class' => 'form-control', 'id' => 'device_serial_number', 'placeholder' => 'Serial No.']) }}
				</div>
			</div>
			<div class="col-12 col-sm-8">
				<div class="form-group mb-1">
					{{ Form::label('device_description', 'Description') }}
					{{ Form::text('device_description', null, ['class' => 'form-control', 'id' => 'device_description', 'placeholder' => 'USP Pressure Transmitter']) }}
				</div>
			</div>
			<div class="col-12 col-sm-3">
				<div class="form-group mb-1">
					{{ Form::label('device_manufacturer', 'Manufacturer') }}
					{{ Form::text('device_manufacturer', null, ['class' => 'form-control', 'id' => 'device_manufacturer', 'placeholder' => 'Manufacturer']) }}
				</div>
			</div>
			<div class="col-12 col-sm-3">
				<div class="form-group mb-1">
					{{ Form::label('device_model', 'Model') }}
					{{ Form::text('device_model', null, ['class' => 'form-control', 'id' => 'device_model', 'placeholder' => 'Model']) }}
				</div>
			</div>
			<div class="col-12 col-sm-3">
				<div class="form-group mb-1">
					{{ Form::label('device_range', 'Range') }}
					{{ Form::text('device_range', null, ['class' => 'form-control', 'id' => 'device_range', 'placeholder' => '0 - 15000 Psi']) }}
				</div>
			</div>
			<div class="col-12 col-sm-3">
				<div class="form-group mb-1">
					<label for="device_calibration_date">Due Date</label>
					<div class="input-group">
						<div class="input-group-prepend">
							<span class="input-group-text"><i class="ft-calendar"></i></span>
						</div>
						{{ Form::text('device_calibration_date', null, ['class' => 'form-control datepicker-default', 'id' => 'device_calibration_date', 'placeholder' => 'Due Date']) }}
					</div>
				</div>
			</div>
			<div class="col-12 col-sm-4">
				<div class="form-group mb-1">
					{{ Form::label('certificate_number', 'Certificate No.') }}
					{{ Form::text('certificate_number', null, ['class' => 'form-control', 'id' => 'certificate_number', 'placeholder' => 'Certificate No.']) }}
				</div>
			</div>
			<div class="col-12 col-sm-4">
				<div class="form-group mb-1">
					{{ Form::label('device_traceability', 'Traceability') }}
					{{ Form::text('device_traceability', !isset($model) ? 'NIS' : null, ['class' => 'form-control', 'id' => 'device_traceability', 'placeholder' => 'NIS']) }}
				</div>
			</div>
			<div class="col-12 col-sm-4">
				<div class="form-group mb-1">
					{{ Form::label('device_accuracy', 'Accuracy (%)') }}
					{{ Form::text('device_accuracy', null, ['class' => 'form-control', 'id' => 'device_accuracy', 'placeholder' => '0.10%']) }}
				</div>
			</div>
		</div>
	</div>
</div>

@once
@push('bottom-child-scripts')
<script>
	// the reference due date is filled from the register when a register item is picked: keep its calendar closed then
	$(document).on('focus click', '#device_calibration_date', function () {
		var input = this;
		if (input.readOnly && typeof $.fn.datepicker === 'function') {
			setTimeout(function () { $(input).datepicker('hide'); }, 0);
		}
	});
</script>
@endpush
@endonce
