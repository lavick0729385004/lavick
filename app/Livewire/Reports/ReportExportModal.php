<?php

namespace App\Livewire\Reports;

use App\Models\ReportDefinition;
use Livewire\Component;

class ReportExportModal extends Component
{
    public ?ReportDefinition $report = null;
    public array $filters = [];
    public string $selectedFormat = 'excel';
    public string $recipientEmail = '';
    public bool $scheduleReport = false;

    public function mount(ReportDefinition $report)
    {
        $this->report = $report;
    }

    public function export()
    {
        $generation = $this->report->generations()->create([
            'user_id' => auth()->id(),
            'filters_used' => $this->filters,
            'format' => $this->selectedFormat,
            'status' => 'pending',
        ]);

        \App\Events\ReportExported::dispatch($generation, $this->selectedFormat);

        session()->flash('message', 'Report export started. Check your downloads.');
        $this->dispatch('close-modal');
    }

    public function render()
    {
        return view('livewire.reports.report-export-modal');
    }
}
