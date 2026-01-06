<?php

namespace App\Jobs;

use App\Models\Patient;
use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateMonthlyStatements implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $patients = Patient::whereHas('invoices')->get();

        foreach ($patients as $patient) {
            $invoices = Invoice::where('patient_id', $patient->id)
                ->whereMonth('billing_date', now()->month)
                ->get();

            if ($invoices->count() > 0) {
                // Generate and send statement
                \Log::info("Generated statement for patient {$patient->id} with {$invoices->count()} invoices");
            }
        }
    }
}
