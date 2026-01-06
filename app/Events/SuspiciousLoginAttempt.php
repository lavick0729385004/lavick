<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SuspiciousLoginAttempt
{
    use Dispatchable, SerializesModels;

    public string $email;
    public string $ipAddress;
    public string $reason;

    public function __construct(string $email, string $ipAddress, string $reason)
    {
        $this->email = $email;
        $this->ipAddress = $ipAddress;
        $this->reason = $reason;
    }
}
