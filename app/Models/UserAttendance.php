<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAttendance extends Model
{
    protected $fillable = [
        'user_id', 'shift_id', 'date', 'clock_in', 'clock_out',
        'clock_in_location', 'clock_out_location', 'status', 'notes', 'approved_by',
    ];

    protected $casts = [
        'date' => 'date',
        'clock_in' => 'datetime',
        'clock_out' => 'datetime',
        'clock_in_location' => 'json',
        'clock_out_location' => 'json',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function shift()
    {
        return $this->belongsTo(UserShift::class, 'shift_id');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function getDurationAttribute()
    {
        if ($this->clock_in && $this->clock_out) {
            return $this->clock_in->diffInMinutes($this->clock_out);
        }
        return 0;
    }
}
