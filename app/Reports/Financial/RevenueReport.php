<?php

namespace App\Reports\Financial;

use App\Reports\BaseReport;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;

class RevenueReport extends BaseReport
{
    protected function query(): Builder
    {
        $startDate = Carbon::parse($this->filters['start_date'] ?? now()->startOfMonth());
        $endDate = Carbon::parse($this->filters['end_date'] ?? now()->endOfMonth());

        return Invoice::with('department', 'patient')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [$startDate, $endDate]);
    }

    protected function columns(): array
    {
        return [
            ['key' => 'invoice_number', 'label' => 'Invoice #', 'type' => 'string'],
            ['key' => 'patient_name', 'label' => 'Patient', 'type' => 'string'],
            ['key' => 'department', 'label' => 'Department', 'type' => 'string'],
            ['key' => 'sub_total', 'label' => 'Subtotal', 'type' => 'currency'],
            ['key' => 'discount_amount', 'label' => 'Discount', 'type' => 'currency'],
            ['key' => 'tax_amount', 'label' => 'Tax', 'type' => 'currency'],
            ['key' => 'final_amount', 'label' => 'Final Amount', 'type' => 'currency'],
            ['key' => 'paid_at', 'label' => 'Date', 'type' => 'date'],
        ];
    }

    protected function filters(): array
    {
        return [
            'start_date' => ['type' => 'date', 'label' => 'Start Date'],
            'end_date' => ['type' => 'date', 'label' => 'End Date'],
            'department' => ['type' => 'select', 'label' => 'Department'],
        ];
    }

    public function getSummary(): array
    {
        $data = $this->generate();
        
        return [
            'total_revenue' => $data->sum('final_amount'),
            'total_discount' => $data->sum('discount_amount'),
            'total_tax' => $data->sum('tax_amount'),
            'avg_invoice_value' => $data->count() > 0 ? $data->sum('final_amount') / $data->count() : 0,
        ];
    }
}
