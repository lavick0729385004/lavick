<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['group', 'key', 'value', 'type', 'description', 'is_public'];

    protected $casts = [
        'value' => 'json',
        'is_public' => 'boolean',
    ];

    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public static function get($group, $key, $default = null)
    {
        $setting = self::where('group', $group)->where('key', $key)->first();
        return $setting?->value ?? $default;
    }

    public static function set($group, $key, $value, $type = 'json')
    {
        return self::updateOrCreate(
            ['group' => $group, 'key' => $key],
            ['value' => $value, 'type' => $type]
        );
    }
}
