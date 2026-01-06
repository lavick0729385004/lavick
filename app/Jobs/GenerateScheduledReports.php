<?php

namespace App\Jobs;

use App\Models\SavedReport;
use App\Services\Export\ExportService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateScheduledReports implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $reports = SavedReport::with('reportDefinition', 'user')
            ->where('schedule', '!=', null)
            ->get();

        foreach ($reports as $report) {
            if ($this->shouldGenerateReport($report)) {
                $this->generateReport($report);
            }
        }
    }

    private function shouldGenerateReport(SavedReport $report): bool
    {
        $schedule = $report->schedule;
        $lastGenerated = $report->last_generated_at;

        $frequency = $schedule['frequency'] ?? null;

        return match($frequency) {
            'daily' => !$lastGenerated || $lastGenerated->diffInDays(now()) >= 1,
            'weekly' => !$lastGenerated || $lastGenerated->diffInWeeks(now()) >= 1,
            'monthly' => !$lastGenerated || $lastGenerated->diffInMonths(now()) >= 1,
            default => false,
        };
    }

    private function generateReport(SavedReport $report): void
    {
        try {
            $reportClass = $report->reportDefinition->query_class;
            $reportObj = new $reportClass();
            $data = $reportObj->apply($report->filters)->generate();

            $generation = $report->reportDefinition->generations()->create([
                'saved_report_id' => $report->id,
                'user_id' => $report->user_id,
                'filters_used' => $report->filters,
                'format' => $report->schedule['format'] ?? 'excel',
                'status' => 'completed',
            ]);

            $exportService = app(ExportService::class);
            $exportService->export($generation, $data, $report->schedule['format'] ?? 'excel');

            $report->update(['last_generated_at' => now()]);

            // Send email if configured
            if (!empty($report->schedule['recipients'])) {
                $this->sendToRecipients($report, $generation);
            }

        } catch (\Exception $e) {
            \Log::error("Scheduled report generation failed: " . $e->getMessage());
        }
    }

    private function sendToRecipients(SavedReport $report, $generation): void
    {
        // Implementation for sending via email
    }
}
