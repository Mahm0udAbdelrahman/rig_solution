@extends('layouts.app')

@include('layouts.styles.forms')

@section('content')
<section id="validation">
	<div class="card">
		<div class="card-body">
			{!! Form::model($model, ['route' => ['inspectionLogo.update', $model->id], 'method' => 'PUT', 'enctype' => 'multipart/form-data']) !!}
			{{ csrf_field() }}
			<div class="row m-2">
				<!-- <h3>{{$page_name}}</h3> -->
				<fieldset>
					<div class="col-12">

						<div class="form-group">
							{!! Form::label('name', 'Name') !!}
							{!! Form::text('name', null, ['class' => 'form-control', 'required']) !!}
						</div>

						@include('layouts.organization.inspectionLogo.logos', ['logos' => $model->editableLogos()])

						<div class="form-group">
							{!! Form::label('related_inspections', 'Related Inspections') !!}
							<p>Tick the reports that use this header logo. Every report is listed; a report marked
								"(now: ...)" uses another header logo and moves to this one when ticked (a report has one header logo).
								Reports that are not ticked on any header logo use the default logo.</p>
							<div class="row mt-2">
								@foreach($inspectionModels as $inspectionType => $list)
								<div class="form-check col-4">
									<h3>{{ $inspectionType }}</h3>
									@foreach($list as $value => $label)
									<div class="row">
										<div class="col-12 custom-control custom-checkbox">
											<input class="form-check-input" type="checkbox" name="related_inspections[]"
												value="{{ $value }}" id="related_inspections_{{ $value }}"
												{{ in_array($value, $model->related_inspections) ? 'checked' : '' }}>
											<label class="form-check-label" for="related_inspections_{{ $value }}">
												{{ $label }}
											</label>
										</div>
									</div>
									@endforeach
								</div>
								@endforeach
							</div>
						</div>

						<div class="form-group">
						{!! Form::submit('Update', ['class' => 'btn btn-primary']) !!}
					</div>
					</div>
				</fieldset>

			</div>
			{!! Form::close() !!}
		</div>
	</div>
</section>
@endsection

@extends('layouts.scripts.forms')

