@extends('layouts.admin')
@section('title', 'Products')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Products</h1>
        <a href="/products/create" class="btn btn-primary">+ Create Product</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">

            @if ($products->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($products as $product)
                                @php
                                    $category = $product->category;
                                    $categoryName = $category
                                        ? (($category->parent ? $category->parent->name . ' › ' : '') . $category->name)
                                        : '—';
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             width="50" height="50"
                                             style="object-fit: cover;"
                                             class="rounded"
                                             alt="{{ $product->name }}">
                                    </td>
                                    <td>
                                        {{ $product->name }}
                                        @if ($product->sku)
                                            <div class="small text-muted">SKU: {{ $product->sku }}</div>
                                        @endif
                                        @if ($product->variants_count > 0)
                                            <div class="small text-muted">{{ $product->variants_count }} variants</div>
                                        @endif
                                    </td>
                                    <td>{{ $categoryName }}</td>
                                    <td>
                                        @if ($product->sale_price)
                                            <span class="text-danger fw-bold">Tk {{ $product->sale_price }}</span><br>
                                            <small class="text-muted text-decoration-line-through">Tk {{ $product->price }}</small>
                                        @else
                                            Tk {{ $product->price }}
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->quantity > 0)
                                            {{ $product->quantity }}
                                        @else
                                            <span class="badge bg-danger">Out of stock</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($product->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-secondary">Draft</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-2">
                                            <a href="/products/{{ $product->id }}/edit" class="btn btn-sm btn-outline-primary">Edit</a>

                                            <form action="/products/{{ $product->id }}" method="POST"
                                                  onsubmit="return confirm('Delete this product?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-center text-muted my-4">No products yet. Click "Create Product" to add one.</p>
            @endif

        </div>
    </div>
@endsection