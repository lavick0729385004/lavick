<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientInsurance extends Model
{
    use HasFactory;

    protected $table = 'patient_insurance';

    protected $fillable = [
        'patient_id',
        'insurance_company_id',
        'scheme_id',
        'member_number',
        'policy_number',
        'principal_member_name',
        'relationship',
        'valid_from',
        'valid_to',
        'coverage_limit',
        'utilized_amount',
        'status',
        'card_photo',
    ];

    protected $casts = [
        'valid_from' => 'date',
        'valid_to' => 'date',
        'coverage_limit' => 'float',
        'utilized_amount' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    public function scheme(): BelongsTo
    {
        return $this->belongsTo(InsuranceScheme::class, 'scheme_id');
    }

    public function preauthorizations(): HasMany
    {
        return $this->hasMany(InsurancePreauthorization::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(InsuranceClaim::class);
    }

    public function getAvailableCoverageAttribute(): float
    {
        return max(0, $this->coverage_limit - $this->utilized_amount);
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->status === 'active' && $this->valid_to >= now()->date;
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active')
            ->where('valid_to', '>=', now()->date);
    }

    public function scopeByPatient(Builder $query, int $patientId): Builder
    {
        return $query->where('patient_id', $patientId);
    }
}
