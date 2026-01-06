<?php

namespace App\Console\Commands;

use App\Models\InventoryBatch;
use App\Models\StockMovement;
use Illuminate\Console\Command;

class CheckExpiryItemsCommand extends Command
{
    protected $signature = 'inventory:check-expiry';
    protected $description = 'Check for expired and expiring soon inventory items';

    public function handle(): int
    {
        // Find expired batches
        $expiredBatches = InventoryBatch::where('expiry_date', '<', now()->date)->get();

        foreach ($expiredBatches as $batch) {
            // Log as expired movement
            if ($batch->quantity_remaining > 0) {
                StockMovement::create([
                    'inventory_item_id' => $batch->inventory_item_id,
                    'batch_id' => $batch->id,
                    'movement_type' => 'expired',
                    'quantity' => -$batch->quantity_remaining,
                    'reason' => 'Automatic expiry removal',
                    'performed_by' => 1, // System user
                ]);

                // Remove from stock
                $batch->inventory_item->decrement('current_stock', $batch->quantity_remaining);
                $batch->update(['quantity_remaining' => 0]);

                $this->info("Removed expired batch {$batch->batch_number}");
            }
        }

        // Find expiring soon batches (within 30 days)
        $expiringBatches = InventoryBatch::where('expiry_date', '<=', now()->addDays(30)->date)
            ->where('expiry_date', '>', now()->date)
            ->count();

        $this->info("Found {$expiringBatches} batches expiring within 30 days");

        return 0;
    }
}
