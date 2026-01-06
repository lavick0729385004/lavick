<?php

namespace App\Livewire\Pharmacy;

use App\Models\Drug;
use App\Models\DrugCategory;
use Livewire\Component;

class DrugForm extends Component
{
    public ?Drug $drug = null;

    public string $name = '';
    public string $genericName = '';
    public int $categoryId = 0;
    public string $drugType = 'tablet';
    public string $strength = '';
    public string $unit = 'mg';
    public string $manufacturer = '';
    public bool $requiresPrescription = true;
    public bool $controlledSubstance = false;
    public int $reorderLevel = 10;
    public string $storageInstructions = '';
    public string $sideEffects = '';
    public string $contraindications = '';

    public function mount(Drug $drug = null): void
    {
        if ($this->drug) {
            $this->fill([
                'name' => $this->drug->name,
                'genericName' => $this->drug->generic_name,
                'categoryId' => $this->drug->category_id,
                'drugType' => $this->drug->drug_type,
                'strength' => $this->drug->strength,
                'unit' => $this->drug->unit,
                'manufacturer' => $this->drug->manufacturer,
                'requiresPrescription' => $this->drug->requires_prescription,
                'controlledSubstance' => $this->drug->controlled_substance,
                'reorderLevel' => $this->drug->reorder_level,
                'storageInstructions' => $this->drug->storage_instructions,
                'sideEffects' => json_encode($this->drug->side_effects),
                'contraindications' => json_encode($this->drug->contraindications),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'genericName' => 'required|string|max:255',
            'categoryId' => 'required|exists:drug_categories,id',
            'drugType' => 'required|string',
            'strength' => 'required|string|max:50',
            'unit' => 'required|string|max:20',
            'manufacturer' => 'required|string|max:255',
            'reorderLevel' => 'required|integer|min:0',
            'storageInstructions' => 'nullable|string',
        ];
    }

    public function save(): void
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'generic_name' => $this->genericName,
            'category_id' => $this->categoryId,
            'drug_type' => $this->drugType,
            'strength' => $this->strength,
            'unit' => $this->unit,
            'manufacturer' => $this->manufacturer,
            'requires_prescription' => $this->requiresPrescription,
            'controlled_substance' => $this->controlledSubstance,
            'reorder_level' => $this->reorderLevel,
            'storage_instructions' => $this->storageInstructions,
            'side_effects' => json_decode($this->sideEffects) ?: [],
            'contraindications' => json_decode($this->contraindications) ?: [],
            'is_active' => true,
        ];

        if ($this->drug) {
            $this->drug->update($data);
            $message = 'Drug updated successfully';
        } else {
            Drug::create($data);
            $message = 'Drug created successfully';
        }

        $this->dispatch('notify', message: $message);
        $this->redirect('/pharmacy/drugs');
    }

    public function render()
    {
        return view('livewire.pharmacy.drug-form', [
            'categories' => DrugCategory::active()->get(),
            'drugTypes' => ['tablet', 'capsule', 'liquid', 'injection', 'cream', 'ointment', 'powder'],
            'units' => ['mg', 'g', 'mcg', 'ml', 'unit', 'IU'],
        ]);
    }
}
