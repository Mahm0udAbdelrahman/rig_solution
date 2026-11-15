{{-- Form footer of the calibration certificates (Excel rows 66-67), from the report's Footer Values --}}
@php
	$cert = \App\Support\CalibrationCertificate::class;
	$pt = fn ($points) => $cert::rowHeight($points);
	$footer = $footer ?? $model->footer_values;
@endphp
{{-- Rows 66-67: form footer --}}
<table class="blk" style="margin-top: 8px;">
	{!! $cert::colgroup() !!}
	<tr style="height: {{ $pt(18) }}">
		<td colspan="2" class="corsiva b c f14 g25" style="color: #0a1e31; border-bottom: 1px dashed #000;">Form No.</td>
		<td colspan="2" class="tnr b c f14 g25" style="color: #0a1e31; border-bottom: 1px dashed #000;">Issue No.</td>
		<td colspan="2" class="tnr b c f14 g25" style="color: #0a1e31; border-bottom: 1px dashed #000;">Issue Date.</td>
		<td colspan="2" class="tnr b c f14 g25" style="color: #0a1e31; border-bottom: 1px dashed #000;">Revision No.</td>
		<td colspan="3" class="tnr b c f14 g25" style="color: #0a1e31; border-bottom: 1px dashed #000;">Revision Date.</td>
	</tr>
	<tr style="height: {{ $pt(18.6) }}">
		<td colspan="2" class="corsiva c f14">{{ optional($footer)->form_no }}</td>
		<td colspan="2" class="tnr c f14">{{ optional($footer)->issue_no }}</td>
		<td colspan="2" class="tnr c f14">{{ optional($footer)->issue_date }}</td>
		<td colspan="2" class="tnr c f14">{{ optional($footer)->revision_no }}</td>
		<td colspan="3" class="tnr c f14">{{ optional($footer)->revision_date }}</td>
	</tr>
</table>
