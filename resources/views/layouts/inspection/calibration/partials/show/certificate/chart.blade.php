{{-- Pressure chart of the test certificates (the merged picture area under the results table), only when uploaded --}}
@if(!empty($model->test_chart) && Storage::disk('public')->exists($model->test_chart))
	<table class="blk">
		{!! \App\Support\CalibrationCertificate::colgroup() !!}
		<tr><td colspan="11" class="c" style="padding: 6px;"><img src="{{ Storage::url($model->test_chart) }}" alt="Pressure chart" style="max-width: 100%; max-height: 330px;"></td></tr>
	</table>
@endif
