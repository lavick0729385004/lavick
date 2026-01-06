<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserShift extends Model
{
    protected $fillable = [
        'user_id', 'shift_name', 'start_time', 'end_time',
        'days_of_week', 'effective_from', 'effective_to', 'is_active',
    ];

    protected $casts = [
        'days_of_week' => 'json',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function attendance()
    {
        return $this->hasMany(UserAttendance::class, 'shift_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('effective_from', '<=', now()->date())
            ->where(function ($q) {
                $q->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', now()->date());
            });
    }
}
