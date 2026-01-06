<?php

namespace App\Services\Export;

use App\Models\ReportGeneration;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class PdfExporter
{
    public function export(ReportGeneration $generation, $data, array $columns): string
    {
        try {
            $pdf = Pdf::loadView('reports.pdf.generic-report', [
                'title' => $generation->reportDefinition->name,
                'data' => $data,
                'columns' => $columns,
                'metadata' => [
                    'generated_at' => now()->format('Y-m-d H:i:s'),
                    'generated_by' => auth()->user()->name ?? 'System',
                ]
            ]);

            $filename = 'reports/' . $generation->reportDefinition->report_code . '_' . now()->format('Y-m-d_His') . '.pdf';
            Storage::disk('local')->put($filename, $pdf->output());

            $generation->update([
                'file_path' => $filename,
                'file_size' => Storage::disk('local')->size($filename),
                'status' => 'completed',
            ]);

            return $filename;
        } catch (\Exception $e) {
            $generation->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
            ]);
            throw $e;
        }
    }
}
