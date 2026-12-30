@extends('layouts.admin')
@section('title', 'Products')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">Products</h1>
        <a href="/products/create" class="btn btn-primary">+ Create</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">

            @if ($products->count() > 0)
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Details</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         width="50" height="50"
                                         style="object-fit: cover;"
                                         class="rounded"
                                         alt="{{ $product->name }}">
                                </td>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->category->name ?? '—' }}</td>
                            <td>
                                @forelse ($product->specs ?? [] as $label => $value)
                                    <span class="badge bg-light text-dark border me-1">{{ $label }}: {{ $value }}</span>
                                @empty
                                    <span class="text-muted">—</span>
                                @endforelse
                            </td>
                                <td>Tk {{ $product->price }}</td>
                                <td>
                                    @if ($product->quantity > 0)
                                        {{ $product->quantity }}
                                    @else
                                        <span class="badge bg-danger">Out of stock</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form action="/products/{{ $product->id }}" method="POST"
                                          onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-center text-muted my-4">No products yet. Click "Create Product" to add one.</p>
            @endif

        </div>
    </div>
@endsection