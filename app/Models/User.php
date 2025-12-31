<?php
// ✅ تم تحديث نموذج User بإضافة الحقول والعلاقات الجديدة

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'verification_code',
        'is_active',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'verification_code',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function shop()
    {
        return $this->hasOne(Shop::class);
    }
    
    public function entries()
    {
        return $this->hasMany(ProductEntry::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isShopOwner()
    {
        return $this->role === 'shop';
    }

    public function isRegularUser()
    {
        return $this->role === 'user';
    }

    public function hasShop()
    {
        return $this->shop()->exists();
    }

    public function getApprovedEntriesCountAttribute()
    {
        return $this->entries()->where('status', 'approved')->count();
    }

    public function getPendingEntriesCountAttribute()
    {
        return $this->entries()->where('status', 'pending')->count();
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return asset('storage/' . $this->avatar);
        }
        
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=e11d48&color=fff&bold=true';
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeAdmins($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeShopOwners($query)
    {
        return $query->where('role', 'shop');
    }

    public function scopeRegularUsers($query)
    {
        return $query->where('role', 'user');
    }

    public function canAddEntries()
    {
        return $this->is_active && ($this->isAdmin() || $this->isShopOwner() || $this->isRegularUser());
    }
}