<?php

namespace App\Services\Export;

use App\Models\ReportGeneration;
use Illuminate\Support\Facades\Storage;
use League\Csv\Writer;

class CsvExporter
{
    public function export(ReportGeneration $generation, $data, array $columns): string
    {
        try {
            $filename = 'reports/' . $generation->reportDefinition->report_code . '_' . now()->format('Y-m-d_His') . '.csv';
            $path = Storage::disk('local')->path($filename);

            $writer = Writer::createFromPath($path, 'w');
            
            // Add headers
            $headers = array_column($columns, 'label');
            $writer->insertOne($headers);

            // Add data
            foreach ($data as $record) {
                $row = [];
                foreach ($columns as $column) {
                    $row[] = $record->{$column['key']} ?? '';
                }
                $writer->insertOne($row);
            }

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
