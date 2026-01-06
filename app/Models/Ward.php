<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ward extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'department_id',
        'ward_type',
        'total_beds',
        'available_beds',
        'daily_rate',
    ];

    /**
     * @var array<int, string>
     */
    protected $casts = [
        'total_beds' => 'integer',
        'available_beds' => 'integer',
        'daily_rate' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the department
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get all beds in this ward
     */
    public function beds(): HasMany
    {
        return $this->hasMany(Bed::class);
    }

    /**
     * Get all visits in this ward
     */
    public function visits(): HasMany
    {
        return $this->hasMany(Visit::class);
    }

    /**
     * Get occupied bed count
     */
    public function getOccupiedBedsAttribute(): int
    {
        return $this->total_beds - $this->available_beds;
    }

    /**
     * Get occupancy percentage
     */
    public function getOccupancyPercentageAttribute(): float
    {
        if ($this->total_beds === 0) {
            return 0;
        }

        return round(($this->occupied_beds / $this->total_beds) * 100, 2);
    }

    /**
     * Scope for filtering by department
     */
    public function scopeForDepartment(Builder $query, int $departmentId): Builder
    {
        return $query->where('department_id', $departmentId);
    }

    /**
     * Scope for filtering by ward type
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('ward_type', $type);
    }

    /**
     * Scope for wards with available beds
     */
    public function scopeWithAvailableBeds(Builder $query): Builder
    {
        return $query->where('available_beds', '>', 0);
    }

    /**
     * Scope for searching by name
     */
    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where('name', 'like', "%{$term}%");
    }
}
