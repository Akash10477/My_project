@extends('layouts.admin')
@section('title', 'Categories')

@section('content')
    <h1 class="mb-4">Categories</h1>

    <div id="message"></div>

    <div class="card mb-4" style="max-width: 600px;">
        <div class="card-body">
            <label class="form-label fw-bold">Add new category</label>
            <div class="d-flex gap-2">
                <input type="text" id="new-name" class="form-control"
                       placeholder="e.g. Cloth, Phone, Shoes">
                <button id="add-btn" class="btn btn-primary">Add</button>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Sl.</th>
                        <th>Category name</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody id="category-body"></tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let categories = @json($categories);
    let editingId = null;
    const token     = document.querySelector('meta[name="csrf-token"]').content;
    const tableBody = document.getElementById('category-body');
    const message   = document.getElementById('message');
    const nameInput = document.getElementById('new-name');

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

    function sortCategories() {
        categories.sort(function (a, b) { return a.name.localeCompare(b.name); });
    }

    function render() {
    tableBody.innerHTML = '';

    if (categories.length === 0) {
        tableBody.innerHTML =
            '<tr><td colspan="3" class="text-center text-muted">No categories yet.</td></tr>';
        return;
    }

    categories.forEach(function (cat, i) {
        const tr = document.createElement('tr');

        if (cat.id === editingId) {
            tr.innerHTML =
                '<td>' + (i + 1) + '</td>' +
                '<td><input type="text" class="form-control form-control-sm edit-input" maxlength="50"></td>' +
                '<td class="text-end">' +
                    '<button class="btn btn-sm btn-success me-2 btn-save">Save</button>' +
                    '<button class="btn btn-sm btn-outline-secondary btn-cancel">Cancel</button>' +
                '</td>';

            const input = tr.querySelector('.edit-input');
            input.value = cat.name;

            tr.querySelector('.btn-save').addEventListener('click', function () { saveEdit(cat, input.value); });
            tr.querySelector('.btn-cancel').addEventListener('click', cancelEdit);
            input.addEventListener('keydown', function (e) {
                if (e.key === 'Enter')  { saveEdit(cat, input.value); }
                if (e.key === 'Escape') { cancelEdit(); }
            });

            tableBody.appendChild(tr);
            input.focus();
            input.select();
            return;
        }

        tr.innerHTML =
            '<td>' + (i + 1) + '</td>' +
            '<td class="cat-name"></td>' +
            '<td class="text-end">' +
               '<a class="btn btn-sm btn-outline-dark me-2" href="/categories/' + cat.id + '/attributes">Fields</a>' +
                '<button class="btn btn-sm btn-outline-primary me-2 btn-rename">Rename</button>' +
                '<button class="btn btn-sm btn-danger btn-delete">Delete</button>' +
            '</td>';

        tr.querySelector('.cat-name').textContent = cat.name;
        tr.querySelector('.btn-rename').addEventListener('click', function () { startEdit(cat); });
        tr.querySelector('.btn-delete').addEventListener('click', function () { deleteCategory(cat); });

        tableBody.appendChild(tr);
    });
      }

    function addCategory() {
        send('POST', '/categories', { name: nameInput.value })
            .then(function (cat) {
                categories.push(cat);
                sortCategories();
                nameInput.value = '';
                render();
                showMessage('Category added.', 'success');
            })
            .catch(function (err) { showMessage(err.message, 'danger'); });
    }


        function startEdit(cat) {
    editingId = cat.id;
    render();
             }

   function cancelEdit() {
    editingId = null;
    render();
          }

     function saveEdit(cat, newName) {
    newName = newName.trim();

    if (newName === '') {
        showMessage('Category name cannot be empty.', 'danger');
        return;
    }
    if (newName === cat.name) {
        cancelEdit();
        return;
    }

    send('PATCH', '/categories/' + cat.id, { name: newName })
        .then(function (updated) {
            cat.name = updated.name;
            editingId = null;
            sortCategories();
            render();
            showMessage('Category renamed.', 'success');
        })
        .catch(function (err) { showMessage(err.message, 'danger'); });
}
    

    function deleteCategory(cat) {
        if (!confirm('Delete "' + cat.name + '"?')) { return; }

        send('DELETE', '/categories/' + cat.id)
            .then(function () {
                categories = categories.filter(function (c) { return c.id !== cat.id; });
                render();
                showMessage('Category deleted.', 'success');
            })
            .catch(function (err) { showMessage(err.message, 'danger'); });
    }

    document.getElementById('add-btn').addEventListener('click', addCategory);
    nameInput.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { addCategory(); }
    });

    render();
</script>
@endpush