<!-- type 14 UV Lamp (RS-CAL-P11-F13 UV Lamp Calibration REV 02) -->
@php
	$isNew = !isset($model);
	$UV = \App\Models\Inspection\Calibration\CalibrationUvLamp::class;
@endphp
<div class="calibration-report-type-partial" id="TYPE_14">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Calibration</h3>
			<div class="row mt-2">
				<div class="col-12">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Equipment Description') }}
						{{ Form::text('equipment_description', $isNew ? 'UV Lamp' : null, ['class' => 'form-control', 'placeholder' => 'UV Lamp']) }}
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
					{{ Form::textarea('calibration_method', $isNew ? $UV::CALIBRATION_METHOD : null, ['class' => 'form-control', 'rows' => 2]) }}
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
						{{ Form::label('calibration_details[reading_unit]', 'Reading Unit') }}
						{{ Form::text('calibration_details[reading_unit]', $isNew ? 'µm/cm2' : null, ['class' => 'form-control', 'placeholder' => 'µm/cm2']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[reading_distance]', 'Reading distance') }}
						{{ Form::text('calibration_details[reading_distance]', $isNew ? '15"' : null, ['class' => 'form-control', 'placeholder' => '15"']) }}
					</div>
				</div>
				<div class="col-12 col-sm-4">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[reading]', 'Reference unit reading') }}
						{{ Form::text('calibration_details[reading]', null, ['class' => 'form-control', 'placeholder' => '7000']) }}
					</div>
				</div>
				<div class="col-12">
					<small class="text-muted">The expanded uncertainty of the reference UV light meter is the "Accuracy" field of the reference standard above, printed as typed.</small>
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
