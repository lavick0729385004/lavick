<?php

namespace App\Services\Export;

use App\Models\ReportGeneration;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Queue;

class ExportService
{
    protected PdfExporter $pdfExporter;
    protected ExcelExporter $excelExporter;
    protected CsvExporter $csvExporter;

    public function __construct(
        PdfExporter $pdfExporter,
        ExcelExporter $excelExporter,
        CsvExporter $csvExporter
    ) {
        $this->pdfExporter = $pdfExporter;
        $this->excelExporter = $excelExporter;
        $this->csvExporter = $csvExporter;
    }

    public function export(ReportGeneration $generation, $data, array $columns, string $format = 'pdf'): string
    {
        return match ($format) {
            'pdf' => $this->pdfExporter->export($generation, $data, $columns),
            'excel' => $this->excelExporter->export($generation, $data, $columns),
            'csv' => $this->csvExporter->export($generation, $data, $columns),
            default => throw new \Exception("Unsupported export format: {$format}"),
        };
    }

    public function exportAsync(ReportGeneration $generation, $data, array $columns, string $format = 'pdf')
    {
        // Queue the export for large datasets
        return Queue::push(new \App\Jobs\ExportReportJob($generation, $data, $columns, $format));
    }
}
