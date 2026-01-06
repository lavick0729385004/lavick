<?php

namespace App\Livewire\Pharmacy;

use App\Models\Drug;
use App\Models\DrugInteraction;
use App\Models\PrescriptionItem;
use Livewire\Component;

class DispensingForm extends Component
{
    public PrescriptionItem $item;

    public ?int $selectedBatchId = null;
    public int $quantityToDispense = 0;
    public string $patientAcknowledgment = '';
    public array $interactionWarnings = [];

    public function mount(PrescriptionItem $item): void
    {
        $this->item = $item;
        $this->quantityToDispense = $item->quantity - $item->dispensed_quantity;
        $this->checkInteractions();
    }

    public function checkInteractions(): void
    {
        $drug = $this->item->drug;
        $patient = $this->item->prescription->patient;

        // Get all drugs currently being taken by patient
        $currentDrugs = $patient->prescriptions()
            ->where('status', '!=', 'cancelled')
            ->with('items.drug')
            ->get()
            ->flatMap(fn($p) => $p->items->pluck('drug_id'))
            ->unique();

        // Check for interactions
        $this->interactionWarnings = DrugInteraction::where('drug_id', $drug->id)
            ->whereIn('interacts_with_drug_id', $currentDrugs)
            ->with('interactingDrug')
            ->get()
            ->map(fn($interaction) => [
                'severity' => $interaction->severity,
                'drug' => $interaction->interactingDrug->name,
                'description' => $interaction->description,
            ])
            ->toArray();
    }

    public function rules(): array
    {
        return [
            'selectedBatchId' => 'required|exists:inventory_batches,id',
            'quantityToDispense' => 'required|integer|min:1|max:' . ($this->item->quantity - $this->item->dispensed_quantity),
            'patientAcknowledgment' => 'required|string|max:500',
        ];
    }

    public function dispense(): void
    {
        $this->validate();

        $this->item->update([
            'dispensed_quantity' => $this->item->dispensed_quantity + $this->quantityToDispense,
            'is_dispensed' => $this->item->dispensed_quantity + $this->quantityToDispense >= $this->item->quantity,
            'dispensed_by' => auth()->id(),
            'dispensed_at' => now(),
        ]);

        // Create dispensing log
        $this->item->dispensingLogs()->create([
            'batch_id' => $this->selectedBatchId,
            'quantity_dispensed' => $this->quantityToDispense,
            'dispensed_by' => auth()->id(),
            'patient_acknowledged' => true,
        ]);

        // Update batch remaining quantity
        $batch = $this->item->dispensingLogs()->latest()->first()->batch;
        $batch->decrement('quantity_remaining', $this->quantityToDispense);

        $this->dispatch('notify', message: 'Medication dispensed successfully');
        $this->redirect('/pharmacy/prescriptions');
    }

    public function render()
    {
        $batches = Drug::find($this->item->drug_id)
            ?->batches()
            ->where('quantity_remaining', '>', 0)
            ->where('expiry_date', '>', now())
            ->orderBy('expiry_date')
            ->get() ?? [];

        return view('livewire.pharmacy.dispensing-form', [
            'batches' => $batches,
        ]);
    }
}
