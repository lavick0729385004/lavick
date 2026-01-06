<?php

namespace App\Notifications;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceOverdueNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Invoice $invoice
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail', 'sms'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Invoice Overdue - {$this->invoice->invoice_number}")
            ->greeting("Hello {$notifiable->full_name},")
            ->line("Your invoice is now overdue.")
            ->line("**Invoice Details:**")
            ->line("Invoice Number: {$this->invoice->invoice_number}")
            ->line("Amount Due: KES " . number_format($this->invoice->balance, 2))
            ->line("Due Date: {$this->invoice->due_date->format('d M Y')}")
            ->action('View Invoice', route('invoices.show', $this->invoice))
            ->line('Please settle your account at your earliest convenience.');
    }

    public function toSms(object $notifiable): ?string
    {
        return "Invoice {$this->invoice->invoice_number} is overdue. Balance due: KES " 
            . number_format($this->invoice->balance, 0);
    }
}
