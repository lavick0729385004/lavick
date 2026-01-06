<?php

namespace App\Livewire\Inventory;

use App\Models\InventoryBatch;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use Livewire\Component;

class GoodsReceiving extends Component
{
    public PurchaseOrder $purchaseOrder;
    public array $receivedQuantities = [];

    public function mount(): void
    {
        foreach ($this->purchaseOrder->items as $item) {
            $this->receivedQuantities[$item->id] = $item->quantity_ordered - $item->quantity_received;
        }
    }

    public function receiveGoods(): void
    {
        $totalReceived = 0;
        $allReceived = true;

        foreach ($this->purchaseOrder->items as $item) {
            $received = $this->receivedQuantities[$item->id] ?? 0;
            $item->update(['quantity_received' => $received]);
            $totalReceived += $received;

            if ($received < $item->quantity_ordered) {
                $allReceived = false;
            }

            // Create batch record if not exists
            if ($received > 0) {
                InventoryBatch::create([
                    'inventory_item_id' => $item->inventory_item_id,
                    'batch_number' => 'BATCH-' . uniqid(),
                    'quantity' => $received,
                    'quantity_remaining' => $received,
                    'unit_cost' => $item->unit_cost,
                    'supplier_id' => $this->purchaseOrder->supplier_id,
                    'received_date' => now(),
                    'received_by' => auth()->id(),
                ]);

                // Update inventory item stock
                $item->inventoryItem->increment('current_stock', $received);
            }
        }

        $status = $allReceived ? 'received' : 'partial';
        $this->purchaseOrder->update(['status' => $status]);

        $this->dispatch('notify', message: 'Goods received successfully');
        $this->redirect('/inventory/purchase-orders');
    }

    public function render()
    {
        return view('livewire.inventory.goods-receiving', [
            'poItems' => $this->purchaseOrder->items()->with('inventoryItem')->get(),
        ]);
    }
}
