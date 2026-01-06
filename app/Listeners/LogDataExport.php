<?php

namespace App\Listeners;

use App\Events\DataExported;
use App\Services\Audit\ReportExportLogger;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogDataExport implements ShouldQueue
{
    public function __construct(private ReportExportLogger $exportLogger)
    {
    }

    public function handle(DataExported $event): void
    {
        $this->exportLogger->logExport(
            $event->reportName,
            $event->format,
            $event->filters
        );
    }
}
