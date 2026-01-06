<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'employee_id',
        'specialization',
        'qualification',
        'license_number',
        'consultation_fee',
        'available_days',
        'available_hours',
        'status',
    ];

    /**
     * @var array<int, string>
     */
    protected $casts = [
        'available_days' => 'json',
        'available_hours' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all appointments for this doctor
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get all visits where this doctor is attending
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class, 'attending_doctor_id');
    }

    /**
     * Get the full name attribute
     */
    public function getFullNameAttribute(): string
    {
        return $this->user->name;
    }

    /**
     * Scope for active doctors
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for filtering by specialization
     */
    public function scopeBySpecialization(Builder $query, string $specialization): Builder
    {
        return $query->where('specialization', $specialization);
    }

    /**
     * Scope for filtering by status
     */
    public function scopeByStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for searching by name or employee ID
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->whereHas('user', function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%");
        })->orWhere('employee_id', 'like', "%{$term}%");
    }
}
