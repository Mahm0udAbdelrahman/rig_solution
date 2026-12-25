@extends('layouts.app')

@include('layouts.styles.forms')

@section('content')
    <section id="quotation-standards">
        <div class="card">
            <div class="card-body">
                <p class="mb-1">A new quotation starts with these services and terms. Quotations already made do not change.</p>
                @foreach($kinds as $value => $label)
                    <a href="{{ route('quotation-standards.edit', $value) }}" class="btn {{ $value === $kind ? 'btn-primary' : 'btn-outline-primary' }}">{{ $label }} form</a>
                @endforeach
            </div>
        </div>

        @include('layouts.work-flow.qutation.partials.editor')

        <div class="card">
            <div class="card-body text-right">
                <button type="button" class="btn btn-primary btn-lg" id="qs-save"><i class="la la-check-square-o"></i> Save</button>
            </div>
        </div>
    </section>
@endsection

@extends('layouts.scripts.forms')

@push('bottom-child-scripts')
<script>
(function () {
    var editor = window.QuotationEditor;
    var save = document.getElementById('qs-save');
    var leaving = false;
    editor.load(@json($content));

    window.addEventListener('beforeunload', function (event) {
        if (editor.isDirty() && !leaving) { event.preventDefault(); event.returnValue = ''; }
    });

    save.addEventListener('click', function () {
        var problem = editor.problem();
        if (problem) {
            toastr.warning(problem, '', { positionClass: 'toast-top-right', timeOut: 6000 });
            return;
        }
        var data = new FormData();
        editor.appendTo(data);
        save.disabled = true;
        $.ajax({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
            type: 'POST',
            url: @json(route('quotation-standards.update', $kind)),
            processData: false,
            contentType: false,
            data: data,
            dataType: 'JSON',
            error: function (xhr) {
                save.disabled = false;
                toastr.error(window.resolveInspectionAjaxErrorMessage(xhr, 'Unable to save. Please try again.'), '', { positionClass: 'toast-top-right', timeOut: 8000 });
            },
            success: function (data) {
                leaving = true;
                toastr.info(data.success, '', { positionClass: 'toast-bottom-left', timeOut: 1200 });
                setTimeout(function () { window.location.reload(); }, 1200);
            }
        });
    });
})();
</script>
@endpush
