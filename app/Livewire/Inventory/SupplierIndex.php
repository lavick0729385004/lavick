<?php

namespace App\Livewire\Inventory;

use App\Models\Supplier;
use Livewire\Component;
use Livewire\WithPagination;

class SupplierIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showOnlyActive = true;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function toggleActive(Supplier $supplier): void
    {
        $supplier->update(['is_active' => !$supplier->is_active]);
        $this->dispatch('notify', message: 'Supplier status updated');
    }

    public function render()
    {
        $suppliers = Supplier::query()
            ->when($this->search, fn($q) => $q->search($this->search))
            ->when($this->showOnlyActive, fn($q) => $q->active())
            ->with('purchaseOrders')
            ->paginate(15);

        return view('livewire.inventory.supplier-index', [
            'suppliers' => $suppliers,
        ]);
    }
}
