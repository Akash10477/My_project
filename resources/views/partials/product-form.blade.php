@php
    $product = $product ?? null;
    $initial = $initial ?? null;
@endphp

<div id="message"></div>

<form id="product-form">
    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Basic information</h5>

                    <div class="mb-3">
                        <label class="form-label">Product name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ $product?->name }}" placeholder="e.g. Cotton Shirt">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" id="category" class="form-select">
                            <option value="">-- Select a category --</option>
                            @foreach ($categories as $main)
                                @if ($main->children->isEmpty())
                                    <option value="{{ $main->id }}"
                                        {{ $product && $product->category_id == $main->id ? 'selected' : '' }}>
                                        {{ $main->name }}
                                    </option>
                                @else
                                    <option disabled>{{ $main->name }}</option>
                                    @foreach ($main->children as $sub)
                                        <option value="{{ $sub->id }}"
                                            {{ $product && $product->category_id == $sub->id ? 'selected' : '' }}>
                                            &nbsp;&nbsp;&nbsp;↳ {{ $sub->name }}
                                        </option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>

                        @if ($categories->isEmpty())
                            <div class="form-text text-danger">
                                No categories yet. <a href="/categories">Create one first</a>.
                            </div>
                        @elseif ($product && !$product->category_id)
                            <div class="form-text text-warning">
                                This product has no category yet. Pick one to see its fields.
                            </div>
                        @elseif ($product)
                            <div class="form-text text-warning">
                                Changing the category clears the specifications and variants below.
                            </div>
                        @else
                            <div class="form-text">Pick the most specific category.</div>
                        @endif
                    </div>

                    <div class="mb-0">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="5" class="form-control"
                                  placeholder="Write about the product...">{{ $product?->description }}</textarea>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Pricing</h5>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Regular price (Tk)</label>
                            <input type="number" name="price" min="1" class="form-control"
                                   value="{{ $product?->price }}" placeholder="e.g. 1200">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sale price (Tk)</label>
                            <input type="number" name="sale_price" min="1" class="form-control"
                                   value="{{ $product?->sale_price }}" placeholder="Optional">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">SKU</label>
                            <input type="text" name="sku" maxlength="50" class="form-control"
                                   value="{{ $product?->sku }}" placeholder="Optional">
                        </div>
                    </div>

                    <div class="form-text mt-2">
                        Leave the sale price empty if there is no discount. It must be lower than the regular price.
                    </div>

                    <div class="mt-3" id="simple-stock">
                        <label class="form-label">Stock quantity</label>
                        <input type="number" name="quantity" min="0" class="form-control" style="max-width: 200px;"
                               value="{{ $product?->quantity }}" placeholder="e.g. 20">
                    </div>
                </div>
            </div>

            <div class="card mb-4 d-none" id="spec-card">
                <div class="card-body">
                    <h5 class="mb-3">Specifications</h5>
                    <div id="spec-fields"></div>
                </div>
            </div>

            <div class="card mb-4 d-none" id="variant-card">
                <div class="card-body">
                    <h5 class="mb-1">Variants</h5>
                    <p class="text-muted">
                        Tick the options this product comes in. A row is created for every combination.
                        Leave everything unticked if the product has no variants.
                        Set the stock to 0 for a combination you do not sell.
                    </p>

                    <div id="variant-groups"></div>

                    <div id="variant-table-wrap" class="d-none">
                        <hr>

                        <div class="row g-2 align-items-end mb-3">
                            <div class="col-md-4">
                                <label class="form-label mb-1">Set price for all</label>
                                <input type="number" id="bulk-price" min="1" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label mb-1">Set stock for all</label>
                                <input type="number" id="bulk-qty" min="0" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-4 d-grid">
                                <button type="button" id="bulk-apply" class="btn btn-sm btn-outline-dark">
                                    Apply to all
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm align-middle">
                                <thead>
                                    <tr>
                                        <th>Variant</th>
                                        <th>SKU</th>
                                        <th>Price (empty = regular)</th>
                                        <th>Stock</th>
                                    </tr>
                                </thead>
                                <tbody id="variant-body"></tbody>
                            </table>
                        </div>

                        <div class="text-muted small" id="variant-summary"></div>
                    </div>
                </div>
            </div>

        </div>

        <div class="col-lg-4">

            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="mb-3">Publish</h5>

                    <label class="form-label">Status</label>
                    <select name="status" class="form-select mb-3">
                        <option value="active" {{ ($product?->status ?? 'active') === 'active' ? 'selected' : '' }}>
                            Active (visible in shop)
                        </option>
                        <option value="draft" {{ ($product?->status ?? 'active') === 'draft' ? 'selected' : '' }}>
                            Draft (hidden)
                        </option>
                    </select>

                    <button type="submit" id="save-btn" class="btn btn-primary w-100 mb-2">
                        {{ $product ? 'Update Product' : 'Save Product' }}
                    </button>
                    <a href="/products" class="btn btn-light w-100">Cancel</a>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Images</h5>
                        <span class="text-muted small" id="image-count">0 / 6</span>
                    </div>

                    <input type="file" id="image-input" class="form-control" accept="image/*" multiple>
                    <div class="form-text mb-3">First image is the cover. Max 6 images, 2MB each.</div>

                    <div id="image-preview" class="d-flex flex-wrap gap-2"></div>
                </div>
            </div>

        </div>
    </div>
