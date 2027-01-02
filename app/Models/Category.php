<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'parent_id'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function fields()
    {
        return $this->hasMany(CategoryAttribute::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    
    public function allFields()
    {
        $ids = array_filter([$this->parent_id, $this->id]);

        return CategoryAttribute::whereIn('category_id', $ids)
            ->get()
            ->sortBy(fn ($f) => [$f->category_id === $this->id ? 1 : 0, $f->id])
            ->values();
    }


    public function relatedIds(): array
    {
        return collect([$this->id, $this->parent_id])
            ->merge($this->children()->pluck('id'))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }
}