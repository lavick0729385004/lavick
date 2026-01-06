<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KPIDefinition extends Model
{
    protected $table = 'kpi_definitions';

    protected $fillable = [
        'name',
        'code',
        'description',
        'calculation_query',
        'target_value',
        'unit',
        'trend_direction',
        'category',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'target_value' => 'decimal:2',
    ];

    public function snapshots(): HasMany
    {
        return $this->hasMany(KPISnapshot::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function latestSnapshot()
    {
        return $this->snapshots()->latest('period_date')->first();
    }
}
