<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Http\Request;

class CategoryAttributeController extends Controller
{
  
    public function list(Category $category)
    {
        return response()->json($category->allFields());
    }

    public function index(Category $category)
    {
        return view('category-attributes', [
            'category'   => $category,
            'parentName' => $category->parent?->name,
            'fields'     => $category->allFields(),
        ]);
    }

    public function store(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:50',
            'type'        => 'required|in:text,number,select',
            'options'     => 'nullable|string|max:500',
            'is_required' => 'boolean',
            'is_variant'  => 'boolean',
        ]);

        $isVariant = $request->boolean('is_variant');

        if ($isVariant && $data['type'] !== 'select') {
            return $this->fail('type', 'A variant field must be a Dropdown.');
        }

        $taken = CategoryAttribute::whereIn('category_id', $category->relatedIds())
            ->where('name', $data['name'])
            ->exists();

        if ($taken) {
            return $this->fail('name', 'A field with this name already exists in this category, its parent or its subcategories.');
        }

        $options = null;

        if ($data['type'] === 'select') {
            $options = array_values(array_unique(array_filter(
                array_map('trim', explode(',', $data['options'] ?? ''))
            )));

            if (count($options) < 2) {
                return $this->fail('options', 'A dropdown needs at least 2 options, separated by commas.');
            }
        }

        $field = $category->fields()->create([
            'name'        => $data['name'],
            'type'        => $data['type'],
            'options'     => $options,
            'is_required' => $request->boolean('is_required'),
            'is_variant'  => $isVariant,
        ]);

        return response()->json($field, 201);
    }

    public function destroy(CategoryAttribute $attribute)
    {
        $attribute->delete();

        return response()->json(['deleted' => true]);
    }

    private function fail(string $field, string $text)
    {
        return response()->json(['errors' => [$field => [$text]]], 422);
    }
}