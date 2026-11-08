{{--
    Signature boxes of the calibration certificates (Excel rows 60-64), rendered in the certificate's scope
    (needs $model, $issuer and the show() view data).
    'withActions' => false leaves out the Approve / Issue (QA) buttons (a certificate page that repeats the signatures).
    Optional 'signLabels' => [calibrated, issued, reviewed] replace the box captions (HTML, e.g. 'Tested By<br>(Technician)').
--}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$withActions = $withActions ?? true;
	[$calibratedLabel, $issuedLabel, $reviewedLabel] = $signLabels ?? ['Calibrated By<br>(Lab Technician)', 'Issued By<br>(QA)', 'Reviewed By<br>(Lab Technical Manager)'];

	$approvedEmployee = null;
	if (!empty($user_id_approved)) {
		$approvedEmployee = optional(App\Models\User::with('employee')->find($user_id_approved))->employee;
	}

	// Stamp + QR belong to the official (uploaded) certificate: once approved they are added to the PDF when it is
	// uploaded, and shown on the page only after that PDF exists.
	$isApproved = !empty($user_id_approved);
	$pdfUploaded = $isApproved && Storage::disk('public')->exists($folder . '/' . $imageurl . '.pdf');
@endphp
{{-- Rows 60-64: signatures (taller than the Excel rows so the signatures and stamp have room) --}}
<table class="blk">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $pt(57) }}">
		<td colspan="2" class="tnr b c f20 pgx-dark g25">{!! $calibratedLabel !!}</td>
		<td colspan="2" class="tnr b c f20 pgx-dark g25">{!! $issuedLabel !!}</td>
		<td colspan="2" class="tnr b c f20 pgx-dark g25">{!! $reviewedLabel !!}</td>
		<td colspan="2" class="tnr b c f20 pgx-dark g25">Stamp</td>
		<td colspan="3" class="tnr b c f20 pgx-dark g25">QR Code</td>
	</tr>
	<tr style="height: {{ $pt(90) }}">
		<td colspan="2" class="corsiva c f24" style="border-bottom: 0;">{{ $person_make_report }}</td>
		<td colspan="2" class="corsiva c f24" style="border-bottom: 0;">{{ optional($issuer)->name ?: $model->issued_by }}</td>
		<td colspan="2" class="corsiva c f24" style="border-bottom: 0;">
			@if(!empty($user_id_approved))
				{{ optional($approvedEmployee)->name }}
			@endif
		</td>
		<td colspan="2" rowspan="3" class="c" style="position: relative;">
			@if($isApproved)
				<img src="{{ asset('app-assets/images/logo/stamp.jpeg') }}" class="{{ $pdfUploaded ? '' : 'stamp-on-upload' }}" style="width: 12.5em; height: 9.4em;" alt="" />
				@unless($pdfUploaded)
					<div class="stamp-pending-note no-print" data-html2canvas-ignore>Stamp &amp; QR are added when the PDF is uploaded</div>
				@endunless
			@endif
		</td>
		<td colspan="3" rowspan="3" class="c">
			@if($isApproved)
				<img src="data:image/png;base64,{{ DNS2D::getBarcodePNG(URL($pdfurl), 'QRCODE', 3, 3) }}" class="{{ $pdfUploaded ? '' : 'stamp-on-upload' }}" style="width: 140px; height: 140px; image-rendering: pixelated;" alt="QR" />
			@endif
		</td>
	</tr>
	<tr style="height: {{ $pt(90) }}">
		<td colspan="2" class="c" style="border-top: 0; border-bottom: 0;">
			@if($esign)
				<img src="{{ Storage::url('employees/') }}{{ $esign }}" style="max-width: 130px; max-height: 55px;" alt="" />
			@endif
		</td>
		<td colspan="2" class="c" style="border-top: 0; border-bottom: 0;">
			@if($issuer)
				@if($issuer->esign)
					<img src="{{ Storage::url('employees/') }}{{ $issuer->esign }}" style="max-width: 130px; max-height: 55px;" alt="" />
				@endif
			@elseif(!$model->issued_by && $withActions)
				@if($canIssue)
					<button type="button" id="issue" class="btn btn-warning btn-sm btn-print waves-effect waves-light"><i class="la la-check mr-50"></i>Issue (QA)</button>
				@else
					<span class="info verdana f16">Waiting For QA</span>
				@endif
			@endif
		</td>
		<td colspan="2" class="c" style="border-top: 0; border-bottom: 0;">
			@if(empty($user_id_approved))
				@if(!$withActions)
				@elseif($hasPermission)
					<button type="button" id="approve" class="btn btn-warning btn-sm btn-print waves-effect waves-light approve"><i class="la la-paper-plane-o mr-50"></i>Approve</button>
				@else
					<span class="info verdana f16">Waiting For Approve</span>
				@endif
			@elseif(optional($approvedEmployee)->esign)
				<img src="{{ Storage::url('employees/') }}{{ $approvedEmployee->esign }}" style="max-width: 130px; max-height: 55px;" alt="" />
			@endif
		</td>
	</tr>
	<tr style="height: {{ $pt(50) }}">
		<td colspan="2" class="tnr c f20" style="border-top: 0;">….......................</td>
		<td colspan="2" class="tnr c f20" style="border-top: 0;">….......................</td>
		<td colspan="2" class="tnr c f20" style="border-top: 0;">…..........................</td>
	</tr>
</table>
