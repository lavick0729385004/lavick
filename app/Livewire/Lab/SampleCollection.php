<?php

namespace App\Livewire\Lab;

use App\Models\LabOrder;
use Livewire\Component;

class SampleCollection extends Component
{
    public LabOrder $order;

    public function markSampleCollected(): void
    {
        // Mark all items as sample collected
        foreach ($this->order->items as $item) {
            $item->update([
                'status' => 'sample_collected',
                'sample_collected_at' => now(),
                'collected_by' => auth()->id(),
            ]);
        }

        // Update order status
        $this->order->update(['status' => 'sample_collected']);

        $this->dispatch('notify', message: 'Sample collection recorded');
        $this->dispatch('refreshOrder');
    }

    public function render()
    {
        return view('livewire.lab.sample-collection', [
            'items' => $this->order->items()->with('labTest')->get(),
        ]);
    }
}
