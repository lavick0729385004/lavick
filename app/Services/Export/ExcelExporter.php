<?php

namespace App\Services\Export;

use App\Models\ReportGeneration;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ExcelExporter
{
    public function export(ReportGeneration $generation, $data, array $columns): string
    {
        try {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Report Data');

            // Add headers
            $col = 1;
            foreach ($columns as $column) {
                $cell = $sheet->getCellByColumnAndRow($col, 1);
                $cell->setValue($column['label']);
                $cell->getStyle()->getFont()->setBold(true);
                $cell->getStyle()->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()
                    ->setRGB('4472C4');
                $cell->getStyle()->getFont()->getColor()->setRGB('FFFFFF');
                $col++;
            }

            // Add data
            $row = 2;
            foreach ($data as $record) {
                $col = 1;
                foreach ($columns as $column) {
                    $value = $record->{$column['key']} ?? '';
                    $cell = $sheet->getCellByColumnAndRow($col, $row);
                    
                    if ($column['type'] === 'currency' && is_numeric($value)) {
                        $cell->setValue($value);
                        $cell->getStyle()->getNumberFormat()->setFormatCode('₦#,##0.00');
                    } elseif ($column['type'] === 'percentage' && is_numeric($value)) {
                        $cell->setValue($value / 100);
                        $cell->getStyle()->getNumberFormat()->setFormatCode('0.00%');
                    } else {
                        $cell->setValue($value);
                    }
                    $col++;
                }
                $row++;
            }

            // Auto-adjust columns
            foreach ($columns as $index => $column) {
                $sheet->getColumnDimensionByColumn($index + 1)->setAutoSize(true);
            }

            $filename = 'reports/' . $generation->reportDefinition->report_code . '_' . now()->format('Y-m-d_His') . '.xlsx';
            $path = Storage::disk('local')->path($filename);

            $writer = new Xlsx($spreadsheet);
            $writer->save($path);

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
