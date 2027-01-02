<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'description', 'category_id', 'price', 'sale_price',
        'sku', 'status', 'quantity', 'image', 'specs',
    ];

    protected $casts = [
        'specs' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    public function hasVariants(): bool
    {
        return $this->relationLoaded('variants')
            ? $this->variants->isNotEmpty()
            : $this->variants()->exists();
    }

    public function isOnSale(): bool
    {
        return $this->sale_price && $this->sale_price < $this->price;
    }

   
    public function priceFor(?ProductVariant $variant = null): int
    {
        if ($variant && $variant->price) {
            return $variant->price;
        }

        return $this->sale_price ?: $this->price;
    }

    public function priceRange(): array
    {
        if (!$this->hasVariants()) {
            $price = $this->priceFor();

            return [$price, $price];
        }

        $prices = $this->variants->map(fn ($v) => $this->priceFor($v));

        return [$prices->min(), $prices->max()];
    }
}