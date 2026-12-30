<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CategoryAttribute;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryAttributeController extends Controller
{
    public function list(Category $category)
{
    return response()->json($category->fields()->orderBy('id')->get());
}
    public function index(Category $category)
    {
        return view('category-attributes', [
            'category' => $category,
            'fields'   => $category->fields()->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('category_attributes', 'name')->where('category_id', $category->id),
            ],
            'type'        => 'required|in:text,number,select',
            'options'     => 'nullable|string|max:500',
            'is_required' => 'boolean',
        ]);

        $options = null;

        if ($data['type'] === 'select') {
            $options = array_values(array_unique(array_filter(
                array_map('trim', explode(',', $data['options'] ?? ''))
            )));

            if (count($options) < 2) {
                return response()->json([
                    'errors' => ['options' => ['A dropdown needs at least 2 options, separated by commas.']],
                ], 422);
            }
        }

        $field = $category->fields()->create([
            'name'        => $data['name'],
            'type'        => $data['type'],
            'options'     => $options,
            'is_required' => $request->boolean('is_required'),
        ]);

        return response()->json($field, 201);
    }

    public function destroy(CategoryAttribute $attribute)
    {
        $attribute->delete();

        return response()->json(['deleted' => true]);
    }
}