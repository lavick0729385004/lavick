<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MedicalHistory extends Model
{
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'patient_id',
        'condition_type',
        'condition_name',
        'severity',
        'diagnosis_date',
        'notes',
        'is_active',
    ];

    /**
     * @var array<int, string>
     */
    protected $casts = [
        'diagnosis_date' => 'date',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the patient
     */
    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    /**
     * Scope for active conditions
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for filtering by condition type
     */
    public function scopeByType(Builder $query, string $type): Builder
    {
        return $query->where('condition_type', $type);
    }

    /**
     * Scope for filtering by patient
     */
    public function scopeForPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }

    /**
     * Scope for filtering by severity
     */
    public function scopeBySeverity(Builder $query, string $severity): Builder
    {
        return $query->where('severity', $severity);
    }

    /**
     * Get allergies only
     */
    public function scopeAllergies(Builder $query): Builder
    {
        return $query->where('condition_type', 'allergy');
    }

    /**
     * Get chronic conditions only
     */
    public function scopeChronicConditions(Builder $query): Builder
    {
        return $query->where('condition_type', 'chronic');
    }
}
