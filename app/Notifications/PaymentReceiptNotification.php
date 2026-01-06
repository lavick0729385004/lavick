<?php

namespace App\Notifications;

use App\Models\Payment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\SlackMessage;
use Illuminate\Notifications\Notification;

class PaymentReceiptNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Payment $payment
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'sms']; // 'slack' if needed
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Payment Receipt - {$this->payment->payment_number}")
            ->greeting("Hello {$notifiable->full_name},")
            ->line("Thank you for your payment.")
            ->line("**Payment Details:**")
            ->line("Payment Number: {$this->payment->payment_number}")
            ->line("Amount: KES " . number_format($this->payment->amount, 2))
            ->line("Date: {$this->payment->paid_at->format('d M Y H:i')}")
            ->line("Gateway: {$this->payment->gateway}")
            ->action('View Invoice', route('invoices.show', $this->payment->invoice))
            ->line('Thank you for choosing our services!');
    }

    public function toSms(object $notifiable): ?string
    {
        return "Your payment of KES " . number_format($this->payment->amount, 0) 
            . " has been received. Ref: {$this->payment->payment_number}";
    }
}
