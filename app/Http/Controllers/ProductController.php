<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index(Request $request)
    {
       $products = Product::with(['category', 'variants'])
            ->where('status', 'active')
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
        $products = Product::with('category.parent')
            ->withCount('variants')
            ->latest()
            ->get();

        return view('product-index', ['products' => $products]);
    }

    public function show(Product $product)
{
    $isAdmin = auth()->check() && auth()->user()->is_admin;

    abort_if($product->status !== 'active' && !$isAdmin, 404);

    $product->load(['category.parent', 'images', 'variants']);

    $variants = $product->variants->map(fn ($v) => [
        'id'      => $v->id,
        'options' => $v->options,
        'price'   => $product->priceFor($v),
        'stock'   => $v->quantity,
    ])->values();

    $groups = [];

    foreach ($variants->first()['options'] ?? [] as $name => $unused) {
        $groups[] = [
            'name'   => $name,
            'values' => $variants->map(fn ($v) => $v['options'][$name] ?? null)
                ->filter()->unique()->values(),
        ];
    }

    return view('product-show', [
        'product'  => $product,
        'variants' => $variants,
        'groups'   => $groups,
    ]);
}

    public function create()
    {
        return view('product-create', ['categories' => $this->categoryTree()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string|max:5000',
            'price'       => 'required|integer|min:1',
            'sale_price'  => 'nullable|integer|min:1|lt:price',
            'sku'         => 'nullable|string|max:50|unique:products,sku',
            'status'      => 'required|in:active,draft',
            'images'      => 'required|array|min:1|max:6',
            'images.*'    => 'image|max:2048',
        ], $this->messages());

        [$specs, $variants, $stock] = $this->prepareCatalogData($request, $data, null);

        $paths = [];
        foreach ($request->file('images') as $file) {
            $paths[] = $file->store('products', 'public');
        }

        try {
            DB::transaction(function () use ($data, $paths, $specs, $variants, $stock) {
                $product = Product::create([
                    'name'        => $data['name'],
                    'description' => $data['description'] ?? null,
                    'category_id' => $data['category_id'],
                    'price'       => $data['price'],
                    'sale_price'  => $data['sale_price'] ?? null,
                    'sku'         => $data['sku'] ?? null,
                    'status'      => $data['status'],
                    'quantity'    => $stock,
                    'image'       => $paths[0],
                    'specs'       => $specs ?: null,
                ]);

                foreach ($paths as $i => $path) {
                    $product->images()->create(['path' => $path, 'sort_order' => $i]);
                }

                foreach ($variants as $variant) {
                    $product->variants()->create($variant);
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($paths);
            throw $e;
        }

        session()->flash('success', 'Product added successfully');

        return response()->json(['redirect' => '/products']);
    }

    public function edit(Product $product)
    {
        if ($product->images()->doesntExist() && $product->image) {
            $product->images()->create(['path' => $product->image, 'sort_order' => 0]);
        }

        $product->load(['images', 'variants', 'category']);

        $fields = $product->category ? $product->category->allFields() : collect();

        $initial = [
            'fields'   => $fields->values(),
            'specs'    => $product->specs ?? [],
            'variants' => $product->variants->map(fn ($v) => [
                'options'  => $v->options,
                'sku'      => $v->sku,
                'price'    => $v->price,
                'quantity' => $v->quantity,
            ])->values(),
            'images'   => $product->images->map(fn ($img) => [
                'id'  => $img->id,
                'url' => asset('storage/' . $img->path),
            ])->values(),
        ];

        return view('product-edit', [
            'product'    => $product,
            'categories' => $this->categoryTree(),
            'initial'    => $initial,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name'         => 'required|string|max:100',
            'category_id'  => 'required|exists:categories,id',
            'description'  => 'nullable|string|max:5000',
            'price'        => 'required|integer|min:1',
            'sale_price'   => 'nullable|integer|min:1|lt:price',
            'sku'          => 'nullable|string|max:50|unique:products,sku,' . $product->id,
            'status'       => 'required|in:active,draft',
            'image_order'  => 'required|string',
            'new_images'   => 'nullable|array|max:6',
            'new_images.*' => 'image|max:2048',
        ], $this->messages());

        [$specs, $variants, $stock] = $this->prepareCatalogData($request, $data, $product);

        $order = json_decode($data['image_order'], true);

        if (!is_array($order) || count($order) < 1 || count($order) > 6
            || count($order) !== count(array_unique($order))) {
            throw ValidationException::withMessages(['images' => 'Please keep between 1 and 6 images.']);
        }

        $existing = $product->images()->get()->keyBy('id');
        $newFiles = $request->file('new_images', []);
        $final    = [];

        foreach ($order as $token) {
            if (is_string($token) && preg_match('/^e(\d+)$/', $token, $m) && $existing->has((int) $m[1])) {
                $final[] = ['kind' => 'old', 'id' => (int) $m[1]];
            } elseif (is_string($token) && preg_match('/^n(\d+)$/', $token, $m) && isset($newFiles[(int) $m[1]])) {
                $final[] = ['kind' => 'new', 'index' => (int) $m[1]];
            } else {
                throw ValidationException::withMessages([
                    'images' => 'The image list is invalid. Please reload the page and try again.',
                ]);
            }
        }

        $newPaths = [];
        foreach ($final as $item) {
            if ($item['kind'] === 'new') {
                $newPaths[$item['index']] = $newFiles[$item['index']]->store('products', 'public');
            }
        }

        $removedPaths = [];

        try {
            DB::transaction(function () use ($data, $product, $specs, $variants, $stock, $final, $existing, $newPaths, &$removedPaths) {

        
                $keepIds = collect($final)->where('kind', 'old')->pluck('id')->all();

                foreach ($existing as $img) {
                    if (!in_array($img->id, $keepIds, true)) {
                        $removedPaths[] = $img->path;
                        $img->delete();
                    }
                }

                $coverPath = null;

                foreach ($final as $i => $item) {
                    if ($item['kind'] === 'old') {
                        $img = $existing[$item['id']];
                        $img->update(['sort_order' => $i]);
                        $path = $img->path;
                    } else {
                        $path = $newPaths[$item['index']];
                        $product->images()->create(['path' => $path, 'sort_order' => $i]);
                    }

                    if ($i === 0) {
                        $coverPath = $path;
                    }
                }

                $product->update([
                    'name'        => $data['name'],
                    'description' => $data['description'] ?? null,
                    'category_id' => $data['category_id'],
                    'price'       => $data['price'],
                    'sale_price'  => $data['sale_price'] ?? null,
                    'sku'         => $data['sku'] ?? null,
                    'status'      => $data['status'],
                    'quantity'    => $stock,
                    'image'       => $coverPath,
                    'specs'       => $specs ?: null,
                ]);

                $this->syncVariants($product, $variants);
            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete(array_values($newPaths));
            throw $e;
        }

        Storage::disk('public')->delete($removedPaths);

        session()->flash('success', 'Product updated successfully');

        return response()->json(['redirect' => '/products']);
    }


    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->path);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return back()->with('success', 'Product deleted');
    }


    private function categoryTree()
    {
        return Category::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->orderBy('name')])
            ->orderBy('name')
            ->get();
    }

    private function messages(): array
    {
        return [
            'category_id.required' => 'Please select a category.',
            'images.required'      => 'Please add at least one image.',
            'images.max'           => 'You can upload up to 6 images.',
            'images.*.image'       => 'Each file must be an image.',
            'images.*.max'         => 'Each image must be 2MB or smaller.',
            'new_images.max'       => 'You can upload up to 6 images.',
            'new_images.*.image'   => 'Each file must be an image.',
            'new_images.*.max'     => 'Each image must be 2MB or smaller.',
            'sale_price.lt'        => 'The sale price must be lower than the regular price.',
        ];
    }
    private function prepareCatalogData(Request $request, array $data, ?Product $product): array
    {
        $category = Category::findOrFail($data['category_id']);

        if ($category->children()->exists()) {
            throw ValidationException::withMessages([
                'category_id' => 'Please choose a subcategory, not the main category.',
            ]);
        }

        $fields   = $category->allFields();
        $specs    = $this->buildSpecs($request, $fields->where('is_variant', false));
        $variants = $this->parseVariants($request, $fields->where('is_variant', true)->keyBy('name'), $product);

        if (empty($variants)) {
            $quantity = $request->input('quantity');

            if (!is_numeric($quantity) || (int) $quantity < 0) {
                throw ValidationException::withMessages([
                    'quantity' => 'Please enter the stock quantity (0 or more).',
                ]);
            }

            $stock = (int) $quantity;
        } else {
            $stock = array_sum(array_column($variants, 'quantity'));
        }

        return [$specs, $variants, $stock];
    }

    private function buildSpecs(Request $request, $specFields): array
    {
        $specs = [];

        foreach ($specFields as $field) {
            $key   = 'specs.' . $field->id;
            $value = trim((string) $request->input($key, ''));

            if ($value === '') {
                if ($field->is_required) {
                    throw ValidationException::withMessages([$key => $field->name . ' is required.']);
                }
                continue;
            }

            if ($field->type === 'number' && !is_numeric($value)) {
                throw ValidationException::withMessages([$key => $field->name . ' must be a number.']);
            }

            if ($field->type === 'select' && !in_array($value, $field->options ?? [], true)) {
                throw ValidationException::withMessages([$key => $field->name . ' has an invalid option.']);
            }

            $specs[$field->name] = $value;
        }

        return $specs;
    }

    private function parseVariants(Request $request, $variantFields, ?Product $product = null): array
    {
        $raw = json_decode((string) $request->input('variants', '[]'), true);

        if (!is_array($raw) || count($raw) === 0) {
            $required = $variantFields->where('is_required', true)->pluck('name');

            if ($required->isNotEmpty()) {
                throw ValidationException::withMessages([
                    'variants' => 'Please choose options for: ' . $required->implode(', ') . '.',
                ]);
            }

            return [];
        }

        if (count($raw) > 100) {
            throw ValidationException::withMessages(['variants' => 'Too many variants (maximum 100).']);
        }

        $clean  = [];
        $seen   = [];
        $keyset = null;

        foreach ($raw as $row) {
            $options = $row['options'] ?? null;

            if (!is_array($options) || count($options) === 0) {
                throw ValidationException::withMessages(['variants' => 'A variant is missing its options.']);
            }

            foreach ($options as $name => $value) {
                $field = $variantFields->get($name);

                if (!$field || !in_array($value, $field->options ?? [], true)) {
                    throw ValidationException::withMessages([
                        'variants' => 'Invalid variant option: ' . $name . ' = ' . $value . '.',
                    ]);
                }
            }

            $names = array_keys($options);
            sort($names);
            $keyset ??= $names;

            if ($names !== $keyset) {
                throw ValidationException::withMessages([
                    'variants' => 'All variants must use the same set of options.',
                ]);
            }

            $key = $this->variantKey($options);

            if (isset($seen[$key])) {
                throw ValidationException::withMessages(['variants' => 'Duplicate variant found.']);
            }
            $seen[$key] = true;

            $price    = $row['price'] ?? null;
            $quantity = $row['quantity'] ?? 0;
            $sku      = trim((string) ($row['sku'] ?? ''));

            if ($price !== null && $price !== '' && (!is_numeric($price) || (int) $price < 1)) {
                throw ValidationException::withMessages(['variants' => 'A variant price must be 1 or more.']);
            }

            if (!is_numeric($quantity) || (int) $quantity < 0) {
                throw ValidationException::withMessages(['variants' => 'A variant stock must be 0 or more.']);
            }

            $clean[] = [
                'options'  => $options,
                'sku'      => $sku !== '' ? $sku : null,
                'price'    => ($price === null || $price === '') ? null : (int) $price,
                'quantity' => (int) $quantity,
            ];
        }

        foreach ($variantFields->where('is_required', true) as $field) {
            if (!in_array($field->name, $keyset, true)) {
                throw ValidationException::withMessages([
                    'variants' => $field->name . ' is required for every variant.',
                ]);
            }
        }

        $skus = collect($clean)->pluck('sku')->filter();

        if ($skus->count() !== $skus->unique()->count()) {
            throw ValidationException::withMessages(['variants' => 'Variant SKUs must all be different.']);
        }

        if ($skus->isNotEmpty()) {
            $usedByVariant = ProductVariant::whereIn('sku', $skus)
                ->when($product, fn ($q) => $q->where('product_id', '!=', $product->id))
                ->exists();

            $usedByProduct = Product::whereIn('sku', $skus)
                ->when($product, fn ($q) => $q->where('id', '!=', $product->id))
                ->exists();

            if ($usedByVariant || $usedByProduct) {
                throw ValidationException::withMessages(['variants' => 'One of the variant SKUs is already in use.']);
            }
        }

        return $clean;
    }

    private function syncVariants(Product $product, array $variants): void
    {
        $product->variants()->update(['sku' => null]);

        $existing = $product->variants()->get()->mapWithKeys(
            fn ($v) => [$this->variantKey($v->options) => $v]
        );

        $keep = [];

        foreach ($variants as $row) {
            $key = $this->variantKey($row['options']);

            if ($existing->has($key)) {
                $variant = $existing[$key];
                $variant->update([
                    'sku'      => $row['sku'],
                    'price'    => $row['price'],
                    'quantity' => $row['quantity'],
                ]);
            } else {
                $variant = $product->variants()->create($row);
            }

            $keep[] = $variant->id;
        }

        $product->variants()->whereNotIn('id', $keep)->delete();
    }

    private function variantKey(array $options): string
    {
        ksort($options);

        return json_encode($options);
    }
}