@extends('layouts.admin')
@section('title', $category->name . ' Fields')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h1 class="mb-0">{{ $category->name }} &mdash; Product Fields</h1>
        <a href="/categories" class="btn btn-outline-secondary">&larr; Back to Categories</a>
    </div>

    <p class="text-muted mb-1">
        <strong>Spec</strong> = one fixed value for the whole product (Brand, Material).
    </p>
    <p class="text-muted mb-4">
        <strong>Variant</strong> = the customer chooses it (Size, Color). Each combination gets its own stock and price.
    </p>

    <div id="message"></div>

    <div class="card mb-4" style="max-width: 700px;">
        <div class="card-body">
            <h5 class="mb-3">Add a field</h5>

            <div class="mb-3">
                <label class="form-label">Field name</label>
                <input type="text" id="field-name" class="form-control" placeholder="e.g. Size, RAM, Color">
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" id="field-variant" class="form-check-input">
                <label for="field-variant" class="form-check-label">
                    Customer chooses this (Variant), e.g. Size, Color
                </label>
            </div>

            <div class="mb-3">
                <label class="form-label">Type</label>
                <select id="field-type" class="form-select">
                    <option value="text">Text</option>
                    <option value="number">Number</option>
                    <option value="select">Dropdown</option>
                </select>
            </div>

            <div class="mb-3 d-none" id="options-box">
                <label class="form-label">Options</label>
                <input type="text" id="field-options" class="form-control" placeholder="e.g. S, M, L, XL">
                <div class="form-text">Separate the options with commas.</div>
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" id="field-required" class="form-check-input">
                <label for="field-required" class="form-check-label">Required</label>
            </div>

            <button id="add-btn" class="btn btn-primary">Add Field</button>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Field name</th>
                        <th>Kind</th>
                        <th>Type</th>
                        <th>Options</th>
                        <th>Required</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody id="field-body"></tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let fields = @json($fields);
    const categoryId = {{ $category->id }};
    const parentName = @json($parentName);

    const token         = document.querySelector('meta[name="csrf-token"]').content;
    const tableBody     = document.getElementById('field-body');
    const message       = document.getElementById('message');
    const nameInput     = document.getElementById('field-name');
    const typeInput     = document.getElementById('field-type');
    const optionsInput  = document.getElementById('field-options');
    const optionsBox    = document.getElementById('options-box');
    const requiredInput = document.getElementById('field-required');
    const variantInput  = document.getElementById('field-variant');

    const typeLabels = { text: 'Text', number: 'Number', select: 'Dropdown' };

    function send(method, url, data) {
        return fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: data ? JSON.stringify(data) : null
        }).then(function (res) {
            return res.json().then(function (json) {
                if (!res.ok) {
                    const text = json.errors
                        ? Object.values(json.errors)[0][0]
                        : 'Something went wrong';
                    throw new Error(text);
                }
                return json;
            });
        });
    }

    function showMessage(text, type) {
        message.innerHTML = '<div class="alert alert-' + type + '"></div>';
        message.firstChild.textContent = text;
    }

    function updateOptionsBox() {
        optionsBox.classList.toggle('d-none', typeInput.value !== 'select');
    }

    typeInput.addEventListener('change', updateOptionsBox);

 
    variantInput.addEventListener('change', function () {
        if (variantInput.checked) {
            typeInput.value = 'select';
            typeInput.disabled = true;
        } else {
            typeInput.disabled = false;
        }
        updateOptionsBox();
    });

    function render() {
        tableBody.innerHTML = '';

        if (fields.length === 0) {
            tableBody.innerHTML =
                '<tr><td colspan="6" class="text-center text-muted">No fields yet. Add the first one above.</td></tr>';
            return;
        }

        fields.forEach(function (f) {
            const tr = document.createElement('tr');
            const inherited = f.category_id !== categoryId;

            tr.innerHTML =
                '<td><span class="f-name fw-bold"></span></td>' +
                '<td class="f-kind"></td>' +
                '<td class="f-type"></td>' +
                '<td class="f-options"></td>' +
                '<td class="f-required"></td>' +
                '<td class="text-end f-action"></td>';

            const nameCell = tr.querySelector('.f-name');
            nameCell.textContent = f.name;

            if (inherited) {
                const tag = document.createElement('span');
                tag.className = 'badge bg-light text-dark border ms-2';
                tag.textContent = 'from ' + parentName;
                nameCell.parentNode.appendChild(tag);
            }

            tr.querySelector('.f-kind').innerHTML = f.is_variant
                ? '<span class="badge bg-info text-dark">Variant</span>'
                : '<span class="badge bg-secondary">Spec</span>';

            tr.querySelector('.f-type').textContent = typeLabels[f.type];

            const optionsCell = tr.querySelector('.f-options');
            if (f.type === 'select' && f.options) {
                f.options.forEach(function (o) {
                    const badge = document.createElement('span');
                    badge.className = 'badge bg-light text-dark border me-1';
                    badge.textContent = o;
                    optionsCell.appendChild(badge);
                });
            } else {
                optionsCell.textContent = '—';
            }

            tr.querySelector('.f-required').innerHTML = f.is_required
                ? '<span class="badge bg-danger">Required</span>'
                : '<span class="text-muted">Optional</span>';


            if (!inherited) {
                const btn = document.createElement('button');
                btn.className = 'btn btn-sm btn-danger';
                btn.textContent = 'Delete';
                btn.addEventListener('click', function () { deleteField(f); });
                tr.querySelector('.f-action').appendChild(btn);
            }

            tableBody.appendChild(tr);
        });
    }

    function addField() {
        send('POST', '/categories/' + categoryId + '/attributes', {
            name: nameInput.value,
            type: typeInput.value,
            options: optionsInput.value,
            is_required: requiredInput.checked,
            is_variant: variantInput.checked
        })
        .then(function (field) {
            fields.push(field);
            nameInput.value = '';
            optionsInput.value = '';
            requiredInput.checked = false;
            variantInput.checked = false;
            typeInput.disabled = false;
            updateOptionsBox();
            render();
            showMessage('Field added.', 'success');
        })
        .catch(function (err) { showMessage(err.message, 'danger'); });
    }

    function deleteField(f) {
        if (!confirm('Delete the field "' + f.name + '"?')) { return; }

        send('DELETE', '/attributes/' + f.id)
            .then(function () {
                fields = fields.filter(function (x) { return x.id !== f.id; });
                render();
                showMessage('Field deleted.', 'success');
            })
            .catch(function (err) { showMessage(err.message, 'danger'); });
    }

    document.getElementById('add-btn').addEventListener('click', addField);
    nameInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { addField(); }
    });

    render();
</script>
@endpush