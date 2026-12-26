<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
public function index()
{
    $products = Product::latest()->get();
    return view('home', ['products' => $products]);
}
    public function create()
    {
      return view('product-create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required',
            'price' => 'required|numeric|min:1.0',
            'image' => 'required|image|max:2048',
        ]);

        $data['image'] = $request->file('image')->store('products', 'public');

        Product::create($data);

        return back()->with('success', 'Product added');
    }
}