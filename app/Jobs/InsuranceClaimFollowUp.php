<?php

namespace App\Jobs;

use App\Models\InsuranceClaim;
use App\Notifications\ClaimFollowUpNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class InsuranceClaimFollowUp implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        // Follow up on claims submitted more than 7 days ago
        $pendingClaims = InsuranceClaim::where('status', 'submitted')
            ->where('created_at', '<', now()->subDays(7))
            ->get();

        foreach ($pendingClaims as $claim) {
            // Notify insurance company
            \Log::warning("Pending claim {$claim->claim_number} for {$claim->claim_amount} KES");
            
            // Could send SMS or email to insurance company
        }

        \Log::info("Checked {$pendingClaims->count()} claims for follow-up");
    }
}
