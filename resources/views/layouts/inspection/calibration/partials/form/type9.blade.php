<!-- type 9 Slew Bend machine (RS-CAL-P11-F09 REV 02, 2 pages) -->
@php
	$isNew = !isset($model);
	$SB = \App\Models\Inspection\Calibration\CalibrationSlewBend::class;
	$reference2 = [
		'description' => ['Description', 'Digital Depth Caliper', 'col-sm-4'],
		'certificate_number' => ['Certificate No.', null, 'col-sm-4'],
		'due_date' => ['Due Date', null, 'col-sm-2'],
		'traceability' => ['Traceability', 'EOS', 'col-sm-2'],
		'serial_number' => ['Serial No.', null, 'col-sm-3'],
		'manufacturer' => ['Manufacturer', null, 'col-sm-3'],
		'model' => ['Model', 'N/A', 'col-sm-2'],
		'range' => ['Range', null, 'col-sm-2'],
		'resolution' => ['Resolution', null, 'col-sm-2'],
	];
	$tables = [
		'load' => ['Page 1 — Calibration Results (load)', 'applied', 'Applied Load', 'reading', 'UUT Reading', 'Error = applied load − UUT reading; error % = error ÷ UUT reading.'],
		'displacement' => ['Page 2 — Calibration Results (displacement)', 'reference', 'The Reference Value (V ref)', 'indicated', 'The Indicated Average Value (V mas)', 'Error = V mas − V ref; error % = error ÷ V mas.'],
	];
