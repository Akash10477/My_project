<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryAttribute extends Model
{
   protected $fillable = ['category_id', 'name', 'type', 'options', 'is_required'];

protected $casts = [
    'options'     => 'array',
    'is_required' => 'boolean',
];
}
