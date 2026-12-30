<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{

    public function index(Request $request)
{
    $products = Product::with('category')
        ->when($request->q, function ($query, $q) {
            $query->where('name', 'like', '%' . $q . '%');
        })
        ->when($request->category, function ($query, $categoryId) {
            $query->where('category_id', $categoryId);
        })
        ->latest()
        ->get();

    return view('home', [
        'products'   => $products,
        'categories' => Category::orderBy('name')->get(),
    ]);
}

public function manage()
{
    $products = Product::with('category')->latest()->get();

    return view('product-index', ['products' => $products]);
}

public function show(Product $product)
{
    $product->load('category');

    return view('product-show', ['product' => $product]);
}

    public function create()
{
    return view('product-create', [
        'categories' => Category::orderBy('name')->get(),
    ]);
}

public function store(Request $request)
{
    $data = $request->validate([
        'name'        => 'required|string|max:100',
        'category_id' => 'required|exists:categories,id',
        'price'       => 'required|numeric|min:1',
        'quantity'    => 'required|integer|min:0',
        'image'       => 'required|image|max:2048',
    ], [
        'category_id.required' => 'Please select a category.',
    ]);

   
    $category = Category::with('fields')->findOrFail($data['category_id']);
    $specs = [];

    foreach ($category->fields as $field) {
        $key   = 'specs.' . $field->id;
        $value = trim((string) $request->input($key, ''));

        if ($value === '') {
            if ($field->is_required) {
                throw ValidationException::withMessages([
                    $key => $field->name . ' is required.',
                ]);
            }
            continue;
        }

        if ($field->type === 'number' && !is_numeric($value)) {
            throw ValidationException::withMessages([
                $key => $field->name . ' must be a number.',
            ]);
        }

        if ($field->type === 'select' && !in_array($value, $field->options ?? [])) {
            throw ValidationException::withMessages([
                $key => $field->name . ' has an invalid option.',
            ]);
        }

        $specs[$field->name] = $value;
    }

    $data['image'] = $request->file('image')->store('products', 'public');
    $data['specs'] = $specs ?: null;

    Product::create($data);

    session()->flash('success', 'Product added successfully');

    return response()->json(['redirect' => '/products']);
}

    public function destroy(Product $product)
    {
        Storage::disk('public')->delete($product->image);
        $product->delete();

        return back()->with('success', 'Product deleted');
    }
}