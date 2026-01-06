<?php

namespace App\Livewire\Reports;

use App\Models\ReportDefinition;
use App\Models\ReportGeneration;
use Livewire\Component;

class ReportViewer extends Component
{
    public $reportId;
    public ReportDefinition $report;
    public array $filters = [];
    public $reportData = null;
    public string $status = 'ready';
    public array $availableFilters = [];

    public function mount(ReportDefinition $report)
    {
        $this->report = $report;
        $this->availableFilters = $report->default_filters ?? [];
    }

    public function generateReport()
    {
        $this->status = 'generating';
        
        try {
            if (!$this->report || !$this->report->is_active) {
                throw new \Exception('Report not found or inactive');
            }
            
            $reportClass = 'App\\Reports\\' . $this->report->query_class;
            
            if (!class_exists($reportClass)) {
                throw new \Exception("Report class not found: {$reportClass}");
            }
            
            $reportInstance = new $reportClass();
            
            if (!empty($this->filters)) {
                $reportInstance->withFilters($this->filters);
            }

            $this->reportData = $reportInstance->generate()->toArray();
            $this->status = 'completed';

            $this->dispatch('report-generated');
            session()->flash('message', 'Report generated successfully');
        } catch (\Exception $e) {
            $this->status = 'failed';
            session()->flash('error', 'Failed to generate report: ' . $e->getMessage());
            \Log::error('Report generation error: ' . $e->getMessage());
        }
    }

    public function exportReport(string $format)
    {
        try {
            $generation = ReportGeneration::create([
                'report_definition_id' => $this->report->id,
                'user_id' => auth()->id(),
                'filters_used' => $this->filters,
                'format' => $format,
                'status' => 'processing',
            ]);

            event(new \App\Events\ReportExported($generation, $format));

            session()->flash('message', 'Report export started. Download will begin shortly.');
        } catch (\Exception $e) {
            session()->flash('error', 'Failed to export report: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.reports.report-viewer', [
            'columns' => $this->report->columns,
        ]);
    }
}
