<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'branch_code', 'name', 'address', 'city', 'county', 'phone', 'email',
        'is_main', 'is_active', 'manager_id', 'opening_time', 'closing_time',
    ];

    protected $casts = [
        'is_main' => 'boolean',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function (self $branch) {
            if (!$branch->branch_code) {
                $lastBranch = self::latest('id')->first();
                $nextNumber = ($lastBranch?->id ?? 0) + 1;
                $branch->branch_code = 'BRN-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeMain($query)
    {
        return $query->where('is_main', true);
    }
}
