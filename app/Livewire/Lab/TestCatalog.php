<?php

namespace App\Livewire\Lab;

use App\Models\LabTest;
use App\Models\LabTestCategory;
use Livewire\Component;
use Livewire\WithPagination;

class TestCatalog extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $categoryId = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function toggleActive(LabTest $test): void
    {
        $test->update(['is_active' => !$test->is_active]);
        $this->dispatch('notify', message: 'Test status updated');
    }

    public function render()
    {
        $tests = LabTest::query()
            ->when($this->search, fn($q) => $q->search($this->search))
            ->when($this->categoryId, fn($q) => $q->byCategory($this->categoryId))
            ->active()
            ->with('category')
            ->paginate(15);

        $categories = LabTestCategory::active()->get();

        return view('livewire.lab.test-catalog', [
            'tests' => $tests,
            'categories' => $categories,
        ]);
    }
}
