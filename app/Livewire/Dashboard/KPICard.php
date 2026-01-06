<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;

class KPICard extends Component
{
    public $kpi;
    public string $size = 'md';
    public bool $showTrend = true;

    public function mount($kpi = null)
    {
        if (is_array($kpi)) {
            $this->kpi = \App\Models\KPIDefinition::find($kpi['id'] ?? null);
        } else {
            $this->kpi = $kpi;
        }
    }

    public function render()
    {
        if (!$this->kpi) {
            return view('livewire.dashboard.kpi-card', ['status' => []]);
        }
        
        $kpiService = app(\App\Services\Analytics\KPIService::class);
        $status = $kpiService->getKPIStatus($this->kpi);

        return view('livewire.dashboard.kpi-card', [
            'status' => $status,
        ]);
    }
}
