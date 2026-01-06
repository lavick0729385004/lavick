<?php

namespace App\Reports\Financial;

use App\Reports\BaseReport;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class DailyCollectionsReport extends BaseReport
{
    protected function query(): Builder
    {
        return Invoice::with('cashier', 'paymentMethod', 'department')
            ->where('status', 'paid')
            ->whereBetween('paid_at', [
                Carbon::parse($this->filters['start_date'] ?? now()->startOfDay()),
                Carbon::parse($this->filters['end_date'] ?? now()->endOfDay()),
            ]);
    }

    protected function columns(): array
    {
        return [
            ['key' => 'invoice_number', 'label' => 'Invoice #', 'type' => 'string'],
            ['key' => 'amount', 'label' => 'Amount', 'type' => 'currency'],
            ['key' => 'payment_method', 'label' => 'Method', 'type' => 'string'],
            ['key' => 'cashier_name', 'label' => 'Cashier', 'type' => 'string'],
            ['key' => 'department', 'label' => 'Department', 'type' => 'string'],
            ['key' => 'paid_at', 'label' => 'Time', 'type' => 'datetime'],
        ];
    }

    protected function filters(): array
    {
        return [
            'start_date' => ['type' => 'date', 'label' => 'Start Date'],
            'end_date' => ['type' => 'date', 'label' => 'End Date'],
            'payment_method' => ['type' => 'select', 'label' => 'Payment Method'],
            'department' => ['type' => 'select', 'label' => 'Department'],
        ];
    }

    public function getSummary(): array
    {
        $data = $this->generate();
        
        return [
            'total_collections' => $data->sum('amount'),
            'total_transactions' => $data->count(),
            'average_transaction' => $data->count() > 0 ? $data->sum('amount') / $data->count() : 0,
        ];
    }

    public function getChartData(): array
    {
        $data = $this->generate();
        $grouped = $data->groupBy('payment_method')->map->sum('amount');

        return [
            'labels' => $grouped->keys(),
            'datasets' => [
                [
                    'label' => 'Collections by Payment Method',
                    'data' => $grouped->values(),
                ]
            ]
        ];
    }
}
