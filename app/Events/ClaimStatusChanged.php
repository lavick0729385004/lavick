<?php

namespace App\Events;

use App\Models\InsuranceClaim;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ClaimStatusChanged
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public InsuranceClaim $claim,
        public string $previousStatus,
        public string $newStatus
    ) {}
}
