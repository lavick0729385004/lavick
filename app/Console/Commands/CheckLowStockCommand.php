<?php

namespace App\Console\Commands;

use App\Models\InventoryItem;
use Illuminate\Console\Command;

class CheckLowStockCommand extends Command
{
    protected $signature = 'inventory:check-low-stock';
    protected $description = 'Check for low stock items and create reorder alerts';

    public function handle(): int
    {
        $lowStockItems = InventoryItem::lowStock()->get();

        foreach ($lowStockItems as $item) {
            $this->warn("LOW STOCK: {$item->name} - Current: {$item->current_stock}, Reorder Level: {$item->reorder_level}");

            // TODO: Send notification to procurement team
            // Notification::route('mail', 'procurement@hospital.local')
            //     ->notify(new LowStockAlert($item));
        }

        $this->info("Checked {$lowStockItems->count()} low stock items");

        return 0;
    }
}
