<?php

namespace App\Livewire\Inventory;

use App\Models\InventoryItem;
use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Livewire\Component;

class PurchaseOrderForm extends Component
{
    public ?PurchaseOrder $po = null;

    public int $supplierId = 0;
    public array $items = [];
    public string $notes = '';

    public function mount(PurchaseOrder $po = null): void
    {
        if ($this->po) {
            $this->supplierId = $this->po->supplier_id;
            $this->items = $this->po->items->map(fn($item) => [
                'inventory_item_id' => $item->inventory_item_id,
                'quantity' => $item->quantity_ordered,
                'unit_cost' => $item->unit_cost,
            ])->toArray();
            $this->notes = $this->po->notes;
        } else {
            $this->items = [['inventory_item_id' => 0, 'quantity' => 0, 'unit_cost' => 0]];
        }
    }

    public function addItem(): void
    {
        $this->items[] = ['inventory_item_id' => 0, 'quantity' => 0, 'unit_cost' => 0];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function rules(): array
    {
        return [
            'supplierId' => 'required|exists:suppliers,id',
            'items' => 'required|array|min:1',
            'items.*.inventory_item_id' => 'required|exists:inventory_items,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_cost' => 'required|numeric|min:0',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $subtotal = collect($this->items)
            ->sum(fn($item) => $item['quantity'] * $item['unit_cost']);
        $tax = $subtotal * 0.1;
        $total = $subtotal + $tax;

        if ($this->po) {
            $this->po->update([
                'supplier_id' => $this->supplierId,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'notes' => $this->notes,
            ]);

            $this->po->items()->delete();
        } else {
            $this->po = PurchaseOrder::create([
                'supplier_id' => $this->supplierId,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'notes' => $this->notes,
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);
        }

        foreach ($this->items as $item) {
            $this->po->items()->create([
                'inventory_item_id' => $item['inventory_item_id'],
                'quantity_ordered' => $item['quantity'],
                'unit_cost' => $item['unit_cost'],
                'total_cost' => $item['quantity'] * $item['unit_cost'],
            ]);
        }

        $this->dispatch('notify', message: 'Purchase order saved');
        $this->redirect('/inventory/purchase-orders');
    }

    public function render()
    {
        return view('livewire.inventory.purchase-order-form', [
            'suppliers' => Supplier::active()->get(),
            'inventoryItems' => InventoryItem::active()->get(),
        ]);
    }
}
