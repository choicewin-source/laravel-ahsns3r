<?php
// ✅ نموذج Shop (تأكد من وجوده)

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shop extends Model
{
    protected $fillable = [
        'user_id',
        'city_id',
        'name',
        'slug',
        'phone',
        'whatsapp',
        'address',
        'description',
        'working_hours',
        'location_link',
        'logo',
        'cover',
        'is_verified',
        'is_approved',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function entries(): HasMany
    {
        return $this->hasMany(ProductEntry::class);
    }

    public function approvedEntries(): HasMany
    {
        return $this->entries()->where('status', 'approved');
    }

    public function getLogoUrlAttribute()
    {
        if ($this->logo) {
            return asset('storage/' . $this->logo);
        }
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=e11d48&color=fff';
    }

    public function getCoverUrlAttribute()
    {
        if ($this->cover) {
            return asset('storage/' . $this->cover);
        }
        return null;
    }

    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getEntriesCountAttribute()
    {
        return $this->entries()->count();
    }

    public function getApprovedEntriesCountAttribute()
    {
        return $this->approvedEntries()->count();
    }

    public function getUrlAttribute()
    {
        return route('shop.show', $this->slug);
    }

    public function getContactInfoAttribute()
    {
        return [
            'phone' => $this->phone,
            'whatsapp' => $this->whatsapp,
            'address' => $this->address,
        ];
    }
}