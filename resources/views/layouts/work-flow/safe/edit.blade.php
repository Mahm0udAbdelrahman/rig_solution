@extends('layouts.app')

@include('layouts.work-flow._searchable-select-assets')

@section('content')
<section class="users-list-wrapper">
		<div class="card">
				<div class="card-content">
						<div class="card-body">
								<form method="POST" action="{{ route('safe.update', $safe->id) }}">
										@csrf
										@method('PATCH')
										@if($errors->any())
												<div class="alert alert-danger">
														<strong>Please fix the following before saving:</strong>
														<ul class="mb-0 mt-50">
																@foreach($errors->all() as $error)
																		<li>{{ $error }}</li>
																@endforeach
														</ul>
												</div>
										@endif

										<div class="row">
												<div class="col-md-4 col-12">
														<div class="form-group">
																<label>Safe Name</label>
																<input type="text" name="safe_name" class="form-control" value="{{ old('safe_name', $safe->safe_name) }}" required>
														</div>
												</div>
												<div class="col-md-4 col-12">
														<div class="form-group">
																<label>Custodian (Optional)</label>
																<input type="text" name="custodian" class="form-control" value="{{ old('custodian', $safe->custodian) }}">
														</div>
												</div>
												<div class="col-md-4 col-12">
														<div class="form-group">
																<label>Location (Optional)</label>
																<input type="text" name="location" class="form-control" value="{{ old('location', $safe->location) }}">
														</div>
												</div>
										</div>

										<div class="row">
												<div class="col-md-3 col-12">
														<div class="form-group">
																<label>Currency</label>
																<input type="text" name="currency" class="form-control" value="{{ old('currency', $safe->currency ?: 'USD') }}" required>
														</div>
												</div>
												<div class="col-md-3 col-12">
														<div class="form-group">
																<label>Safe Chart Account</label>
																<select class="form-control searchable-select" name="chart_account_id">
																		<option value="">Select account</option>
																		@foreach(($chart_account_options ?? []) as $accountId => $accountLabel)
																				<option value="{{ $accountId }}" {{ (string)old('chart_account_id', $safe->chart_account_id) === (string)$accountId ? 'selected' : '' }}>
																						{{ $accountLabel }}
																				</option>
																		@endforeach
																</select>
																<small class="text-muted">Used for automatic accountant entries from approved safe transactions.</small>
														</div>
												</div>
												<div class="col-md-3 col-12">
														<div class="form-group">
																<label>Opening Balance</label>
																<input type="number" step="0.01" name="opening_balance" class="form-control" value="{{ old('opening_balance', number_format((float)$safe->opening_balance, 2, '.', '')) }}" required>
														</div>
												</div>
												<div class="col-md-3 col-12">
														<div class="form-group">
																<label>Opening Date</label>
																<input type="date" name="opening_date" class="form-control" value="{{ old('opening_date', $opening_date ?: '') }}">
														</div>
												</div>
										</div>

										<div class="row">
												<div class="col-12">
														<div class="form-group">
																<label>Note</label>
																<textarea class="form-control" name="note" rows="4">{{ old('note', $safe->note) }}</textarea>
														</div>
												</div>
										</div>

										<div class="row">
												<div class="col-12">
														<div class="form-group mb-0">
																<div class="custom-control custom-checkbox">
																		<input type="checkbox" class="custom-control-input" id="is-active" name="is_active" value="1" {{ (string)old('is_active', (int)$safe->is_active) === '1' ? 'checked' : '' }}>
																		<label class="custom-control-label" for="is-active">Active safe</label>
																</div>
														</div>
												</div>
										</div>

										<div class="d-flex">
												<button type="submit" class="btn btn-primary mr-1">Update Safe</button>
												<a href="{{ route('safe.show', $safe->id) }}" class="btn btn-light border">Back</a>
										</div>
								</form>
						</div>
				</div>
		</div>
</section>
@endsection
