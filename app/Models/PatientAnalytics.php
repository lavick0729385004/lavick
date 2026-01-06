<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientAnalytics extends Model
{
    protected $table = 'patient_analytics';

    protected $fillable = [
        'patient_id',
        'total_visits',
        'total_spent',
        'last_visit_date',
        'avg_visit_value',
        'primary_department',
        'primary_doctor_id',
        'risk_score',
        'churn_probability',
        'lifetime_value',
    ];

    protected $casts = [
        'total_spent' => 'decimal:2',
        'avg_visit_value' => 'decimal:2',
        'lifetime_value' => 'decimal:2',
        'risk_score' => 'decimal:2',
        'churn_probability' => 'decimal:2',
        'last_visit_date' => 'date',
    ];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function primaryDoctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'primary_doctor_id');
    }

    public function scopeHighRisk($query)
    {
        return $query->where('risk_score', '>', 70);
    }

    public function scopeChurnRisk($query)
    {
        return $query->where('churn_probability', '>', 60);
    }
}
