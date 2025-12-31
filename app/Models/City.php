<?php
// ✅ نموذج City (تأكد من وجوده)

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class City extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function shops(): HasMany
    {
        return $this->hasMany(Shop::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(ProductEntry::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function getActiveShopsCountAttribute()
    {
        return $this->shops()->where('is_approved', true)->count();
    }

    public function getActiveEntriesCountAttribute()
    {
        return $this->entries()->where('status', 'approved')->count();
    }

    public function getUrlAttribute()
    {
        return route('product.search', ['city_id' => $this->id]);
    }
}