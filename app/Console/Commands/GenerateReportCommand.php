<?php

namespace App\Console\Commands;

use App\Models\ReportDefinition;
use Illuminate\Console\Command;

class GenerateReportCommand extends Command
{
    protected $signature = 'lavick:generate-report {code : The report code to generate}';
    protected $description = 'Generate a specific report';

    public function handle(): int
    {
        $code = $this->argument('code');
        $report = ReportDefinition::where('report_code', $code)->first();

        if (!$report) {
            $this->error("Report '{$code}' not found");
            return 1;
        }

        try {
            $this->info("Generating report: {$report->name}");

            $reportClass = 'App\\Reports\\' . $report->query_class;
            $reportInstance = new $reportClass();
            $data = $reportInstance->generate();

            $this->info("Report generated successfully with {$data->count()} records");
            return 0;
        } catch (\Exception $e) {
            $this->error("Error generating report: " . $e->getMessage());
            return 1;
        }
    }
}
