<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    public function index(Request $request)
{
    $products = Product::when($request->q, function ($query, $q) {
            $query->where('name', 'like', '%' . $q . '%');
        })
        ->latest()
        ->get();

    return view('home', ['products' => $products]);
}

    public function manage()
    {
        $products = Product::latest()->get();
        return view('product-index', ['products' => $products]);
    }

    public function create()
    {
        return view('product-create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required',
            'price'    => 'required|numeric|min:1',
            'quantity' => 'required|integer|min:0',
            'image'    => 'required|image|max:2048',
        ]);

        $data['image'] = $request->file('image')->store('products', 'public');

        Product::create($data);

        return redirect('/products')->with('success', 'Product added successfully');
    }

    public function destroy(Product $product)
    {
        Storage::disk('public')->delete($product->image);
        $product->delete();

        return back()->with('success', 'Product deleted');
    }
}