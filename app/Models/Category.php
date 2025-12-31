<?php
// ✅ تحديث نموذج Category

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function subCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class);
    }

    public function activeSubCategories(): HasMany
    {
        return $this->hasMany(SubCategory::class)->where('is_active', true);
    }

    // تحديث هذه العلاقة
    public function products()
    {
        return $this->hasManyThrough(
            Product::class,
            Brand::class,
            'category_id', // Foreign key on Brand table
            'brand_id', // Foreign key on Product table
            'id', // Local key on Category table
            'id' // Local key on Brand table
        );
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }

    public function getActiveSubCategoriesCountAttribute()
    {
        return $this->activeSubCategories()->count();
    }

    public function getUrlAttribute()
    {
        return route('category.show', $this->slug);
    }

    public function getIconClassAttribute()
    {
        return "fa-solid {$this->icon}";
    }
}