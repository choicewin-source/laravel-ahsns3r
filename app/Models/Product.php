<?php
// ✅ إصلاح كامل لنموذج Product

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
        'brand_id',
        'category_id',
        'sub_category_id',
        'model',
        'specifications',
        'image',
        'gallery',
        'is_active',
        'is_featured',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'specifications' => 'array',
        'gallery' => 'array',
        'sort_order' => 'integer',
    ];

    // ✅ العلاقات الأساسية
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subCategory(): BelongsTo
    {
        return $this->belongsTo(SubCategory::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(ProductEntry::class);
    }

    public function activeEntries(): HasMany
    {
        return $this->entries()->where('status', 'approved');
    }

    // ✅ إصلاح علاقة cheapestEntry
    public function cheapestEntry(): HasOne
    {
        return $this->hasOne(ProductEntry::class)
            ->ofMany(['price' => 'min'], function ($query) {
                $query->where('status', 'approved');
            });
    }

    // ✅ Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhereHas('brand', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
    }

    // ✅ Attributes
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/default-product.png');
    }

    public function getGalleryUrlsAttribute()
    {
        if (empty($this->gallery)) {
            return [];
        }

        return collect($this->gallery)->map(function ($image) {
            return asset('storage/' . $image);
        })->toArray();
    }

    public function getMinPriceAttribute()
    {
        return $this->cheapestEntry ? $this->cheapestEntry->price : 0;
    }

    public function getMaxPriceAttribute()
    {
        $max = $this->activeEntries()->orderBy('price', 'desc')->first();
        return $max ? $max->price : 0;
    }

    public function getAveragePriceAttribute()
    {
        $avg = $this->activeEntries()->avg('price');
        return $avg ? round($avg, 2) : 0;
    }

    public function getCitiesAttribute()
    {
        return $this->activeEntries()
            ->with('city:id,name')
            ->get()
            ->pluck('city')
            ->unique('id')
            ->values();
    }
}