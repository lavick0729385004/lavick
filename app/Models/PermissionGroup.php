<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionGroup extends Model
{
    protected $fillable = ['name', 'description', 'module', 'sort_order'];

    public function scopeByModule($query, $module)
    {
        return $query->where('module', $module)->orderBy('sort_order');
    }
}
