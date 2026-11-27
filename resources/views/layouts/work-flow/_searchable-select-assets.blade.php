{{-- Adds a search box to every <select class="searchable-select"> on the page (select2). --}}
@section('header')
    <link rel="stylesheet" type="text/css" href="{{ asset('app-assets/vendors/css/forms/selects/select2.min.css') }}">
@endsection

@section('header-bottom')
    <style>
        .searchable-select + .select2-container .select2-selection--single {
            height: 36px;
            border-color: #e6e6e6;
        }
        .searchable-select + .select2-container .select2-selection--single .select2-selection__rendered {
            line-height: 34px;
            font-size: .96rem;
        }
        .searchable-select + .select2-container .select2-selection--single .select2-selection__arrow {
            height: 34px;
        }
        .searchable-select-dropdown .select2-search--dropdown .select2-search__field {
            min-height: 32px;
            padding: 6px 8px;
            font-size: .95rem;
            border-radius: 6px;
            border: 1px solid #d7dfef;
        }
        .searchable-select-dropdown .select2-results__option {
            font-size: .95rem;
            padding: 7px 10px;
        }
    </style>
@endsection

@section('footer')
    <script src="{{ asset('app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
    <script>
        (function () {
            if (!window.jQuery || !jQuery.fn.select2) {
                return;
            }

            // Options with data-level are shown as a tree: indented by level, parents in bold.
            var renderOption = function (item) {
                if (!item.element || !item.element.hasAttribute('data-level')) {
                    return item.text;
                }
                var level = parseInt(item.element.getAttribute('data-level'), 10) || 0;
                var span = document.createElement('span');
                span.textContent = item.text;
                span.style.display = 'block';
                span.style.paddingLeft = (level * 18) + 'px';
                if (item.element.getAttribute('data-parent') === '1') {
                    span.style.fontWeight = '600';
                }
                return jQuery(span);
            };

            window.enhanceSearchableSelect = function (select) {
                var $select = jQuery(select);
                if ($select.hasClass('select2-hidden-accessible')) {
                    return;
                }
                $select.select2({
                    width: '100%',
                    minimumResultsForSearch: 0,
                    dropdownCssClass: 'searchable-select-dropdown',
                    templateResult: renderOption
                });
                $select.on('select2:open', function () {
                    var searchField = document.querySelector('.select2-container--open .select2-search__field');
                    if (searchField) {
                        searchField.focus();
                    }
                });
            };

            jQuery('select.searchable-select').each(function () {
                window.enhanceSearchableSelect(this);
            });
        })();
    </script>
@endsection
