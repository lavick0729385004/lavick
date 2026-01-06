<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Drug extends Model
{
    use HasFactory;

    protected $fillable = [
        'drug_code',
        'name',
        'generic_name',
        'category_id',
        'drug_type',
        'strength',
        'unit',
        'manufacturer',
        'requires_prescription',
        'controlled_substance',
        'reorder_level',
        'storage_instructions',
        'side_effects',
        'contraindications',
        'is_active',
    ];

    protected $casts = [
        'requires_prescription' => 'boolean',
        'controlled_substance' => 'boolean',
        'is_active' => 'boolean',
        'side_effects' => 'json',
        'contraindications' => 'json',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $model) {
            if (!$model->drug_code) {
                $lastDrug = self::latest('id')->first();
                $nextNumber = ($lastDrug?->id ?? 0) + 1;
                $model->drug_code = 'DRG-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DrugCategory::class);
    }

    public function interactions(): HasMany
    {
        return $this->hasMany(DrugInteraction::class);
    }

    public function interactsWith(): HasMany
    {
        return $this->hasMany(DrugInteraction::class, 'interacts_with_drug_id');
    }

    public function prescriptionItems(): HasMany
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function inventoryItem(): HasMany
    {
        return $this->hasMany(InventoryItem::class);
    }

    public function getFullNameAttribute(): string
    {
        return "{$this->name} {$this->strength}{$this->unit}";
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeRequiresPrescription(Builder $query): Builder
    {
        return $query->where('requires_prescription', true);
    }

    public function scopeControlledSubstances(Builder $query): Builder
    {
        return $query->where('controlled_substance', true);
    }

    public function scopeByCategory(Builder $query, int $categoryId): Builder
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeSearch(Builder $query, string $term): Builder
    {
        return $query->where('name', 'like', "%{$term}%")
            ->orWhere('generic_name', 'like', "%{$term}%")
            ->orWhere('drug_code', 'like', "%{$term}%");
    }
}
