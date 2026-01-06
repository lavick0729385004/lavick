<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InventoryBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'inventory_item_id',
        'batch_number',
        'quantity',
        'quantity_remaining',
        'unit_cost',
        'selling_price',
        'manufacture_date',
        'expiry_date',
        'supplier_id',
        'received_date',
        'received_by',
    ];

    protected $casts = [
        'manufacture_date' => 'date',
        'expiry_date' => 'date',
        'received_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function inventoryItem(): BelongsTo
    {
        return $this->belongsTo(InventoryItem::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function receivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function dispensingLogs(): HasMany
    {
        return $this->hasMany(DispensingLog::class);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date <= now()->date;
    }

    public function getIsExpiringAttribute(): bool
    {
        return $this->expiry_date <= now()->addDays(30)->date && !$this->is_expired;
    }

    public function getDaysToExpiryAttribute(): int
    {
        return now()->diffInDays($this->expiry_date);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('quantity_remaining', '>', 0);
    }

    public function scopeExpired(Builder $query): Builder
    {
        return $query->where('expiry_date', '<=', now()->date);
    }

    public function scopeExpiring(Builder $query, int $daysAhead = 30): Builder
    {
        return $query->where('expiry_date', '<=', now()->addDays($daysAhead)->date)
            ->where('expiry_date', '>', now()->date);
    }

    public function scopeBySupplier(Builder $query, int $supplierId): Builder
    {
        return $query->where('supplier_id', $supplierId);
    }

    public function scopeByBatchNumber(Builder $query, string $batchNumber): Builder
    {
        return $query->where('batch_number', $batchNumber);
    }
}
