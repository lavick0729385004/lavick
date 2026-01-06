<?php

namespace App\Livewire\Inventory;

use App\Models\PurchaseOrder;
use Livewire\Component;
use Livewire\WithPagination;

class PurchaseOrderIndex extends Component
{
    use WithPagination;

    public string $statusFilter = '';
    public string $search = '';

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function approvePO(PurchaseOrder $po): void
    {
        $po->update([
            'status' => 'sent',
            'approved_by' => auth()->id(),
        ]);
        $this->dispatch('notify', message: 'Purchase order approved');
    }

    public function render()
    {
        $orders = PurchaseOrder::query()
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->search, fn($q) => 
                $q->where('po_number', 'like', "%{$this->search}%")
                    ->orWhereHas('supplier', fn($sq) => $sq->where('name', 'like', "%{$this->search}%"))
            )
            ->with('supplier', 'items')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('livewire.inventory.purchase-order-index', [
            'orders' => $orders,
            'statuses' => ['draft', 'sent', 'partial', 'received', 'cancelled'],
        ]);
    }
}
