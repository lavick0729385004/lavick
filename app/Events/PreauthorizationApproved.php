<?php

namespace App\Events;

use App\Models\InsurancePreauthorization;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PreauthorizationApproved
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public InsurancePreauthorization $preauthorization,
        public string $approvalCode
    ) {}
}
