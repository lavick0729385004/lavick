<?php

namespace App\Events;

use App\Models\ReportGeneration;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReportExported
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public ReportGeneration $generation,
        public string $format
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('user.' . $this->generation->user_id),
        ];
    }
}
