<?php

namespace App\Livewire\Dashboard;

use App\Models\Dashboard;
use Livewire\Component;

class DashboardBuilder extends Component
{
    public $dashboard;
    public array $availableWidgets = [];
    public bool $isEditing = false;

    public function mount()
    {
        $user = auth()->user();
        if (!$user) {
            return;
        }
        
        $this->dashboard = $user->dashboards()->first() ?? 
            $user->dashboards()->create(['name' => 'My Dashboard']);
        
        $this->availableWidgets = [
            'revenue_card' => 'Revenue Card',
            'patient_flow' => 'Patient Flow',
            'chart_line' => 'Line Chart',
            'chart_pie' => 'Pie Chart',
            'kpi_card' => 'KPI Card',
        ];
    }

    public function addWidget(string $widgetType)
    {
        $this->dashboard->widgets()->create([
            'widget_type' => $widgetType,
            'title' => $this->availableWidgets[$widgetType],
            'position_x' => 0,
            'position_y' => 0,
            'width' => 4,
            'height' => 3,
        ]);

        session()->flash('message', 'Widget added successfully');
    }

    public function removeWidget($widgetId)
    {
        $this->dashboard->widgets()->find($widgetId)->delete();
        session()->flash('message', 'Widget removed');
    }

    public function saveDashboard()
    {
        $this->isEditing = false;
        session()->flash('message', 'Dashboard saved successfully');
    }

    public function render()
    {
        return view('livewire.dashboard.dashboard-builder', [
            'widgets' => $this->dashboard->widgets()->get(),
        ]);
    }
}
