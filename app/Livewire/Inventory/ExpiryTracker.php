<?php

namespace App\Livewire\Inventory;

use App\Models\InventoryBatch;
use Livewire\Component;
use Livewire\WithPagination;

class ExpiryTracker extends Component
{
    use WithPagination;

    public int $daysAhead = 30;
    public bool $showExpiredOnly = false;

    public function updatedDaysAhead(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $batches = InventoryBatch::query()
            ->when($this->showExpiredOnly, 
                fn($q) => $q->expired(),
                fn($q) => $q->expiring($this->daysAhead)
            )
            ->with('inventoryItem', 'supplier')
            ->orderBy('expiry_date')
            ->paginate(20);

        return view('livewire.inventory.expiry-tracker', [
            'batches' => $batches,
        ]);
    }
}
