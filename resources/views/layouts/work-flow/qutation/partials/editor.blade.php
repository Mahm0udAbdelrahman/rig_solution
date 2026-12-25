{{-- Services, terms and payment terms of a quotation: tables, rows and codes can be added, moved and removed.
     Used by the quotation form and by General Info > Quotation Standards. $content: items, terms, payments --}}
<div id="qe">
    <div class="card">
        <div class="card-body">
            <h4 class="mb-0">Services</h4>
            <p class="text-muted mb-1">A removed table or row is not printed. Codes follow the order of the tables until you type your own.</p>
            <div data-qe="tables"></div>
            <button type="button" class="btn btn-info" data-act="add-table"><i class="ft-plus"></i> Add service table</button>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="mb-1">Terms &amp; Conditions</h4>
            <div data-qe="terms"></div>
            <button type="button" class="btn btn-info" data-act="add-terms"><i class="ft-plus"></i> Add terms heading</button>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <h4 class="mb-1">Payment Terms &amp; Conditions</h4>
            <div data-qe="payments"></div>
        </div>
    </div>
</div>

<style>
    #qe .qe-block { border: 1px solid #cfd3e6; border-radius: 4px; margin-bottom: 1rem; }
    #qe .qe-head { display: flex; align-items: center; gap: 6px; background: #eef0f8; padding: 8px; }
    #qe .qe-head input { font-weight: 600; }
    #qe .qe-no { min-width: 34px; font-weight: 700; color: #333399; }
    #qe .qe-row { display: flex; align-items: flex-start; gap: 6px; padding: 6px 8px; border-top: 1px solid #eceef6; }
    #qe .qe-row > * { flex: 0 0 auto; }
    #qe .qe-labels { padding: 4px 8px 0; border: 0; font-size: 12px; font-weight: 600; color: #6b6f82; }
    #qe .qe-code { width: 72px; text-align: center; padding: .5rem .25rem; }
    #qe .qe-text { flex: 1 1 260px; min-width: 0; min-height: 40px; }
    #qe .qe-qty { width: 78px; } #qe .qe-price { width: 110px; } #qe .qe-unit { width: 130px; } #qe .qe-total { width: 120px; }
    #qe .qe-tools { display: flex; gap: 3px; } #qe .qe-tools .btn { padding: .45rem .5rem; }
    #qe .qe-row .qe-tools { width: 102px; }
    #qe .qe-foot { padding: 8px; }
    #qe .is-missing { border-color: #ff4961; }
    @media (max-width: 991px) { #qe .qe-row { flex-wrap: wrap; } #qe .qe-text { flex-basis: 100%; } #qe .qe-labels { display: none; } }
</style>

@push('bottom-child-scripts')
<script>
window.QuotationEditor = (function () {
    var root = document.getElementById('qe');
    var units = @json(\App\Support\QuotationContent::UNITS);
    var dirty = false;
    var area = function (name) { return root.querySelector('[data-qe="' + name + '"]'); };

    function make(tag, attributes, parent) {
        var element = document.createElement(tag);
        Object.keys(attributes || {}).forEach(function (key) {
            if (key === 'text') { element.textContent = attributes.text; }
            else if (key === 'value') { element.value = attributes.value === null || attributes.value === undefined ? '' : attributes.value; }
            else { element.setAttribute(key, attributes[key]); }
        });
        if (parent) { parent.appendChild(element); }
        return element;
    }

    function tools(parent, what) {
        var box = make('div', { 'class': 'qe-tools' }, parent);
        [['up', 'ft-arrow-up', 'btn-light', 'Move up'], ['down', 'ft-arrow-down', 'btn-light', 'Move down'], ['remove', 'ft-x', 'btn-danger', 'Remove']].forEach(function (tool) {
            var button = make('button', { type: 'button', 'class': 'btn btn-sm ' + tool[2], 'data-act': tool[0], 'data-what': what, title: tool[3], 'aria-label': tool[3] }, box);
            make('i', { 'class': tool[1] }, button);
        });
    }

    function grow(text) { text.style.height = 'auto'; if (text.scrollHeight) { text.style.height = (text.scrollHeight + 2) + 'px'; } }

    function textArea(row, key, value, placeholder) {
        return make('textarea', { 'class': 'form-control qe-text', rows: 1, 'data-key': key, placeholder: placeholder, 'aria-label': placeholder, value: value }, row);
    }

    function serviceRow(rows, data) {
        var row = make('div', { 'class': 'qe-row', 'data-row': '' }, rows);
        make('input', { type: 'text', 'class': 'form-control qe-code', 'data-key': 'icode', 'aria-label': 'Service code', value: data.icode }, row);
        textArea(row, 'idesc', data.idesc, 'Service description');
        make('input', { type: 'number', min: 0, step: 'any', 'class': 'form-control qe-qty', 'data-key': 'pquantity', 'aria-label': 'Quantity', value: data.pquantity }, row);
        make('input', { type: 'number', min: 0, step: 'any', 'class': 'form-control qe-price', 'data-key': 'price', 'aria-label': 'Price', value: data.price }, row);
        var select = make('select', { 'class': 'form-control qe-unit', 'data-key': 'iper', 'aria-label': 'Unit' }, row);
        make('option', { value: 'null', text: 'Unit' }, select);
        var unit = data.iper || 'null';
        (unit === 'null' || units.indexOf(unit) >= 0 ? units : units.concat(unit)).forEach(function (name) {
            make('option', { value: name, text: name.replace(/(^|\s)\S/g, function (c) { return c.toUpperCase(); }) }, select);
        });
        select.value = unit;
        make('input', { type: 'number', min: 0, step: 'any', 'class': 'form-control qe-total', 'data-key': 'pamount', 'aria-label': 'Total price', value: data.pamount }, row);
        tools(row, 'row');
        return row;
    }

    function textRow(rows, data, keys, placeholder) {
        var row = make('div', { 'class': 'qe-row', 'data-row': '' }, rows);
        make('input', { type: 'text', 'class': 'form-control qe-code', 'data-key': keys[0], 'aria-label': 'Number', value: data[keys[0]] }, row);
        textArea(row, keys[1], data[keys[1]], placeholder);
        tools(row, 'row');
        return row;
    }

    function block(kind, title) {
        var holder = make('div', { 'class': 'qe-block', 'data-block': kind }, area(kind));
        if (kind !== 'payments') {
            var head = make('div', { 'class': 'qe-head' }, holder);
            if (kind === 'tables') { make('span', { 'class': 'qe-no' }, head); }
            make('input', { type: 'text', 'class': 'form-control', 'data-title': '', value: title, placeholder: kind === 'tables' ? 'Table title, e.g. Drill pipe inspection' : 'Heading, e.g. 1.0 Memorandum', 'aria-label': kind === 'tables' ? 'Table title' : 'Heading' }, head);
            tools(head, 'block');
        }
        if (kind === 'tables') {
            var labels = make('div', { 'class': 'qe-row qe-labels' }, holder);
            [['qe-code', 'Code'], ['qe-text', 'Description'], ['qe-qty', 'QTY'], ['qe-price', 'Price'], ['qe-unit', 'Unit'], ['qe-total', 'Total price'], ['qe-tools', '']].forEach(function (label) {
                make('span', { 'class': label[0], text: label[1], style: 'min-height:0' }, labels);
            });
        }
        make('div', { 'data-rows': '' }, holder);
        var foot = make('div', { 'class': 'qe-foot' }, holder);
        var add = make('button', { type: 'button', 'class': 'btn btn-sm btn-info', 'data-act': 'add-row' }, foot);
        make('i', { 'class': 'ft-plus' }, add);
        add.appendChild(document.createTextNode(kind === 'tables' ? ' Add service' : ' Add line'));
        return holder;
    }

    function addRow(holder, data) {
        var rows = holder.querySelector('[data-rows]');
        if (holder.dataset.block === 'tables') { return serviceRow(rows, data || { pquantity: 1 }); }
        if (holder.dataset.block === 'terms') { return textRow(rows, data || {}, ['conditionname', 'conditiondesc'], 'Condition'); }
        return textRow(rows, data || {}, ['methodname', 'methoddesc'], 'Payment condition');
    }

    var rowsOf = function (holder) { return Array.prototype.slice.call(holder.querySelectorAll('[data-row]')); };
    var blocksOf = function (kind) { return Array.prototype.slice.call(area(kind).children); };

    // the number each row would have by its place; null when the rows are not numbered
    function numbers(holder) {
        var rows = rowsOf(holder);
        if (holder.dataset.block === 'tables') {
            var table = blocksOf('tables').indexOf(holder) + 1;
            return rows.map(function (row, i) { return table + '.' + (i + 1); });
        }
        var first = rows.map(function (row) { return row.querySelector('.qe-code').value.trim(); }).find(function (no) { return /\d$/.test(no); });
        if (!first) { return rows.map(function () { return null; }); }
        var prefix = first.replace(/\d+$/, ''), place = 0;
        return rows.map(function (row) {
            // a line without a number (an introduction) stays without one
            if (row.querySelector('.qe-code').value.trim() === '' && !row.hasAttribute('data-new')) { return null; }
            return prefix + (++place);
        });
    }

    // rows, or whole tables, change places: codes that followed the order keep following it, typed codes stay
    function rearrange(change) {
        var follows = new Map();
        root.querySelectorAll('[data-block]').forEach(function (holder) {
            var expected = numbers(holder);
            rowsOf(holder).forEach(function (row, i) { follows.set(row, row.querySelector('.qe-code').value.trim() === expected[i]); });
        });
        change();
        root.querySelectorAll('[data-block]').forEach(function (holder) {
            var expected = numbers(holder);
            rowsOf(holder).forEach(function (row, i) {
                var isNew = row.hasAttribute('data-new');
                if (expected[i] !== null && (isNew || follows.get(row))) { row.querySelector('.qe-code').value = expected[i]; }
                if (isNew && expected[i] === null && holder.dataset.block !== 'tables' && rowsOf(holder).length === 1) { row.querySelector('.qe-code').value = '1'; }
                row.removeAttribute('data-new');
            });
        });
        tableNumbers();
        dirty = true;
    }

    function tableNumbers() {
        blocksOf('tables').forEach(function (holder, i) { holder.querySelector('.qe-no').textContent = (i + 1) + '.0'; });
    }

    function group(rows) {
        var groups = [];
        (rows || []).forEach(function (row) {
            var title = row.section || '';
            if (!groups.length || groups[groups.length - 1].title !== title) { groups.push({ title: title, rows: [] }); }
            groups[groups.length - 1].rows.push(row);
        });
        return groups;
    }

    function load(content) {
        ['tables', 'terms', 'payments'].forEach(function (kind) { area(kind).innerHTML = ''; });
        [['tables', content.items], ['terms', content.terms]].forEach(function (part) {
            group(part[1]).forEach(function (g) {
                var holder = block(part[0], g.title);
                g.rows.forEach(function (row) { addRow(holder, row); });
            });
        });
        var payments = block('payments');
        (content.payments || []).forEach(function (row) { addRow(payments, row); });
        tableNumbers();
        root.querySelectorAll('textarea').forEach(grow);
        dirty = false;
    }

    function collect(kind) {
        var list = [];
        blocksOf(kind).forEach(function (holder) {
            var title = holder.querySelector('[data-title]');
            rowsOf(holder).forEach(function (row) {
                var data = {};
                row.querySelectorAll('[data-key]').forEach(function (field) { data[field.dataset.key] = field.value.trim(); });
                if (title && title.value.trim() !== '') { data.section = title.value.trim(); }
                list.push(data);
            });
        });
        return list;
    }

    // rows that have a price but no description, and two neighbour tables with the same title (they would print as one)
    function problem() {
        var message = null;
        root.querySelectorAll('.is-missing').forEach(function (field) { field.classList.remove('is-missing'); });
        blocksOf('tables').forEach(function (holder, i, all) {
            var title = holder.querySelector('[data-title]');
            var previous = i ? all[i - 1].querySelector('[data-title]').value.trim() : null;
            if (rowsOf(holder).length && (title.value.trim() === '' ? all.length > 1 : title.value.trim() === previous)) {
                title.classList.add('is-missing');
                message = message || (title.value.trim() === '' ? 'Give every service table a title.' : 'Two service tables one after the other have the same title.');
            }
            rowsOf(holder).forEach(function (row) {
                var description = row.querySelector('[data-key="idesc"]');
                if (description.value.trim() === '' && row.querySelector('[data-key="price"]').value !== '') {
                    description.classList.add('is-missing');
                    message = message || 'A service with a price has no description.';
                }
            });
        });
        if (message) { root.querySelector('.is-missing').scrollIntoView({ block: 'center' }); }
        return message;
    }

    root.addEventListener('click', function (event) {
        var button = event.target.closest('[data-act]');
        if (!button) { return; }
        var act = button.dataset.act;
        var holder = button.closest('[data-block]');
        var focus = null;
        if (act === 'add-table' || act === 'add-terms') {
            rearrange(function () {
                holder = block(act === 'add-table' ? 'tables' : 'terms', '');
                addRow(holder).setAttribute('data-new', '');
            });
            focus = holder.querySelector('[data-title]');
        } else if (act === 'add-row') {
            rearrange(function () {
                var row = addRow(holder);
                row.setAttribute('data-new', '');
                focus = row.querySelector('textarea');
            });
        } else {
            var target = button.dataset.what === 'row' ? button.closest('[data-row]') : holder;
            if (act === 'remove') {
                if (button.dataset.what === 'block' && rowsOf(target).length && !confirm('Remove this ' + (target.dataset.block === 'tables' ? 'table and its services' : 'heading and its lines') + '?')) { return; }
                rearrange(function () { target.remove(); });
            } else {
                var other = act === 'up' ? target.previousElementSibling : target.nextElementSibling;
                if (other) { rearrange(function () { target.parentNode.insertBefore(act === 'up' ? target : other, act === 'up' ? other : target); }); }
            }
        }
        if (focus) { focus.focus(); }
    });

    root.addEventListener('input', function (event) {
        dirty = true;
        event.target.classList.remove('is-missing');
        if (event.target.tagName === 'TEXTAREA') { grow(event.target); }
        if (event.target.matches('.qe-qty, .qe-price')) {
            var row = event.target.closest('[data-row]');
            var quantity = row.querySelector('.qe-qty').value, price = row.querySelector('.qe-price').value;
            row.querySelector('.qe-total').value = quantity !== '' && price !== '' ? (quantity * price).toFixed(2) : '';
        }
    });

    return {
        load: load,
        problem: problem,
        isDirty: function () { return dirty; },
        hasPrices: function () { return Array.prototype.some.call(root.querySelectorAll('.qe-price, .qe-total'), function (field) { return field.value !== ''; }); },
        clearPrices: function () { root.querySelectorAll('.qe-price, .qe-total').forEach(function (field) { field.value = ''; }); },
        // as text: a long quotation has more fields than PHP accepts in one form
        appendTo: function (data) {
            data.append('items', JSON.stringify(collect('tables')));
            data.append('terms', JSON.stringify(collect('terms')));
            data.append('payments', JSON.stringify(collect('payments')));
        }
    };
})();
</script>
@endpush
