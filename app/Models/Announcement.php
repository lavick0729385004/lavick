<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'title', 'content', 'type', 'target_roles', 'target_departments',
        'start_date', 'end_date', 'is_pinned', 'created_by',
    ];

    protected $casts = [
        'target_roles' => 'json',
        'target_departments' => 'json',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_pinned' => 'boolean',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeActive($query)
    {
        return $query->where('start_date', '<=', now()->date())
            ->where(function ($q) {
                $q->whereNull('end_date')
                    ->orWhere('end_date', '>=', now()->date());
            });
    }

    public function scopePinned($query)
    {
        return $query->where('is_pinned', true);
    }
}
