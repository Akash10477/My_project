@extends('layouts.admin')
@section('title', 'New Product')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">New Product</h1>
        <a href="/products" class="btn btn-primary">&larr; Back</a>
    </div>

    <div class="card" style="max-width: 600px;">
        <div class="card-body">
            <form action="/products" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="form-control" placeholder="e.g. Wireless Mouse">
                </div>

                <div class="mb-3">
                    <label class="form-label">Price (Tk)</label>
                    <input type="number" name="price" value="{{ old('price') }}"
                           class="form-control" placeholder="e.g. 850">
                </div>

                <div class="mb-3">
                    <label class="form-label">Quantity in stock</label>
                    <input type="number" name="quantity" value="{{ old('quantity') }}"
                           class="form-control" placeholder="e.g. 20" min="1">
                </div>

                <div class="mb-4">
                    <label class="form-label">Product Image</label>
                    <input type="file" name="image" class="form-control">
                </div>

                <button class="btn btn-primary">Save Product</button>
                <a href="/products" class="btn btn-light">Cancel</a>
            </form>
        </div>
    </div>
@endsection