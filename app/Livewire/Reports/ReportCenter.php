<?php

namespace App\Livewire\Reports;

use App\Models\ReportDefinition;
use Livewire\Component;

class ReportCenter extends Component
{
    public string $selectedCategory = 'financial';
    public array $categories = ['financial', 'clinical', 'operational', 'pharmacy', 'inventory', 'lab', 'hr'];

    public function selectCategory(string $category)
    {
        $this->selectedCategory = $category;
    }

    public function render()
    {
        $reports = ReportDefinition::where('category', $this->selectedCategory)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('livewire.reports.report-center', [
            'reports' => $reports,
            'categories' => $this->categories,
        ]);
    }
}
