<?php

namespace App\Livewire\Pharmacy;

use App\Models\Drug;
use App\Models\DrugCategory;
use Livewire\Component;
use Livewire\WithPagination;

class DrugIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $categoryId = null;
    public bool $showOnlyActive = true;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function toggleActive(Drug $drug): void
    {
        $drug->update(['is_active' => !$drug->is_active]);
        $this->dispatch('notify', message: "Drug status updated");
    }

    public function render()
    {
        $drugs = Drug::query()
            ->when($this->search, fn($q) => $q->search($this->search))
            ->when($this->categoryId, fn($q) => $q->where('category_id', $this->categoryId))
            ->when($this->showOnlyActive, fn($q) => $q->active())
            ->with('category')
            ->paginate(15);

        $categories = DrugCategory::active()->get();

        return view('livewire.pharmacy.drug-index', [
            'drugs' => $drugs,
            'categories' => $categories,
        ]);
    }
}
