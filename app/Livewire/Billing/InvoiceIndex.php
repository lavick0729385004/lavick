<?php

namespace App\Livewire\Billing;

use App\Models\Invoice;
use Livewire\Component;
use Livewire\WithPagination;

class InvoiceIndex extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public string $sortBy = 'created_at';
    public string $sortDirection = 'desc';

    protected $queryString = ['search', 'status', 'sortBy', 'sortDirection'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function sortBy(string $column)
    {
        if ($this->sortBy === $column) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $column;
            $this->sortDirection = 'asc';
        }
    }

    public function render()
    {
        $query = Invoice::query();

        if ($this->search) {
            $query->where('invoice_number', 'like', "%{$this->search}%")
                ->orWhereHas('patient', fn ($q) => $q->where('full_name', 'like', "%{$this->search}%"));
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        $invoices = $query
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(15);

        return view('livewire.billing.invoice-index', [
            'invoices' => $invoices,
            'statuses' => Invoice::STATUS_OPTIONS ?? [],
        ]);
    }
}
