<div class="logo-row">
	<span class="logo-no"></span>
	<img src="{{ $url }}" class="logo-pic" alt="" />
	<input type="hidden" name="logos[{{ $key }}][id]" value="{{ $id }}">
	<input type="hidden" name="logos[{{ $key }}][built_in]" value="{{ $builtIn }}" class="logo-built-in">
	<input type="file" name="logos[{{ $key }}][file]" class="form-control" accept="image/*" aria-label="Picture">
	<label class="mb-0">Move down (px)
		<input type="number" name="logos[{{ $key }}][drop]" value="{{ $drop }}" min="0" max="{{ \App\Models\GeneralInfo\InspectionLogo::MAX_DROP }}" class="form-control logo-drop">
	</label>
	<div>
		<button type="button" class="btn btn-sm btn-outline-secondary" data-move="-1" title="Print earlier" aria-label="Print earlier"><i class="la la-arrow-up"></i></button>
		<button type="button" class="btn btn-sm btn-outline-secondary" data-move="1" title="Print later" aria-label="Print later"><i class="la la-arrow-down"></i></button>
		<button type="button" class="btn btn-sm btn-danger" data-remove title="Remove this logo" aria-label="Remove this logo"><i class="la la-trash"></i></button>
	</div>
</div>
