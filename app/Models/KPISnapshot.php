<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KPISnapshot extends Model
{
    protected $fillable = [
        'kpi_definition_id',
        'value',
        'period_type',
        'period_date',
        'branch_id',
        'department_id',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'period_date' => 'date',
    ];

    public function kpiDefinition(): BelongsTo
    {
        return $this->belongsTo(KPIDefinition::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function scopeByPeriod($query, $type)
    {
        return $query->where('period_type', $type);
    }

    public function scopeByDate($query, $date)
    {
        return $query->where('period_date', $date);
    }
}
