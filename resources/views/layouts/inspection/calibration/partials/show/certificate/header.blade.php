{{--
    Shared header of all calibration certificates (Excel rows 1-5): the logos chosen in General Info > Header Logos
    (any number, in their order; EGAC + Rig Solution by default), at the top left | title, certificate no, issue date.
    The rows are taller than the sheet's: the space of the office address line (no longer printed) goes to the logos.
    @include('layouts.inspection.calibration.partials.show.certificate.header', ['model' => $model, 'code' => $code])
    Optional 'title' (default CALIBRATION CERTIFICATE), e.g. TEST CERTIFICATE, and 'titleSize' (px, default by its length).
--}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$logos = $model->headerLogos();
	$rowPoints = 64;
	$title = $title ?? 'CALIBRATION CERTIFICATE';
	// every title fills about the same width over the certificate no.: a short one (TEST CERTIFICATE) is set bigger,
	// a long one (HYDROSTATIC TEST CERTIFICATE) smaller so it never runs out of the page
	$titleSize = $titleSize ?? min(42, round(540 / (mb_strlen($title) * 0.68), 1));
@endphp
<table>
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $cert::rowHeight($rowPoints) }}">
		<td colspan="5" rowspan="5" style="vertical-align: top; padding: 0;">
			<div class="logos {{ count($logos) === 1 ? 'single' : (count($logos) > 2 ? 'many' : '') }}">
				{{-- a logo moved down is kept short enough to stay above the client table --}}
				@foreach($logos as $logo)
					<img src="{{ $logo['url'] }}" class="{{ $logo['id'] === 'second' || ($logo['id'] !== 'first' && !$loop->first) ? 'rig' : 'first' }}" style="top: {{ $logo['drop'] }}px; max-height: {{ 212 - 2 * $logo['drop'] }}px;" alt="" />
				@endforeach
			</div>
		</td>
		<td colspan="6"></td>
	</tr>
	<tr style="height: {{ $cert::rowHeight($rowPoints) }}">
		<td colspan="6" class="aptos b c" style="font-size: {{ $titleSize }}px; line-height: 1; color: #e26714; white-space: nowrap;">{{ $title }}</td>
	</tr>
	<tr style="height: {{ $cert::rowHeight($rowPoints) }}"><td colspan="6"></td></tr>
	<tr style="height: {{ $cert::rowHeight($rowPoints) }}">
		<td colspan="2"></td>
		<td class="aptos b r f22 g15" style="color: #0070c0; border-top: 2px dashed #000; border-bottom: 3px solid #000; white-space: nowrap;">Certificate No:</td>
		<td colspan="2" class="aptos b c f22 g15" style="color: #0070c0; border-top: 2px dashed #000; border-bottom: 3px solid #000; white-space: nowrap;" data-type="code" data-id="{{ $model->id }}">{{ $code }}</td>
		<td></td>
	</tr>
	<tr style="height: {{ $cert::rowHeight($rowPoints) }}">
		<td colspan="2"></td>
		<td class="aptos b r f20" style="color: #0070c0;">Issue date:</td>
		<td colspan="2" class="aptos b c f20 pgx-dark">{{ $cert::date($model, 'issue_date') }}</td>
		<td></td>
	</tr>
</table>
