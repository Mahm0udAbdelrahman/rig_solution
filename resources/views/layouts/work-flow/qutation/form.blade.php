@extends('layouts.app')

@include('layouts.styles.forms')

@php
    $kinds = \App\Support\QuotationContent::KINDS;
    $kind = $qutation ? $qutation->kind : 'inspection';
    $currency = $qutation->type ?? 'USD';
    $content = $qutation
        ? [
            'items' => \App\Support\QuotationContent::decode($qutation->items),
            'terms' => \App\Support\QuotationContent::decode($qutation->terms),
            'payments' => \App\Support\QuotationContent::decode($qutation->payment_method),
        ]
        : $templates[$kind];
@endphp

@section('content')
    <section id="quotation">
        <form id="quotation-form" novalidate>
            @if($qutation)
                @method('PUT')
            @endif
            <input type="hidden" name="csd" value="{{ $job_request_id }}">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="q-jcf">JCF Number</label>
                            <input type="text" id="q-jcf" class="form-control" value="{{ $job_request_code }}" readonly>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="q-kind">Quotation form</label>
                            <select id="q-kind" name="kind" class="form-control">
                                @if(!$kind)
                                    <option value="" selected>As it was (old form number)</option>
                                @endif
                                @foreach($kinds as $value => $label)
                                    <option value="{{ $value }}" @selected($kind === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="q-currency">Currency</label>
                            <select id="q-currency" name="type" class="form-control">
                                @foreach(['USD', 'EGP'] as $value)
                                    <option value="{{ $value }}" @selected($currency === $value)>{{ $value }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 form-group">
                            <label for="q-subject">Subject</label>
                            <input type="text" id="q-subject" name="subject" class="form-control" data-required="Subject" value="{{ $qutation->subject ?? '' }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="q-date">Date</label>
                            <input type="text" id="q-date" name="creation_date" class="form-control dp-date-range-from" data-required="Date" autocomplete="off" value="{{ $qutation ? $qutation->creation_date : now()->format('d-m-Y') }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="q-validity">Validity</label>
                            <input type="text" id="q-validity" name="validity" class="form-control dp-date-range-from" autocomplete="off" value="{{ $qutation ? $qutation->validity : now()->addDays(7)->format('d-m-Y') }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="q-delivery">Delivery Promise</label>
                            <input type="text" id="q-delivery" name="deliverydate" class="form-control" maxlength="191" placeholder="A date or text, e.g. 48 hours after approval" data-required="Delivery Promise" autocomplete="off" value="{{ $job_request_delivery_promise ?? '' }}">
                        </div>
                        <div class="col-md-3 form-group">
                            <label for="q-location">Delivery Location</label>
                            <input type="text" id="q-location" name="deliverylocation" class="form-control" data-required="Delivery Location" value="{{ $qutation->location ?? $job_request_deploc }}">
                        </div>
                    </div>
                </div>
            </div>

            @include('layouts.work-flow.qutation.partials.editor')

            <div class="card">
                <div class="card-body text-right">
                    <button type="button" class="btn btn-primary btn-lg" id="q-save"><i class="la la-check-square-o"></i> Save</button>
                </div>
            </div>
        </form>
    </section>
@endsection

@extends('layouts.scripts.forms')

@push('bottom-child-scripts')
<script>
(function () {
    var templates = @json($templates);
    var editor = window.QuotationEditor;
    var form = document.getElementById('quotation-form');
    var kind = document.getElementById('q-kind');
    var currency = document.getElementById('q-currency');
    var isNew = @json(!$qutation);
    var chosen = { kind: kind.value, currency: currency.value };

    editor.load(@json($content));

    // a new quotation starts with the standard services and terms of its form
    kind.addEventListener('change', function () {
        if (isNew) {
            if (editor.isDirty() && !confirm('Replace the services and terms below with the standard ones of the ' + kind.options[kind.selectedIndex].text + ' form?')) {
                kind.value = chosen.kind;
                return;
            }
            editor.load(templates[kind.value]);
        }
        chosen.kind = kind.value;
    });

    currency.addEventListener('change', function () {
        if (editor.hasPrices()) {
            if (!confirm('Change the currency to ' + currency.value + ' and clear the prices typed in ' + chosen.currency + '?')) {
                currency.value = chosen.currency;
                return;
            }
            editor.clearPrices();
        }
        chosen.currency = currency.value;
    });

    form.addEventListener('submit', function (event) { event.preventDefault(); });

    // not a submit button: the page locks those until a request ends, and a warning below sends none
    document.getElementById('q-save').addEventListener('click', function () {
        var problem = null;
        form.querySelectorAll('[data-required]').forEach(function (field) {
            var missing = field.value.trim() === '';
            field.classList.toggle('is-invalid', missing);
            if (missing && !problem) { problem = field.dataset.required + ' is required.'; field.scrollIntoView({ block: 'center' }); }
        });
        problem = problem || editor.problem();
        if (problem) {
            toastr.warning(problem, '', { positionClass: 'toast-top-right', timeOut: 6000 });
            return;
        }

        var data = new FormData(form);
        editor.appendTo(data);
        var save = document.getElementById('q-save');
        save.disabled = true;
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            url: @json($qutation ? route('qutation.update', $qutation->id) : route('qutation.store')),
            processData: false,
            contentType: false,
            cache: false,
            data: data,
            dataType: 'JSON',
            error: function (xhr) {
                save.disabled = false;
                toastr.error(window.resolveInspectionAjaxErrorMessage(xhr, 'Unable to save. Please try again.'), '', { positionClass: 'toast-top-right', timeOut: 8000 });
            },
            success: function (data) {
                toastr.info('Good Job !', data.success, { positionClass: 'toast-bottom-left', progressBar: true, timeOut: 1000 });
                setTimeout(function () { window.location.replace(@json(route('qutation.index'))); }, 1000);
            }
        });
    });
})();
</script>
@endpush
