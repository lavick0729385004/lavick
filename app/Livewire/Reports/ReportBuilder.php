<?php

namespace App\Livewire\Reports;

use App\Models\ReportDefinition;
use App\Models\SavedReport;
use App\Models\ReportGeneration;
use Livewire\Component;

class ReportBuilder extends Component
{
    public ?ReportDefinition $report = null;
    public array $selectedColumns = [];
    public array $filters = [];
    public string $reportName = '';
    public bool $showSaveModal = false;

    public function mount(?int $reportId = null)
    {
        if ($reportId) {
            $this->report = ReportDefinition::findOrFail($reportId);
            $this->selectedColumns = array_keys($this->report->columns);
        }
    }

    public function generateReport()
    {
        if (!$this->report) {
            session()->flash('error', 'Please select a report');
            return;
        }

        try {
            $reportClass = $this->report->query_class;
            $reportObj = new $reportClass();
            $data = $reportObj->apply($this->filters)->generate();

            session()->flash('data', $data->toArray());
            $this->dispatch('report-generated', count($data));

        } catch (\Exception $e) {
            session()->flash('error', 'Error generating report: ' . $e->getMessage());
        }
    }

    public function exportReport(string $format)
    {
        if (!$this->report) {
            session()->flash('error', 'Please generate report first');
            return;
        }

        $generation = ReportGeneration::create([
            'report_definition_id' => $this->report->id,
            'user_id' => auth()->id(),
            'filters_used' => $this->filters,
            'format' => $format,
            'status' => 'processing',
        ]);

        \App\Jobs\GenerateReportExport::dispatch($generation, session()->get('data'), $format);

        session()->flash('message', 'Report export queued. You will be notified when ready.');
    }

    public function saveReport()
    {
        if (!$this->report || !$this->reportName) {
            session()->flash('error', 'Report name is required');
            return;
        }

        SavedReport::create([
            'user_id' => auth()->id(),
            'report_definition_id' => $this->report->id,
            'name' => $this->reportName,
            'filters' => $this->filters,
        ]);

        session()->flash('message', 'Report saved successfully');
        $this->reset('reportName', 'showSaveModal');
    }

    public function render()
    {
        return view('livewire.reports.report-builder', [
            'reports' => ReportDefinition::active()->get(),
            'columns' => $this->report?->columns ?? [],
        ]);
    }
}
