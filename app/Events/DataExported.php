<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DataExported
{
    use Dispatchable, SerializesModels;

    public int $userId;
    public string $reportName;
    public string $format;
    public array $filters;

    public function __construct(int $userId, string $reportName, string $format, array $filters = [])
    {
        $this->userId = $userId;
        $this->reportName = $reportName;
        $this->format = $format;
        $this->filters = $filters;
    }
}
