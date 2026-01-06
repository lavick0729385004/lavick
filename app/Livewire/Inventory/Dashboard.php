<?php

namespace App\Livewire\Inventory;

use App\Models\InventoryBatch;
use App\Models\InventoryItem;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $lowStockItems = InventoryItem::lowStock()->count();
        $expiringItems = InventoryBatch::expiring(30)->count();
        $expiredItems = InventoryBatch::expired()->count();
        $totalValue = InventoryBatch::active()
            ->selectRaw('SUM(quantity_remaining * unit_cost) as value')
            ->value('value') ?? 0;

        return view('livewire.inventory.dashboard', [
            'lowStockItems' => $lowStockItems,
            'expiringItems' => $expiringItems,
            'expiredItems' => $expiredItems,
            'totalValue' => $totalValue,
        ]);
    }
}
