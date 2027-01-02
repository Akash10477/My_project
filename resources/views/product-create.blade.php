@extends('layouts.admin')
@section('title', 'New Product')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">New Product</h1>
        <a href="/products" class="btn btn-outline-secondary">&larr; Back to Products</a>
    </div>

    @include('partials.product-form')
@endsection