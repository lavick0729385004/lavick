<?php

namespace App\Console\Commands;

use App\Models\KPIDefinition;
use App\Services\Analytics\KPIService;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CalculateKPIsCommand extends Command
{
    protected $signature = 'lavick:calculate-kpis';
    protected $description = 'Calculate all active KPIs';

    public function handle(): int
    {
        $this->info('Calculating KPIs...');

        $kpiService = app(KPIService::class);
        $kpis = KPIDefinition::active()->get();

        $count = 0;
        foreach ($kpis as $kpi) {
            try {
                $kpiService->calculateKPI($kpi, Carbon::now());
                $count++;
                $this->line("✓ {$kpi->name}");
            } catch (\Exception $e) {
                $this->error("✗ {$kpi->name}: {$e->getMessage()}");
            }
        }

        $this->info("KPIs calculated: {$count}");
        return 0;
    }
}
