<?php

namespace App\Livewire\Reports;

use App\Models\ScheduledReport;
use Livewire\Component;

class ScheduledReports extends Component
{
    public array $scheduledReports = [];

    public function mount()
    {
        $this->loadScheduledReports();
    }

    public function loadScheduledReports()
    {
        $this->scheduledReports = auth()->user()->scheduledReports()
            ->with('savedReport.reportDefinition')
            ->get()
            ->toArray();
    }

    public function toggleStatus($id)
    {
        $scheduled = ScheduledReport::find($id);
        $scheduled->update(['is_active' => !$scheduled->is_active]);
        $this->loadScheduledReports();
        session()->flash('message', 'Schedule updated');
    }

    public function deleteSchedule($id)
    {
        ScheduledReport::find($id)->delete();
        $this->loadScheduledReports();
        session()->flash('message', 'Schedule deleted');
    }

    public function render()
    {
        return view('livewire.reports.scheduled-reports');
    }
}