</form>

@push('scripts')
<script>
    const IS_EDIT    = @json((bool) $product);
    const PRODUCT_ID = @json($product?->id);
    const INITIAL    = @json($initial);

    const token          = document.querySelector('meta[name="csrf-token"]').content;
    const form           = document.getElementById('product-form');
    const message        = document.getElementById('message');
    const saveBtn        = document.getElementById('save-btn');
    const saveLabel      = saveBtn.textContent.trim();
    const categorySelect = document.getElementById('category');

    const specCard       = document.getElementById('spec-card');
    const specBox        = document.getElementById('spec-fields');
    const variantCard    = document.getElementById('variant-card');
    const variantGroups  = document.getElementById('variant-groups');
    const variantWrap    = document.getElementById('variant-table-wrap');
    const variantBody    = document.getElementById('variant-body');
    const variantSummary = document.getElementById('variant-summary');
    const simpleStock    = document.getElementById('simple-stock');

    const imageInput   = document.getElementById('image-input');
    const imagePreview = document.getElementById('image-preview');
    const imageCount   = document.getElementById('image-count');

    const MAX_IMAGES   = 6;
    const MAX_VARIANTS = 100;

    let variantFields = [];   
    let comboData     = {};  
    let currentCombos = [];   
    let images        = [];   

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

    function buildSpecField(f, saved) {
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

        if (saved !== undefined && saved !== null) { input.value = saved; }

        wrap.appendChild(input);

        return wrap;
    }

    
    function renderVariantGroups() {
        variantGroups.innerHTML = '';

        variantFields.forEach(function (f) {
            const box = document.createElement('div');
            box.className = 'mb-3';

            const title = document.createElement('div');
            title.className = 'fw-bold mb-1';
            title.textContent = f.name + (f.is_required ? ' *' : '');
            box.appendChild(title);

            (f.options || []).forEach(function (opt, i) {
                const id = 'v-' + f.id + '-' + i;

                const wrap = document.createElement('div');
                wrap.className = 'form-check form-check-inline';

                const cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.className = 'form-check-input variant-check';
                cb.id = id;
                cb.value = opt;
                cb.dataset.field = f.name;
                cb.addEventListener('change', rebuildCombos);

                const lb = document.createElement('label');
                lb.className = 'form-check-label';
                lb.htmlFor = id;
                lb.textContent = opt;

                wrap.appendChild(cb);
                wrap.appendChild(lb);
                box.appendChild(wrap);
            });

            variantGroups.appendChild(box);
        });
    }

    function seedVariants(list) {
        const checks = Array.from(variantGroups.querySelectorAll('.variant-check'));

        list.forEach(function (v) {
            const pairs = [];

            variantFields.forEach(function (f) {
                if (v.options[f.name] === undefined) { return; }

                pairs.push([f.name, v.options[f.name]]);

                const cb = checks.find(function (c) {
                    return c.dataset.field === f.name && c.value === v.options[f.name];
                });
                if (cb) { cb.checked = true; }
            });

            comboData[JSON.stringify(pairs)] = {
                sku: v.sku || '',
                price: (v.price === null || v.price === undefined) ? '' : v.price,
                quantity: v.quantity
            };
        });
    }

    function cartesian(groups) {
        return groups.reduce(function (acc, g) {
            const next = [];

            acc.forEach(function (combo) {
                g.values.forEach(function (v) {
                    next.push(combo.concat([[g.name, v]]));
                });
            });

            return next;
        }, [[]]);
    }

    function rebuildCombos() {
        const checks = Array.from(variantGroups.querySelectorAll('.variant-check'));

        const groups = variantFields.map(function (f) {
            const values = checks
                .filter(function (cb) { return cb.dataset.field === f.name && cb.checked; })
                .map(function (cb) { return cb.value; });

            return { name: f.name, values: values };
        }).filter(function (g) { return g.values.length > 0; });

        currentCombos = [];

        if (groups.length === 0) {
            variantWrap.classList.add('d-none');
            simpleStock.classList.remove('d-none');
            return;
        }

        const total = groups.reduce(function (n, g) { return n * g.values.length; }, 1);

        if (total > MAX_VARIANTS) {
            variantWrap.classList.add('d-none');
            simpleStock.classList.add('d-none');
            showErrors(['That would create ' + total + ' variants. The maximum is ' + MAX_VARIANTS + '. Untick some options.']);
            return;
        }

        message.innerHTML = '';
        simpleStock.classList.add('d-none');
        variantWrap.classList.remove('d-none');

        cartesian(groups).forEach(function (pairs) {
            const key = JSON.stringify(pairs);

            if (!comboData[key]) {
                comboData[key] = { sku: '', price: '', quantity: 0 };
            }

            currentCombos.push({ key: key, pairs: pairs });
        });

        renderRows();
    }

    function renderRows() {
        variantBody.innerHTML = '';

        currentCombos.forEach(function (c) {
            const data = comboData[c.key];
            const tr = document.createElement('tr');

            tr.innerHTML =
                '<td class="v-label fw-bold"></td>' +
                '<td><input type="text" class="form-control form-control-sm v-sku" maxlength="50" placeholder="Optional"></td>' +
                '<td><input type="number" class="form-control form-control-sm v-price" min="1"></td>' +
                '<td><input type="number" class="form-control form-control-sm v-qty" min="0"></td>';

            tr.querySelector('.v-label').textContent = c.pairs.map(function (p) { return p[1]; }).join(' / ');

            const sku   = tr.querySelector('.v-sku');
            const price = tr.querySelector('.v-price');
            const qty   = tr.querySelector('.v-qty');

            sku.value   = data.sku;
            price.value = data.price;
            qty.value   = data.quantity;

            sku.addEventListener('input',   function () { data.sku = sku.value; });
            price.addEventListener('input', function () { data.price = price.value; });
            qty.addEventListener('input',   function () { data.quantity = qty.value; updateSummary(); });

            variantBody.appendChild(tr);
        });

        updateSummary();
    }

    function updateSummary() {
        let total = 0;

        currentCombos.forEach(function (c) {
            total += parseInt(comboData[c.key].quantity) || 0;
        });

        variantSummary.textContent = currentCombos.length + ' variants, total stock ' + total;
    }

    document.getElementById('bulk-apply').addEventListener('click', function () {
        const bulkPrice = document.getElementById('bulk-price').value;
        const bulkQty   = document.getElementById('bulk-qty').value;

        currentCombos.forEach(function (c) {
            if (bulkPrice !== '') { comboData[c.key].price = bulkPrice; }
            if (bulkQty !== '')   { comboData[c.key].quantity = bulkQty; }
        });

        renderRows();
    });

    function applyFields(fields, prefill) {
        const specs = fields.filter(function (f) { return !f.is_variant; });
        variantFields = fields.filter(function (f) { return f.is_variant; });

        specBox.innerHTML = '';

        if (specs.length === 0) {
            specCard.classList.add('d-none');
        } else {
            specCard.classList.remove('d-none');

            specs.forEach(function (f) {
                const saved = prefill ? prefill.specs[f.name] : undefined;
                specBox.appendChild(buildSpecField(f, saved));
            });
        }

        if (variantFields.length > 0) {
            renderVariantGroups();
            variantCard.classList.remove('d-none');

            if (prefill) { seedVariants(prefill.variants); }
        }

        rebuildCombos();
    }

    function resetDynamic() {
        specBox.innerHTML = '';
        variantGroups.innerHTML = '';
        variantBody.innerHTML = '';
        variantFields = [];
        comboData = {};
        currentCombos = [];

        specCard.classList.add('d-none');
        variantCard.classList.add('d-none');
        variantWrap.classList.add('d-none');
        simpleStock.classList.remove('d-none');
    }

    categorySelect.addEventListener('change', function () {
        const chosen = categorySelect.value;

        resetDynamic();

        if (!chosen) { return; }

        specBox.innerHTML = '<p class="text-muted mb-0">Loading fields...</p>';
        specCard.classList.remove('d-none');

        fetch('/categories/' + chosen + '/fields', { headers: { 'Accept': 'application/json' } })
            .then(function (res) { return res.json(); })
            .then(function (fields) {
                if (categorySelect.value !== chosen) { return; }
                applyFields(fields, null);
            })
            .catch(function () {
                specBox.innerHTML = '<p class="text-danger mb-0">Could not load the fields. Please try again.</p>';
            });
    });

    imageInput.addEventListener('change', function () {
        Array.from(imageInput.files).forEach(function (file) {
            if (images.length >= MAX_IMAGES) {
                showErrors(['You can have up to ' + MAX_IMAGES + ' images.']);
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                showErrors([file.name + ' is larger than 2MB.']);
                return;
            }
            images.push({ kind: 'new', file: file, url: URL.createObjectURL(file) });
        });

        imageInput.value = '';
        renderImages();
    });

    function renderImages() {
        imagePreview.innerHTML = '';

        images.forEach(function (img, i) {
            const box = document.createElement('div');
            box.className = 'position-relative text-center';
            box.style.width = '90px';

            const pic = document.createElement('img');
            pic.src = img.url;
            pic.className = 'rounded border';
            pic.style.cssText = 'width: 90px; height: 90px; object-fit: cover;';
            box.appendChild(pic);

            const remove = document.createElement('button');
            remove.type = 'button';
            remove.className = 'btn btn-danger btn-sm position-absolute top-0 end-0 py-0 px-1';
            remove.textContent = '×';
            remove.addEventListener('click', function () {
                images.splice(i, 1);
                renderImages();
            });
            box.appendChild(remove);

            if (i === 0) {
                const cover = document.createElement('span');
                cover.className = 'badge bg-primary mt-1';
                cover.textContent = 'Cover';
                box.appendChild(cover);
            } else {
                const make = document.createElement('button');
                make.type = 'button';
                make.className = 'btn btn-link btn-sm p-0 mt-1';
                make.textContent = 'Make cover';
                make.addEventListener('click', function () {
                    images.unshift(images.splice(i, 1)[0]);
                    renderImages();
                });
                box.appendChild(make);
            }

            imagePreview.appendChild(box);
        });

        imageCount.textContent = images.length + ' / ' + MAX_IMAGES;
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        message.innerHTML = '';

        const fd = new FormData(form);

        if (IS_EDIT) {
            fd.append('_method', 'PUT');

            const order = [];
            let n = 0;

            images.forEach(function (img) {
                if (img.kind === 'old') {
                    order.push('e' + img.id);
                } else {
                    fd.append('new_images[]', img.file);
                    order.push('n' + n);
                    n++;
                }
            });

            fd.append('image_order', JSON.stringify(order));
        } else {
            images.forEach(function (img) { fd.append('images[]', img.file); });
        }

        const variants = currentCombos.map(function (c) {
            const d = comboData[c.key];
            const options = {};
            c.pairs.forEach(function (p) { options[p[0]] = p[1]; });

            return { options: options, sku: d.sku, price: d.price, quantity: d.quantity };
        });
        fd.append('variants', JSON.stringify(variants));

        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';

        fetch(IS_EDIT ? '/products/' + PRODUCT_ID : '/products', {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
            body: fd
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
            saveBtn.textContent = saveLabel;
        });
    });

    if (INITIAL) {
        images = INITIAL.images.map(function (i) {
            return { kind: 'old', id: i.id, url: i.url };
        });
        renderImages();

        if (INITIAL.fields.length > 0) {
            applyFields(INITIAL.fields, INITIAL);
        }
    }
</script>
@endpush