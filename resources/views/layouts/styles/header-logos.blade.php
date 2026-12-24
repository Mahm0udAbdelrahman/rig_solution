{{-- Header logos of a report ($model), as set in General Info > Header Logos: one fills the space, several share it side by side --}}
@php
	$headerLogos = $model->headerLogos();
@endphp
@if(count($headerLogos) === 1)
<img src="{{ $headerLogos[0]['url'] }}" class="logo-top" style="position: relative; top: {{ $headerLogos[0]['drop'] }}px;" />
@elseif($headerLogos)
<div class="logo-top" style="display: flex; align-items: center; gap: 6px;">
	@foreach($headerLogos as $logo)
	{{-- half the size of the calibration certificates' logos, so half their move down --}}
	<img src="{{ $logo['url'] }}" style="flex: 1 1 0; min-width: 0; height: calc(100% - {{ $logo['drop'] }}px); object-fit: contain; position: relative; top: {{ round($logo['drop'] / 2) }}px;" />
	@endforeach
</div>
@endif
