<?php

namespace App\Notifications;

use App\Models\InsuranceClaim;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ClaimStatusChangedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public InsuranceClaim $claim,
        public string $newStatus
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'sms'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Insurance Claim Status Update - {$this->claim->claim_number}")
            ->greeting("Hello {$notifiable->full_name},")
            ->line("Your insurance claim status has been updated.")
            ->line("**Claim Details:**")
            ->line("Claim Number: {$this->claim->claim_number}")
            ->line("Status: " . ucfirst($this->newStatus))
            ->line("Claimed Amount: KES " . number_format($this->claim->claim_amount, 2))
            ->when($this->claim->approved_amount, function ($message) {
                return $message->line("Approved Amount: KES " . number_format($this->claim->approved_amount, 2));
            })
            ->action('View Claim', route('insurance.claims.show', $this->claim))
            ->line('Thank you for your patience.');
    }

    public function toSms(object $notifiable): ?string
    {
        return "Claim {$this->claim->claim_number} status: {$this->newStatus}";
    }
}
