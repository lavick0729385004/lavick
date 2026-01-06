<?php

namespace App\Livewire\Dashboard;

use App\Models\KPIDefinition;
use Livewire\Component;

class KPIIndex extends Component
{
    public array $kpis = [];
    public string $selectedCategory = 'all';
    public array $categories = ['all', 'financial', 'clinical', 'operational', 'inventory'];

    public function mount()
    {
        $this->loadKPIs();
    }

    public function loadKPIs()
    {
        $query = KPIDefinition::active();
        
        if ($this->selectedCategory !== 'all') {
            $query->where('category', $this->selectedCategory);
        }

        $this->kpis = $query->get()->toArray();
    }

    public function filterByCategory(string $category)
    {
        $this->selectedCategory = $category;
        $this->loadKPIs();
    }

    public function render()
    {
        return view('livewire.dashboard.kpi-index');
    }
}
