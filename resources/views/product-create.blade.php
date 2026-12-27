@extends('layouts.admin')
@section('title', 'New Product')

@section('content')
    <h1>New Product</h1>

    <p class="text-success">{{ session('success') }}</p>
    <p class="text-danger">{{ $errors->first() }}</p>

    <form action="/products" method="POST" enctype="multipart/form-data" class="w-50">
        @csrf
        <input type="text" name="name" class="form-control mb-3" placeholder="Product Name">
        <input type="number" name="price" class="form-control mb-3" placeholder="Price">
        <input type="file" name="image" class="form-control mb-3">
        <button class="btn btn-primary">Save</button>
    </form>
@endsection