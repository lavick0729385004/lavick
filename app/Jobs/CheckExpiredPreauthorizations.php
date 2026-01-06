<?php

namespace App\Jobs;

use App\Models\InsurancePreauthorization;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class CheckExpiredPreauthorizations implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $expiredPreauthes = InsurancePreauthorization::where('status', 'approved')
            ->where('valid_until', '<', now())
            ->update(['status' => 'expired']);

        \Log::info("Marked {$expiredPreauthes} pre-authorizations as expired");
    }
}
