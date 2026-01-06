<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InsuranceScheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'insurance_company_id',
        'scheme_name',
        'scheme_type',
        'coverage_percentage',
        'max_coverage_amount',
        'requires_preauthorization',
        'is_active',
    ];

    protected $casts = [
        'coverage_percentage' => 'float',
        'max_coverage_amount' => 'float',
        'requires_preauthorization' => 'boolean',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function insuranceCompany(): BelongsTo
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    public function patientInsurances(): HasMany
    {
        return $this->hasMany(PatientInsurance::class, 'scheme_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
