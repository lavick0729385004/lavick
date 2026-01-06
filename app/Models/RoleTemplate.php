<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleTemplate extends Model
{
    protected $fillable = ['name', 'description', 'permissions', 'is_system'];

    protected $casts = [
        'permissions' => 'json',
        'is_system' => 'boolean',
    ];

    public function scopeSystem($query)
    {
        return $query->where('is_system', true);
    }
}
