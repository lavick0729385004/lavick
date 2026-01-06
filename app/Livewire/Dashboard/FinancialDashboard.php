<?php

namespace App\Livewire\Dashboard;

use App\Models\Dashboard;
use Livewire\Component;

class FinancialDashboard extends Component
{
    public Dashboard $dashboard;
    public array $metrics = [];

    public function mount()
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }
        
        $this->dashboard = $user->dashboards()
            ->where('is_default', true)
            ->firstOrCreate([
                'name' => 'Financial Dashboard',
                'is_default' => true,
            ]);

        $this->loadMetrics();
    }

    public function loadMetrics()
    {
        $startDate = now()->startOfMonth();
        $endDate = now()->endOfMonth();

        $this->metrics = [
            'total_revenue' => \App\Models\Invoice::where('status', 'paid')
                ->whereBetween('paid_at', [$startDate, $endDate])
                ->sum('final_amount'),
            
            'total_collections' => \App\Models\Payment::whereBetween('created_at', [$startDate, $endDate])
                ->sum('amount'),
            
            'outstanding_balance' => \App\Models\Invoice::where('status', '!=', 'paid')
                ->sum('final_amount'),
            
            'avg_daily_revenue' => 0,
        ];

        if ($this->metrics['total_revenue'] > 0) {
            $days = $endDate->diffInDays($startDate) + 1;
            $this->metrics['avg_daily_revenue'] = $this->metrics['total_revenue'] / $days;
        }
    }

    public function refreshMetrics()
    {
        $this->loadMetrics();
    }

    public function render()
    {
        return view('livewire.dashboard.financial-dashboard', [
            'metrics' => $this->metrics,
        ]);
    }
}
