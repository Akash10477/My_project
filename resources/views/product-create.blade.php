@extends('layouts.admin')
@section('title', 'New Product')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">New Product</h1>
        <a href="/products" class="btn btn-outline-secondary">&larr; Back to Products</a>
    </div>

    <div id="message"></div>

    <div class="card" style="max-width: 600px;">
        <div class="card-body">
            <form id="product-form" enctype="multipart/form-data">

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Cotton Shirt">
                </div>

                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category_id" id="category" class="form-select">
                        <option value="">-- Select a category --</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @if ($categories->isEmpty())
                        <div class="form-text text-danger">
                            No categories yet. <a href="/categories">Create one first</a>.
                        </div>
                    @endif
                </div>

                
                <div id="dynamic-fields"></div>

                <div class="mb-3">
                    <label class="form-label">Price (Tk)</label>
                    <input type="number" name="price" class="form-control" placeholder="e.g. 850">
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity in stock</label>
                    <input type="number" name="quantity" class="form-control" placeholder="e.g. 20" min="0">
                </div>

                <div class="mb-4">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button type="submit" id="save-btn" class="btn btn-primary">Save Product</button>
                <a href="/products" class="btn btn-light">Cancel</a>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const token          = document.querySelector('meta[name="csrf-token"]').content;
    const form           = document.getElementById('product-form');
    const categorySelect = document.getElementById('category');
    const dynamicBox     = document.getElementById('dynamic-fields');
    const message        = document.getElementById('message');
    const saveBtn        = document.getElementById('save-btn');

    function showErrors(list) {
        message.innerHTML = '<div class="alert alert-danger"><ul class="mb-0"></ul></div>';
        const ul = message.querySelector('ul');

        list.forEach(function (text) {
            const li = document.createElement('li');
            li.textContent = text;
            ul.appendChild(li);
        });

        window.scrollTo(0, 0);
    }

    function buildField(f) {
        const wrap = document.createElement('div');
        wrap.className = 'mb-3';

        const label = document.createElement('label');
        label.className = 'form-label';
        label.textContent = f.name + (f.is_required ? ' *' : '');
        wrap.appendChild(label);

        let input;

        if (f.type === 'select') {
            input = document.createElement('select');
            input.className = 'form-select';

            const blank = document.createElement('option');
            blank.value = '';
            blank.textContent = '-- Select --';
            input.appendChild(blank);

            (f.options || []).forEach(function (o) {
                const opt = document.createElement('option');
                opt.value = o;
                opt.textContent = o;
                input.appendChild(opt);
            });
        } else {
            input = document.createElement('input');
            input.className = 'form-control';
            input.type = (f.type === 'number') ? 'number' : 'text';
            if (f.type === 'number') { input.step = 'any'; }
        }

        input.name = 'specs[' + f.id + ']';
        wrap.appendChild(input);

        return wrap;
    }

    categorySelect.addEventListener('change', function () {
        const chosen = categorySelect.value;
        dynamicBox.innerHTML = '';

        if (!chosen) { return; }

        dynamicBox.innerHTML = '<p class="text-muted">Loading fields...</p>';

        fetch('/categories/' + chosen + '/fields', {
            headers: { 'Accept': 'application/json' }
        })
        .then(function (res) { return res.json(); })
        .then(function (fields) {
        
            if (categorySelect.value !== chosen) { return; }

            dynamicBox.innerHTML = '';

            if (fields.length === 0) {
                dynamicBox.innerHTML =
                    '<p class="text-muted">This category has no extra fields yet.</p>';
                return;
            }

            fields.forEach(function (f) {
                dynamicBox.appendChild(buildField(f));
            });
        })
        .catch(function () {
            dynamicBox.innerHTML =
                '<p class="text-danger">Could not load the fields. Please try again.</p>';
        });
    });

  
    form.addEventListener('submit', function (e) {
        e.preventDefault();
        message.innerHTML = '';

        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';

        fetch('/products', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': token
            },
            body: new FormData(form)
        })
        .then(function (res) {
            return res.json().then(function (json) {
                if (!res.ok) {
                    throw json.errors ? Object.values(json.errors).flat() : ['Something went wrong.'];
                }
                return json;
            });
        })
        .then(function (json) {
            window.location.href = json.redirect;
        })
        .catch(function (errors) {
            showErrors(Array.isArray(errors) ? errors : ['Something went wrong. Please try again.']);
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save Product';
        });
    });
</script>
@endpush