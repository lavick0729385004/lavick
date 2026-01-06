<?php

namespace App\Livewire\Dashboard;

use App\Models\OperationalMetric;
use Carbon\Carbon;
use Livewire\Component;

class OperationalDashboard extends Component
{
    public array $metrics = [];
    public string $selectedBranch = '';

    public function mount()
    {
        $this->loadMetrics();
    }

    public function loadMetrics()
    {
        $today = now()->toDateString();
        
        $query = OperationalMetric::where('date', $today);

        if ($this->selectedBranch) {
            $query->where('branch_id', $this->selectedBranch);
        }

        $metrics = $query->get();

        $this->metrics = [
            'wait_time' => $metrics->where('metric_type', 'wait_time')->first()?->value ?? 0,
            'bed_occupancy' => $metrics->where('metric_type', 'bed_occupancy')->first()?->value ?? 0,
            'lab_tat' => $metrics->where('metric_type', 'lab_tat')->first()?->value ?? 0,
            'pharmacy_tat' => $metrics->where('metric_type', 'pharmacy_tat')->first()?->value ?? 0,
        ];
    }

    public function render()
    {
        return view('livewire.dashboard.operational-dashboard');
    }
}
