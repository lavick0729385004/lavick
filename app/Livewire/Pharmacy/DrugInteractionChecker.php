<?php

namespace App\Livewire\Pharmacy;

use App\Models\Drug;
use App\Models\DrugInteraction;
use Livewire\Component;

class DrugInteractionChecker extends Component
{
    public ?Drug $drug = null;
    public array $selectedDrugIds = [];
    public array $interactions = [];
    public bool $showDetails = false;

    public function addDrug(int $drugId): void
    {
        if (!in_array($drugId, $this->selectedDrugIds)) {
            $this->selectedDrugIds[] = $drugId;
        }
        $this->checkInteractions();
    }

    public function removeDrug(int $drugId): void
    {
        $this->selectedDrugIds = array_diff($this->selectedDrugIds, [$drugId]);
        $this->checkInteractions();
    }

    public function checkInteractions(): void
    {
        $this->interactions = [];

        foreach ($this->selectedDrugIds as $drugId1) {
            foreach ($this->selectedDrugIds as $drugId2) {
                if ($drugId1 < $drugId2) {
                    $interaction = DrugInteraction::where('drug_id', $drugId1)
                        ->where('interacts_with_drug_id', $drugId2)
                        ->first();

                    if ($interaction) {
                        $drug1 = Drug::find($drugId1);
                        $drug2 = Drug::find($drugId2);

                        $this->interactions[] = [
                            'drug1_name' => $drug1->name,
                            'drug2_name' => $drug2->name,
                            'severity' => $interaction->severity,
                            'description' => $interaction->description,
                        ];
                    }
                }
            }
        }
    }

    public function render()
    {
        return view('livewire.pharmacy.drug-interaction-checker', [
            'drugs' => Drug::active()->get(),
            'selectedDrugs' => Drug::whereIn('id', $this->selectedDrugIds)->get(),
        ]);
    }
}
