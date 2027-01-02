<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('category-index', [
            'categories' => Category::withCount('products')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'      => 'required|string|max:50',
            'parent_id' => 'nullable|exists:categories,id',
        ]);

        $parentId = $data['parent_id'] ?? null;

        if ($parentId && Category::find($parentId)->parent_id) {
            return $this->fail('name', 'A subcategory cannot have its own subcategories.');
        }

        if ($this->nameTaken($data['name'], $parentId)) {
            return $this->fail('name', 'This name already exists at this level.');
        }

        $category = Category::create([
            'name'      => $data['name'],
            'parent_id' => $parentId,
        ]);
        $category->loadCount('products');

        return response()->json($category, 201);
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate(['name' => 'required|string|max:50']);

        if ($this->nameTaken($data['name'], $category->parent_id, $category->id)) {
            return $this->fail('name', 'This name already exists at this level.');
        }

        $category->update($data);

        return response()->json($category);
    }

    public function destroy(Category $category)
    {
        if ($category->children()->exists()) {
            return $this->fail('category', 'Delete its subcategories first.');
        }

        $count = $category->products()->count();

        if ($count > 0) {
            return $this->fail('category', 'This category has ' . $count . ' product(s). Move or delete them first.');
        }

        $category->delete();

        return response()->json(['deleted' => true]);
    }

    private function nameTaken(string $name, $parentId, $ignoreId = null): bool
    {
        return Category::where('name', $name)
            ->where('parent_id', $parentId)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();
    }

    private function fail(string $field, string $text)
    {
        return response()->json(['errors' => [$field => [$text]]], 422);
    }
}