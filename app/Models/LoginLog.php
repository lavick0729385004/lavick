<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id', 'email_attempted', 'ip_address', 'user_agent', 'location',
        'status', 'failure_reason', 'logged_in_at', 'logged_out_at', 'session_duration_minutes',
    ];

    protected $casts = [
        'location' => 'json',
        'logged_in_at' => 'datetime',
        'logged_out_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', 'success');
    }

    public function scopeFailed($query)
    {
        return $query->where('status', 'failed');
    }

    public function scopeBlocked($query)
    {
        return $query->where('status', 'blocked');
    }

    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByEmail($query, $email)
    {
        return $query->where('email_attempted', $email);
    }

    public function scopeRecentAttempts($query, $minutes = 60)
    {
        return $query->where('logged_in_at', '>=', now()->subMinutes($minutes));
    }
}
