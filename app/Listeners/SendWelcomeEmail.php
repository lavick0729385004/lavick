<?php

namespace App\Listeners;

use App\Events\UserCreated;
use App\Notifications\WelcomeUserNotification;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendWelcomeEmail implements ShouldQueue
{
    public function handle(UserCreated $event): void
    {
        $event->user->notify(new WelcomeUserNotification($event->user));
    }
}
