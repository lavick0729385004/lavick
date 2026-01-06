<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InsuranceCompany extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_code',
        'name',
        'contact_email',
        'contact_phone',
        'address',
        'contract_start',
        'contract_end',
        'credit_limit',
        'current_balance',
        'payment_terms_days',
        'is_active',
    ];

    protected $casts = [
        'contract_start' => 'date',
        'contract_end' => 'date',
        'credit_limit' => 'float',
        'current_balance' => 'float',
        'is_active' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (!$model->company_code) {
                $model->company_code = strtoupper(substr($model->name, 0, 3)) . '-' . uniqid();
            }
        });
    }

    public function schemes(): HasMany
    {
        return $this->hasMany(InsuranceScheme::class);
    }

    public function patientInsurances(): HasMany
    {
        return $this->hasMany(PatientInsurance::class);
    }

    public function claims(): HasMany
    {
        return $this->hasMany(InsuranceClaim::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(InsurancePayment::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getOutstandingBalanceAttribute(): float
    {
        return $this->credit_limit - $this->current_balance;
    }
}
