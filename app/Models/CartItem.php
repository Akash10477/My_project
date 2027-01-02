<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['user_id', 'product_id', 'variant_id', 'quantity'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function variant()
    {
        return $this->belongsTo(ProductVariant::class);
    }

    public function getStockAttribute(): int
    {
        if ($this->product->hasVariants()) {
            return $this->variant ? $this->variant->quantity : 0;
        }

        return $this->product->quantity;
    }

    public function getUnitPriceAttribute(): int
    {
        return $this->product->priceFor($this->variant);
    }

    public function getIsAvailableAttribute(): bool
    {
        return $this->product->status === 'active' && $this->stock > 0;
    }

    public function getLabelAttribute(): ?string
    {
        return $this->variant?->label;
    }
}