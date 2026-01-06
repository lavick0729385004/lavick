<?php

namespace App\Livewire\Lab;

use App\Models\LabOrder;
use Livewire\Component;
use Livewire\WithPagination;

class OrdersQueue extends Component
{
    use WithPagination;

    public string $statusFilter = '';
    public string $priorityFilter = '';
    public string $search = '';

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatedPriorityFilter(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $orders = LabOrder::query()
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->priorityFilter, fn($q) => $q->where('priority', $this->priorityFilter))
            ->when($this->search, fn($q) => 
                $q->where('order_number', 'like', "%{$this->search}%")
                    ->orWhereHas('patient', fn($sq) => $sq->search($this->search))
            )
            ->with(['patient', 'doctor', 'items'])
            ->orderBy('ordered_at', 'desc')
            ->paginate(15);

        return view('livewire.lab.orders-queue', [
            'orders' => $orders,
        ]);
    }
}
