{{--
    Titled text of the calibration certificates (method, test notes, statement), line breaks kept.
    @include('layouts.inspection.calibration.partials.show.certificate.text_block', ['title' => 'Calibration Method', 'text' => $text])
    Optional 'class' for the text cell (default verdana l f16); without 'title' only the text row is shown.
--}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$lines = array_values(array_filter(array_map('rtrim', preg_split('/\r\n|\r|\n/', trim((string) $text))), fn ($line) => !in_array(trim($line), ['', '.'], true)));
@endphp
<table class="blk">
	{!! $cert::colgroup() !!}
	@if(!empty($title))
		<tr style="height: {{ $cert::rowHeight(27) }}"><td colspan="11" class="sec">{{ $title }}</td></tr>
	@endif
	<tr><td colspan="11" class="{{ $class ?? 'verdana l f16' }}" style="padding: 4px 6px; line-height: 1.35;">{!! implode('<br>', array_map('e', $lines)) !!}</td></tr>
</table>
