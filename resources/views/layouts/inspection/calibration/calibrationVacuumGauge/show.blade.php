@extends('layouts.app')

@extends('layouts.styles.paper-v2')

@push('page_content')
    <style>
		.bg-dark {
			background-color: #c6d4f4 !important;
		}
		.bg-dark-2 {
			background-color: #8ea9e7 !important;
		}
    </style>
    <!----------------------------------->
		@include('layouts.inspection.calibration.partials.show.type5')
    <!----------------------------------->
    @include('layouts.scripts.approve', ['table' => 'inspection_reports', 'id' => $model->report->id, 'issueUrl' => route('calibrationVacuumGauge.issue', $model->id)])
@endpush

{{-- page 2: vacuum calibration results --}}
@section('second_paper')
	@include('layouts.inspection.calibration.partials.show.type5_vacuum')
@endsection
