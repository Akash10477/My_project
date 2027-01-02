<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryAttribute extends Model
{
    protected $fillable = ['category_id', 'name', 'type', 'options', 'is_required', 'is_variant'];

    protected $casts = [
        'options'     => 'array',
        'is_required' => 'boolean',
        'is_variant'  => 'boolean',
    ];
}