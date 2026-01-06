<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRoleHistory extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'role_id', 'assigned_by', 'assigned_at',
        'revoked_by', 'revoked_at', 'reason',
    ];

    protected $casts = [
        'assigned_at' => 'datetime',
        'revoked_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function role()
    {
        return $this->belongsTo(\Spatie\Permission\Models\Role::class);
    }

    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function revokedBy()
    {
        return $this->belongsTo(User::class, 'revoked_by');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeActive($query)
    {
        return $query->whereNull('revoked_at');
    }
}
