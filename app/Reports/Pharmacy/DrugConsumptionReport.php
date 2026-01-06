<?php

namespace App\Reports\Pharmacy;

use App\Reports\BaseReport;
use App\Models\Drug;
use Illuminate\Database\Eloquent\Builder;

class DrugConsumptionReport extends BaseReport
{
    protected function query(): Builder
    {
        return Drug::with('prescriptions')
            ->selectRaw('drugs.*, COUNT(prescriptions.id) as prescription_count, SUM(prescription_items.quantity) as total_quantity')
            ->leftJoin('prescriptions', 'drugs.id', '=', 'prescriptions.drug_id')
            ->leftJoin('prescription_items', 'drugs.id', '=', 'prescription_items.drug_id')
            ->groupBy('drugs.id')
            ->orderByDesc('total_quantity');
    }

    protected function columns(): array
    {
        return [
            ['key' => 'code', 'label' => 'Drug Code', 'type' => 'string'],
            ['key' => 'name', 'label' => 'Drug Name', 'type' => 'string'],
            ['key' => 'category', 'label' => 'Category', 'type' => 'string'],
            ['key' => 'total_quantity', 'label' => 'Qty Consumed', 'type' => 'number'],
            ['key' => 'prescription_count', 'label' => 'Prescriptions', 'type' => 'number'],
            ['key' => 'unit_price', 'label' => 'Unit Price', 'type' => 'currency'],
        ];
    }

    protected function filters(): array
    {
        return [
            'category' => ['type' => 'select', 'label' => 'Drug Category'],
        ];
    }

    public function getSummary(): array
    {
        $data = $this->generate();
        
        return [
            'total_drugs_consumed' => $data->sum('total_quantity'),
            'total_prescriptions' => $data->sum('prescription_count'),
            'avg_consumption_per_drug' => $data->count() > 0 ? $data->sum('total_quantity') / $data->count() : 0,
        ];
    }
}
