<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'auditable_type', 'auditable_id', 'event', 'old_values',
        'new_values', 'ip_address', 'user_agent', 'url', 'method', 'tags',
    ];

    protected $casts = [
        'old_values' => 'json',
        'new_values' => 'json',
        'tags' => 'json',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeByModel($query, $modelClass)
    {
        return $query->where('auditable_type', $modelClass);
    }

    public function scopeByEvent($query, $event)
    {
        return $query->where('event', $event);
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where('auditable_type', 'like', "%{$search}%")
            ->orWhere('event', 'like', "%{$search}%")
            ->orWhere('url', 'like', "%{$search}%");
    }

    public function getAuditableAttribute()
    {
        return app($this->auditable_type)->find($this->auditable_id);
    }
}