@endphp
<style>
	.cal-results th { background-color: #d9d9d9; color: #000; vertical-align: middle !important; font-size: .85rem; }
	.cal-results td { padding: 0 !important; vertical-align: middle !important; }
	.cal-results .cell-input { text-align: center; height: 2.1rem; }
	.cal-results .calc { background: #f4f5fa; }
</style>
<div class="calibration-report-type-partial" id="TYPE_9">
	<div class="card">
		<div class="card-body">
			<h3>Equipment Under Calibration</h3>
			<div class="row mt-2">
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('equipment_description', 'Equipment Description') }}
						{{ Form::text('equipment_description', $isNew ? 'Slow Bend Press Machine' : null, ['class' => 'form-control', 'placeholder' => 'Slow Bend Press Machine']) }}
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
						{{ Form::text('code_number', $isNew ? 'N/A' : null, ['class' => 'form-control', 'placeholder' => 'Code Number']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('manufacturer', 'Manufacturer') }}
						{{ Form::text('manufacturer', null, ['class' => 'form-control', 'placeholder' => 'Manufacturer']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('model', 'Model / Type') }}
						{{ Form::text('model', null, ['class' => 'form-control', 'placeholder' => 'Model / Type']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						<label>Range</label>
						<div class="input-group">
							{{ Form::text('range', null, ['class' => 'form-control', 'placeholder' => '2000']) }}
							<div class="input-group-append" style="max-width: 45%;">
								{{ Form::text('read_out_unit', $isNew ? 'KN' : null, ['class' => 'form-control', 'id' => 'sb_unit', 'placeholder' => 'KN']) }}
							</div>
						</div>
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('resolution', 'Resolution') }}
						{{ Form::text('resolution', null, ['class' => 'form-control', 'placeholder' => '0.1']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[grade]', 'Grade') }}
						{{ Form::text('calibration_details[grade]', $isNew ? 'Class 1' : null, ['class' => 'form-control', 'placeholder' => 'Class 1']) }}
					</div>
				</div>
				<div class="col-12 col-sm-3">
					<div class="form-group mb-1">
						{{ Form::label('accuracy', 'Accuracy (of applied load)') }}
						{{ Form::text('accuracy', $isNew ? '±3 %' : null, ['class' => 'form-control', 'placeholder' => '±3 %']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[calibration_figure]', 'Calibration Figure') }}
						{{ Form::text('calibration_details[calibration_figure]', null, ['class' => 'form-control', 'placeholder' => '0.0285762']) }}
					</div>
				</div>
				<div class="col-12 col-sm-6">
					<div class="form-group mb-1">
						{{ Form::label('calibration_details[calibration_mode]', 'Calibration Mode') }}
						{{ Form::text('calibration_details[calibration_mode]', null, ['class' => 'form-control', 'placeholder' => 'Calibration Mode']) }}
					</div>
				</div>
			</div>
		</div>
	</div>

	@include('layouts.inspection.calibration.partials.form.reference_standard')

	<div class="card">
		<div class="card-body">
			<h3>Page 2 — Reference Standard Used <small class="text-muted">(displacement)</small></h3>
			<div class="row mt-2">
				@foreach($reference2 as $key => [$label, $default, $width])
					<div class="col-12 {{ $width }}">
						<div class="form-group mb-1">
							{{ Form::label("calibration_details[reference2][$key]", $label) }}
							{{ Form::text("calibration_details[reference2][$key]", $isNew ? $default : null, ['class' => 'form-control' . ($key === 'due_date' ? ' datepicker-default' : ''), 'placeholder' => $label]) }}
						</div>
					</div>
				@endforeach
			</div>
		</div>
	</div>

	@foreach($tables as $key => [$title, $first, $firstLabel, $second, $secondLabel, $help])
		<div class="card js-sb-table" data-key="{{ $key }}" data-first="{{ $first }}" data-second="{{ $second }}">
			<div class="card-body">
				<h3>{{ $title }}</h3>
				<div class="row mt-2">
					<div class="col-12">
						<div class="form-group mb-1">
							@if($key === 'load')
								{{ Form::label('calibration_method', 'Calibration Method') }}
								{{ Form::textarea('calibration_method', $isNew ? $SB::LOAD_METHOD : null, ['class' => 'form-control', 'rows' => 2]) }}
							@else
								{{ Form::label('calibration_details[displacement_method]', 'Calibration Method') }}
								{{ Form::text('calibration_details[displacement_method]', $isNew ? $SB::DISPLACEMENT_METHOD : null, ['class' => 'form-control']) }}
							@endif
						</div>
					</div>
					@if($key === 'displacement')
						<div class="col-12 col-sm-3">
							<div class="form-group mb-1">
								{{ Form::label('calibration_details[displacement_unit]', 'Unit') }}
								{{ Form::text('calibration_details[displacement_unit]', $isNew ? 'mm' : null, ['class' => 'form-control', 'placeholder' => 'mm']) }}
							</div>
						</div>
					@endif
					<div class="col-12 col-sm-3">
						<div class="form-group mb-1">
							<label>± Uncertainty (UEXP %) <small class="text-muted">typed</small></label>
							@if($key === 'load')
								{{ Form::text('uncertainty', null, ['class' => 'form-control', 'placeholder' => '0.36']) }}
							@else
								{{ Form::text('calibration_details[displacement_uncertainty]', null, ['class' => 'form-control', 'placeholder' => '0.32']) }}
							@endif
						</div>
					</div>
					<div class="col-12">
						<table class="table table-bordered cal-results text-center mb-0">
							<thead><tr><th>{{ $firstLabel }}</th><th>{{ $secondLabel }}</th><th>Error <small>(auto)</small></th><th>Error % <small>(auto)</small></th></tr></thead>
							<tbody>
								@foreach(range(1, $SB::ROWS) as $i)
									<tr class="js-sb-row">
										<td>{{ Form::text("calibration_details[$key][$i][$first]", null, ['class' => 'form-control cell-input', 'data-role' => 'first', 'placeholder' => '...']) }}</td>
										<td>{{ Form::text("calibration_details[$key][$i][$second]", null, ['class' => 'form-control cell-input', 'data-role' => 'second', 'placeholder' => '...']) }}</td>
										<td><input type="text" class="form-control cell-input calc" data-role="error" readonly tabindex="-1"></td>
										<td><input type="text" class="form-control cell-input calc" data-role="percent" readonly tabindex="-1"></td>
									</tr>
								@endforeach
							</tbody>
						</table>
						<small class="text-muted">{{ $help }}</small>
					</div>
					<div class="col-12 mt-1">
						@if($key === 'load')
							{{ Form::label('calibration_details[load_notes]', 'Notes under the page 1 results') }}
							{{ Form::textarea('calibration_details[load_notes]', $isNew ? $SB::LOAD_NOTES : null, ['class' => 'form-control', 'rows' => 4]) }}
						@else
							<small class="text-muted">The notes under the page 2 results are the Statement of the next step.</small>
						@endif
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
			v = $.trim(String(v || '')).replace(',', '.');
			return v !== '' && !isNaN(v) ? parseFloat(v) : null;
		}
		// page 1: error = applied - reading; page 2: error = indicated - reference; error % = error / second value
		function refresh() {
			$('.js-sb-table').each(function () {
				var load = $(this).data('key') === 'load';
				$(this).find('.js-sb-row').each(function () {
					var a = num($(this).find('[data-role="first"]').val()), b = num($(this).find('[data-role="second"]').val());
					var error = (a === null || b === null) ? null : (load ? a - b : b - a);
					$(this).find('[data-role="error"]').val(error === null ? '' : error.toFixed(2));
					$(this).find('[data-role="percent"]').val(error === null || !b ? '' : (error / b * 100).toFixed(2) + '%');
				});
			});
		}
		$(document).on('input change', '.js-sb-row [data-role="first"], .js-sb-row [data-role="second"]', refresh);
		refresh();
	})();
</script>
@endpush
