{{-- Header logos of this one certificate (not every certificate is accredited): as set in General Info > Header Logos
     for this report type, or any of the logos below in the order they are ticked. Included by every calibration form
     with 'logoClass' = its model class. --}}
@php
	$logoOptions = (new $logoClass)->selectableHeaderLogos();
	$logoChoice = trim((string) old('certificate_logos', isset($model) ? data_get($model, 'certificate_logos') : ''));
	$logoIds = $logoChoice === 'none' ? [] : \App\Models\GeneralInfo\InspectionLogo::choiceIds($logoChoice);
@endphp
<div class="row mt-1" id="certificate-logos">
	<div class="col-12">
		<div class="form-group mb-0">
			<label>Header logos on this certificate</label>
			<input type="hidden" name="certificate_logos" value="{{ $logoChoice }}">
			<select class="form-control" style="max-width: 420px;" aria-label="Header logos on this certificate">
				<option value="">As set in Header Logos for this report</option>
				<option value="own" {{ $logoChoice !== '' ? 'selected' : '' }}>Choose the logos of this certificate</option>
			</select>
			<div class="own-logos mt-50" style="display: none;">
				<small class="text-muted">Tick any number of logos; they print in the order you tick them. None ticked = no logo.</small>
				<div style="display: flex; flex-wrap: wrap; gap: 12px;">
					@foreach($logoOptions as $id => $logo)
						<label style="border: 1px solid #d9d9d9; border-radius: 4px; padding: 6px; text-align: center;">
							<img src="{{ \App\Models\GeneralInfo\InspectionLogo::withFile($logo)['url'] }}" alt="" style="width: 130px; height: 70px; object-fit: contain; display: block;">
							<input type="checkbox" value="{{ $id }}"> <b class="order"></b>
						</label>
					@endforeach
				</div>
			</div>
		</div>
	</div>
</div>
<script>
	(function () {
		var box = document.getElementById('certificate-logos');
		var field = box.querySelector('input[type=hidden]');
		var select = box.querySelector('select');
		var ids = @json($logoIds);

		function refresh(save) {
			var own = select.value === 'own';
			box.querySelector('.own-logos').style.display = own ? '' : 'none';
			box.querySelectorAll('input[type=checkbox]').forEach(function (tick) {
				var place = ids.indexOf(tick.value);
				tick.checked = place !== -1;
				tick.parentNode.querySelector('.order').textContent = place === -1 ? '' : place + 1;
			});
			if (save) field.value = own ? (ids.join(',') || 'none') : '';
		}

		// delegated on the document: the form wizard moves its steps after this script has run
		document.addEventListener('change', function (event) {
			if (!box.contains(event.target)) return;
			if (event.target.type === 'checkbox') {
				ids = ids.filter(function (id) { return id !== event.target.value; });
				if (event.target.checked) ids.push(event.target.value);
			}
			refresh(true);
		});
		refresh(false);
	})();
</script>
