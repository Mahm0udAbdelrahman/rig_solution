{{-- Office address and page number under a second certificate page (the first page gets them from paper-v2) --}}
@php
	$footerAddress = \App\Models\GeneralInfo\FooterAddress::getFooterAddress();
@endphp
<div class="row mt-1 text-center" style="font-size: 8.5px; font-weight: 700; color: #000; justify-content: center; width: 100%;">
	<div class="col-12 text-center">
		<p class="mb-0" style="white-space: nowrap; font-size: 8.5px; font-weight: 700;">
			{!! $footerAddress->getPartsHtml() !!}
		</p>
		<p class="mb-0" style="font-size: 11px; font-weight: 600;">Page {{ $page ?? '2 of 2' }}</p>
	</div>
</div>
