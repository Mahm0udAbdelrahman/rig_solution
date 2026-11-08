{{--
    Shared client block of all calibration certificates (Excel rows 6-11).
    @include('layouts.inspection.calibration.partials.show.certificate.client', ['model' => $model])
    Optional 'labels' override the captions (keys: client, address, location, date, receipt, due, contact, contact_info),
    e.g. ['location' => 'Test Location:', 'date' => 'Test Date:'] on test certificates.
--}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$label = array_merge([
		'client' => 'Name of Client for whom the examination was made',
		'address' => 'Address of Client',
		'location' => 'Calibration Location:',
		'date' => 'Calibration Date:',
		'receipt' => 'Receipt Date:',
		'due' => 'Calibration Due Date',
		'contact' => 'Contact Name:',
		'contact_info' => 'Contact information:',
	], $labels ?? []);
	$jobRequest = $model->job_request;
	$party = $jobRequest->client ?: $jobRequest->supplier;
@endphp
<table class="blk">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $cert::rowHeight(36) }}">
		<td colspan="5" class="abadi b c f22 pgx-dark g15">{{ $label['client'] }}</td>
		<td colspan="6" class="abadi b c f22 pgx-dark g15">{{ $label['address'] }}</td>
	</tr>
	<tr style="height: {{ $cert::rowHeight(37.8) }}">
		<td colspan="5" class="val b">{{ optional($party)->name }}</td>
		<td colspan="6" class="val">{{ preg_replace('~[\\\\/:*?"<>[]|]~', '', (string) optional($party)->location) }}</td>
	</tr>
	<tr style="height: {{ $cert::rowHeight(30) }}">
		<td colspan="2" class="lab">Purchase Order :</td>
		<td colspan="3" class="val l">{{ $jobRequest->purchase_order }}</td>
		<td colspan="2" class="lab">JCF Number:</td>
		<td colspan="4" class="abadi b c f18 pgx-dark">{{ $jobRequest->code }}</td>
	</tr>
	<tr style="height: {{ $cert::rowHeight(38.4) }}">
		<td colspan="2" class="lab">{{ $label['location'] }}</td>
		<td colspan="3" class="val l">{{ $cert::location($model) }}</td>
		<td colspan="2" class="lab">{{ $label['date'] }}</td>
		<td colspan="4" class="val">{{ $cert::date($model, 'calibration_date') }}</td>
	</tr>
	<tr style="height: {{ $cert::rowHeight(38.4) }}">
		<td colspan="2" class="lab">{{ $label['receipt'] }}</td>
		<td colspan="3" class="val l">{{ $cert::date($model, 'receipt_date') }}</td>
		<td colspan="2" class="lab">{{ $label['due'] }}</td>
		<td colspan="4" class="val">{{ $cert::date($model, 'due_date') }}</td>
	</tr>
	<tr style="height: {{ $cert::rowHeight(31.8) }}">
		<td colspan="2" class="lab">{{ $label['contact'] }}</td>
		<td colspan="3" class="val l">{{ $model->contact_name ?: $jobRequest->contactName() }}</td>
		<td colspan="2" class="lab">{{ $label['contact_info'] }}</td>
		<td colspan="4" class="val">{{ $model->contact_info ?: $jobRequest->contactInfo() }}</td>
	</tr>
</table>
