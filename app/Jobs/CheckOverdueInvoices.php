<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Notifications\InvoiceOverdueNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class CheckOverdueInvoices implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $overdueInvoices = Invoice::where('status', '!=', 'paid')
            ->where('due_date', '<', now()->date())
            ->get();

        foreach ($overdueInvoices as $invoice) {
            // Update status to overdue if it was pending/partial
            if (in_array($invoice->status, ['pending', 'partial'])) {
                $invoice->update(['status' => 'overdue']);
            }

            // Notify patient
            Notification::send($invoice->patient, new InvoiceOverdueNotification($invoice));
        }

        \Log::info("Checked {$overdueInvoices->count()} overdue invoices");
    }
}
