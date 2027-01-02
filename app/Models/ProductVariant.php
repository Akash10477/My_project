<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $fillable = ['product_id', 'sku', 'options', 'price', 'quantity'];

    protected $casts = [
        'options' => 'array',
    ];
}