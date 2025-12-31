<?php
// ✅ تحديث نموذج SubCategory

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubCategory extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'icon',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function brands(): HasMany
    {
        return $this->hasMany(Brand::class);
    }

    public function activeBrands(): HasMany
    {
        return $this->brands()->where('is_active', true);
    }

    public function products()
    {
        return $this->hasManyThrough(
            Product::class,
            Brand::class,
            'sub_category_id',
            'brand_id',
            'id',
            'id'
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

    public function getBrandsCountAttribute()
    {
        return $this->brands()->count();
    }

    public function getProductsCountAttribute()
    {
        return $this->products()->count();
    }

    public function getActiveBrandsCountAttribute()
    {
        return $this->activeBrands()->count();
    }

    public function getUrlAttribute()
    {
        return route('category.show', $this->category->slug) . '?subcategory_id=' . $this->id;
    }

    public function getIconClassAttribute()
    {
        return "fa-solid {$this->icon}";
    }
}