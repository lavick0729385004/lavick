<?php

namespace App\Livewire\Inventory;

use App\Models\InventoryBatch;
use App\Models\InventoryItem;
use App\Models\StockMovement;
use Livewire\Component;

class StockAdjustment extends Component
{
    public InventoryItem $item;

    public int $adjustmentQuantity = 0;
    public string $adjustmentType = 'adjustment';
    public string $reason = '';

    public function rules(): array
    {
        return [
            'adjustmentQuantity' => 'required|integer|not_in:0',
            'adjustmentType' => 'required|in:adjustment,transfer,damage,loss',
            'reason' => 'required|string|max:255',
        ];
    }

    public function adjustStock(): void
    {
        $this->validate();

        // Update item stock
        $this->item->increment('current_stock', $this->adjustmentQuantity);

        // Create stock movement record
        StockMovement::create([
            'inventory_item_id' => $this->item->id,
            'movement_type' => $this->adjustmentType,
            'quantity' => $this->adjustmentQuantity,
            'reason' => $this->reason,
            'performed_by' => auth()->id(),
        ]);

        $this->dispatch('notify', message: 'Stock adjusted successfully');
        $this->reset();
        $this->dispatch('refreshStock');
    }

    public function render()
    {
        return view('livewire.inventory.stock-adjustment');
    }
}
