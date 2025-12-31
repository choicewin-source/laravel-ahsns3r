<?php
// ✅ تأكيد نموذج ProductEntry

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductEntry extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'featured_until' => 'datetime',
    ];

    // تأكد من أن هذه العلاقات موجودة بشكل صحيح
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function shop(): BelongsTo
    {
        return $this->belongsTo(Shop::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeNewCondition($query)
    {
        return $query->where('condition', 'new');
    }

    public function scopeUsedCondition($query)
    {
        return $query->where('condition', 'used');
    }

    public function getShopNameDisplayAttribute()
    {
        if ($this->shop) {
            return $this->shop->name;
        }
        return $this->manual_shop_name ?? 'غير محدد';
    }

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return null;
    }

    public function getConditionLabelAttribute()
    {
        return match($this->condition) {
            'new' => 'جديد',
            'used' => 'مستعمل',
            default => $this->condition,
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => '⏳ قيد المراجعة',
            'approved' => '✅ معتمد',
            'rejected' => '❌ مرفوض',
            default => $this->status,
        };
    }

    public function isFeaturedActive()
    {
        if (!$this->is_featured) {
            return false;
        }
        
        if ($this->featured_until && $this->featured_until->isPast()) {
            return false;
        }
        
        return true;
    }
}