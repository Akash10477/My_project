<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
protected $fillable = ['name', 'price', 'quantity', 'image', 'category_id', 'specs'];

protected $casts = [
    'specs' => 'array',
];

public function category()
{
    return $this->belongsTo(Category::class);
}
}
