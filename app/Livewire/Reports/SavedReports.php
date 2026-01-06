<?php

namespace App\Livewire\Reports;

use App\Models\SavedReport;
use Livewire\Component;

class SavedReports extends Component
{
    public array $savedReports = [];
    public bool $showForm = false;

    public function mount()
    {
        $this->loadSavedReports();
    }

    public function loadSavedReports()
    {
        $user = auth()->user();
        if (!$user) {
            $this->savedReports = [];
            return;
        }
        
        $this->savedReports = $user->savedReports()
            ->with('reportDefinition')
            ->orderByDesc('updated_at')
            ->get()
            ->toArray();
    }

    public function deleteSavedReport($id)
    {
        SavedReport::find($id)->delete();
        $this->loadSavedReports();
        session()->flash('message', 'Saved report deleted');
    }

    public function toggleFavorite($id)
    {
        $report = SavedReport::find($id);
        $report->update(['is_favorite' => !$report->is_favorite]);
        $this->loadSavedReports();
    }

    public function render()
    {
        return view('livewire.reports.saved-reports');
    }
}
