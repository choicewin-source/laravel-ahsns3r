<?php
// ✅ نموذج Setting (تأكد من وجوده)

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'name',
        'value',
        'type',
        'description',
        'group',
        'is_public',
        'sort_order',
    ];

    protected $casts = [
        'is_public' => 'boolean',
        'sort_order' => 'integer',
    ];

    public static function getValue($key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        
        if (!$setting) {
            return $default;
        }

        return match ($setting->type) {
            'boolean' => $setting->value === '1' || $setting->value === true,
            'number' => (int) $setting->value,
            'json' => json_decode($setting->value, true) ?? [],
            default => $setting->value,
        };
    }

    public static function setValue($key, $value)
    {
        $setting = static::where('key', $key)->first();
        
        if (!$setting) {
            return false;
        }

        $setting->update(['value' => $value]);
        return true;
    }

    public static function createOrUpdate($key, $data)
    {
        return static::updateOrCreate(
            ['key' => $key],
            $data
        );
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('group')->orderBy('sort_order')->orderBy('name');
    }

    public function getFormattedValueAttribute()
    {
        return match ($this->type) {
            'boolean' => $this->value ? 'نعم' : 'لا',
            'image' => '<img src="' . asset('storage/' . $this->value) . '" class="w-16 h-16 rounded">',
            default => $this->value,
        };
    }
}