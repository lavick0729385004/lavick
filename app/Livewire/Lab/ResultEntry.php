<?php

namespace App\Livewire\Lab;

use App\Models\LabOrderItem;
use Livewire\Component;

class ResultEntry extends Component
{
    public LabOrderItem $item;

    public string $result = '';
    public string $resultStatus = 'normal';
    public string $resultNotes = '';

    public function mount(): void
    {
        if ($this->item->result) {
            $this->result = $this->item->result;
            $this->resultStatus = $this->item->result_status ?? 'normal';
            $this->resultNotes = $this->item->result_notes ?? '';
        }
    }

    public function rules(): array
    {
        return [
            'result' => 'required|string|max:1000',
            'resultStatus' => 'required|in:normal,abnormal,critical',
            'resultNotes' => 'nullable|string|max:500',
        ];
    }

    public function submitResult(): void
    {
        $this->validate();

        $this->item->update([
            'status' => 'processing',
            'result' => $this->result,
            'result_status' => $this->resultStatus,
            'result_notes' => $this->resultNotes,
            'resulted_by' => auth()->id(),
            'resulted_at' => now(),
        ]);

        $this->dispatch('notify', message: 'Result submitted for verification');
        $this->redirect('/lab/results');
    }

    public function verifyResult(): void
    {
        $this->item->update([
            'status' => 'completed',
            'verified_by' => auth()->id(),
            'verified_at' => now(),
        ]);

        // Check if all items in order are completed
        $order = $this->item->labOrder;
        if ($order->items()->where('status', '!=', 'completed')->count() === 0) {
            $order->update(['status' => 'completed']);
        }

        $this->dispatch('notify', message: 'Result verified');
        $this->redirect('/lab/results');
    }

    public function render()
    {
        return view('livewire.lab.result-entry', [
            'test' => $this->item->labTest,
        ]);
    }
}
