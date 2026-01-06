<?php

namespace App\Livewire\Inventory;

use App\Models\InventoryItem;
use Livewire\Component;
use Livewire\WithPagination;

class StockIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $category = '';
    public bool $showLowStockOnly = false;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategory(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $items = InventoryItem::query()
            ->when($this->search, fn($q) => $q->search($this->search))
            ->when($this->category, fn($q) => $q->byCategory($this->category))
            ->when($this->showLowStockOnly, fn($q) => $q->lowStock())
            ->with('batches')
            ->paginate(15);

        return view('livewire.inventory.stock-index', [
            'items' => $items,
            'categories' => ['drug', 'consumable', 'equipment', 'surgical'],
        ]);
    }
}
