{{-- Reference standards block of the calibration / test certificates (Excel rows 24-28), from the device_* fields.
     Optional 'accuracyLabel' (default Accuracy), e.g. Resolution; 'withDueDate' => false leaves out the Due Date column;
     'accuracyAsTyped' => true prints that last column as typed (no % added), e.g. an expanded uncertainty. --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$pct = fn ($v) => is_numeric(trim((string) $v)) ? trim((string) $v) . '%' : $v;
	$withDueDate = $withDueDate ?? true;
	if (!empty($accuracyAsTyped)) {
		$pct = fn ($v) => $v;
	}
@endphp
{{-- Rows 24-28: reference standards --}}
<table class="blk">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $pt(32.25) }}"><td colspan="11" class="sec">Reference Standards Used:</td></tr>
	<tr style="height: {{ $pt(30) }}">
		<td colspan="4" class="hd">Description.</td>
		<td colspan="{{ $withDueDate ? 3 : 4 }}" class="hd">Certificate No.</td>
		@if($withDueDate)
			<td class="hd">Due Date</td>
		@endif
		<td colspan="3" class="hd">Traceability.</td>
	</tr>
	<tr style="height: {{ $pt(30) }}">
		<td colspan="4" class="verdana c f18 pgx-dark">{{ $model->device_description }}</td>
		<td colspan="{{ $withDueDate ? 3 : 4 }}" class="verdana c f18 pgx-dark">{{ $model->certificate_number }}</td>
		@if($withDueDate)
			<td class="verdana c f18 pgx-dark">{{ $model->certificateDate('device_calibration_date') ?: '--' }}</td>
		@endif
		<td colspan="3" class="verdana c f18 pgx-mid">{{ $model->device_traceability }}</td>
	</tr>
	<tr style="height: {{ $pt(31.95) }}">
		<td colspan="2" class="hd">Serial,No.</td>
		<td colspan="2" class="hd">Manufacturer.</td>
		<td colspan="2" class="hd">Model.</td>
		<td colspan="2" class="hd">Range.</td>
		<td colspan="3" class="hd">{{ $accuracyLabel ?? 'Accuracy' }}</td>
	</tr>
	<tr style="height: {{ $pt(40.2) }}">
		<td colspan="2" class="verdana c f18">{{ $model->device_serial_number }}</td>
		<td colspan="2" class="verdana c f18">{{ $model->device_manufacturer }}</td>
		<td colspan="2" class="verdana c f18">{{ $model->device_model }}</td>
		<td colspan="2" class="verdana c f16">{{ $model->device_range }}</td>
		<td colspan="3" class="verdana c f18">{{ $pct($model->device_accuracy) }}</td>
	</tr>
</table>
