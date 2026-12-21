{{-- Header logos of this one certificate (not every certificate is accredited): the choice of General Info > Header Logos
     for this report type, or one / both logos in either order. Included by every calibration form. --}}
@php
	$logoChoices = ['' => 'As set in Header Logos for this report'] + \App\Models\GeneralInfo\InspectionLogo::CERTIFICATE_LOGOS;
@endphp
<div class="row mt-1">
	<div class="col-12 col-sm-6">
		<div class="form-group mb-0">
			{{ Form::label('certificate_logos', 'Header logos on this certificate') }}
			{{ Form::select('certificate_logos', $logoChoices, null, ['class' => 'form-control']) }}
			<small class="text-muted">e.g. our logo only for a certificate that is not accredited.</small>
		</div>
	</div>
</div>
