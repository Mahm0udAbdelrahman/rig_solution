{{-- Header logos of the form: any number, in print order. $logos = [['id', 'path', 'drop'], ...] --}}
@php
	$LogoModel = \App\Models\GeneralInfo\InspectionLogo::class;
@endphp
<style>
	.logo-row { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; padding: 10px; margin-bottom: 8px; border: 1px solid #d9d9d9; border-radius: 4px; }
	.logo-row .logo-pic { width: 150px; height: 80px; object-fit: contain; }
	.logo-row .logo-pic[src=""] { visibility: hidden; }
	.logo-row .logo-no { font-weight: 700; min-width: 20px; }
	.logo-row input[type=file] { width: 260px; }
	.logo-row input[type=number] { width: 90px; }
</style>
<div class="form-group" id="header-logos">
	<label>Logos</label>
	<p class="mb-50">Add as many logos as you need, or none. They print from left to right in this order on every report ticked below.</p>
	@foreach($errors->all() as $error)
		<div class="alert alert-danger mb-50">{{ $error }}</div>
	@endforeach
	<div class="logo-rows">
		@foreach($logos as $i => $logo)
			@include('layouts.organization.inspectionLogo.logo_row', ['key' => 'c' . $i, 'id' => $logo['id'], 'builtIn' => '', 'url' => $LogoModel::withFile($logo)['url'], 'drop' => $logo['drop']])
		@endforeach
	</div>
	<p class="no-logos text-muted">No logo: these reports print without one.</p>
	<button type="button" class="btn btn-sm btn-primary" data-add=""><i class="la la-plus"></i> Upload a logo</button>
	@foreach($LogoModel::BUILT_IN as $builtInKey => [$label, $path])
		<button type="button" class="btn btn-sm btn-outline-primary" data-add="{{ $builtInKey }}" data-url="{{ asset($path) }}"><i class="la la-plus"></i> {{ $label }}</button>
	@endforeach
	<template>@include('layouts.organization.inspectionLogo.logo_row', ['key' => '__KEY__', 'id' => '', 'builtIn' => '', 'url' => '', 'drop' => 0])</template>
</div>
<script>
	(function () {
		var box = document.getElementById('header-logos');
		var rows = box.querySelector('.logo-rows');
		var next = 0;

		function refresh() {
			Array.prototype.forEach.call(rows.children, function (row, i) {
				row.querySelector('.logo-no').textContent = i + 1;
				row.querySelector('[data-move="-1"]').disabled = i === 0;
				row.querySelector('[data-move="1"]').disabled = i === rows.children.length - 1;
			});
			box.querySelector('.no-logos').style.display = rows.children.length ? 'none' : '';
		}

		box.addEventListener('click', function (event) {
			var button = event.target.closest('button');
			if (!button) return;
			var row = button.closest('.logo-row');
			if (button.hasAttribute('data-add')) {
				rows.insertAdjacentHTML('beforeend', box.querySelector('template').innerHTML.replace(/__KEY__/g, 'n' + next++));
				row = rows.lastElementChild;
				row.querySelector('.logo-built-in').value = button.dataset.add;
				row.querySelector('.logo-pic').setAttribute('src', button.dataset.url || '');
				row.querySelector('.logo-drop').value = rows.children.length > 1 ? {{ $LogoModel::NEXT_LOGO_DROP }} : 0;
			} else if (button.hasAttribute('data-remove')) {
				row.remove();
			} else if (button.dataset.move === '-1' && row.previousElementSibling) {
				rows.insertBefore(row, row.previousElementSibling);
			} else if (button.dataset.move === '1' && row.nextElementSibling) {
				rows.insertBefore(row.nextElementSibling, row);
			}
			refresh();
		});

		box.addEventListener('change', function (event) {
			if (event.target.type !== 'file' || !event.target.files[0]) return;
			event.target.closest('.logo-row').querySelector('.logo-pic').src = URL.createObjectURL(event.target.files[0]);
		});

		refresh();
	})();
</script>
