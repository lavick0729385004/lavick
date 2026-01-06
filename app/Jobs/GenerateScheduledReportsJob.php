<?php

namespace App\Jobs;

use App\Models\ScheduledReport;
use App\Services\Export\ExportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateScheduledReportsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(ExportService $exportService): void
    {
        $dueReports = ScheduledReport::due()->get();

        foreach ($dueReports as $scheduledReport) {
            try {
                $reportClass = 'App\\Reports\\' . $scheduledReport->savedReport->reportDefinition->query_class;
                if (!class_exists($reportClass)) {
                    \Log::warning("Report class not found: {$reportClass}");
                    continue;
                }
                
                $reportInstance = new $reportClass();

                if ($scheduledReport->savedReport->filters) {
                    $reportInstance->withFilters($scheduledReport->savedReport->filters);
                }

                $data = $reportInstance->generate();

                // Send to recipients
                foreach ($scheduledReport->recipients as $email) {
                    if (class_exists('\\App\\Mail\\ScheduledReportMail')) {
                        \Mail::send(new \App\Mail\ScheduledReportMail(
                            $scheduledReport,
                            $data,
                            $scheduledReport->format
                        ));
                    }
                }

                $scheduledReport->update([
                    'last_sent_at' => now(),
                    'next_send_at' => $this->calculateNextSendTime($scheduledReport),
                ]);
            } catch (\Exception $e) {
                \Log::error("Failed to generate scheduled report: " . $e->getMessage());
            }
        }
    }

    private function calculateNextSendTime(ScheduledReport $report)
    {
        return match ($report->frequency) {
            'daily' => now()->addDay()->setTimeFromTimeString($report->time),
            'weekly' => now()->addWeek()->setTimeFromTimeString($report->time),
            'monthly' => now()->addMonth()->setTimeFromTimeString($report->time),
            'quarterly' => now()->addMonths(3)->setTimeFromTimeString($report->time),
        };
    }
}
