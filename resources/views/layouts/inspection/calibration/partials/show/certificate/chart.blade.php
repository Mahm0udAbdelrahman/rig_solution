{{-- Pressure chart of the test certificates (the merged picture area under the results table), only when uploaded.
     The picture is made as tall as the free space left on the A4 paper allows (.donw is 1664px high), from 'maxHeight'
     (px, the smallest it gets: relief valve 150, hydrostatic test 160) up to 'fillMax' (default 460).
     Optional 'field' (default test_chart), e.g. test_chart_2 for the second page of the control valve certificate. --}}
@php $chartPath = $model->{$field ?? 'test_chart'} ?? null; @endphp
@if(!empty($chartPath) && Storage::disk('public')->exists($chartPath))
	<table class="blk">
		{!! \App\Support\CalibrationCertificate::colgroup() !!}
		<tr><td colspan="11" class="c" style="padding: 4px;"><img src="{{ Storage::url($chartPath) }}" alt="Pressure chart" class="js-cert-chart" data-min="{{ $maxHeight ?? 150 }}" data-max="{{ $fillMax ?? 460 }}" style="max-width: 100%; max-height: {{ $maxHeight ?? 150 }}px;"></td></tr>
	</table>
	@once
	<script>
		// grow each chart into the empty space at the bottom of its certificate page (never past the page)
		(function () {
			function fitCharts() {
				document.querySelectorAll('img.js-cert-chart').forEach(function (img) {
					var page = img.closest('.donw');
					var content = img.closest('.page_in');
					if (!page || !content || !img.complete || !img.naturalHeight) {
						return;
					}
					var min = parseFloat(img.dataset.min) || 150;
					var max = parseFloat(img.dataset.max) || 460;
					var current = img.getBoundingClientRect().height;
					var pageBottom = page.getBoundingClientRect().bottom - 24;
					var free = pageBottom - content.getBoundingClientRect().bottom;
					// never taller than its proportions allow at the full cell width (a small picture is scaled up)
					var fitWidth = (img.parentNode.clientWidth - 8) * img.naturalHeight / img.naturalWidth;
					var target = Math.floor(Math.max(min, Math.min(max, fitWidth, current + free)));
					img.style.maxHeight = 'none';
					img.style.height = target + 'px';
					img.style.width = 'auto';
				});
			}
			window.addEventListener('load', fitCharts);
			document.addEventListener('DOMContentLoaded', function () {
				document.querySelectorAll('img.js-cert-chart').forEach(function (img) { img.addEventListener('load', fitCharts); });
			});
		})();
	</script>
	@endonce
@endif
