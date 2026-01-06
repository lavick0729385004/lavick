<?php

namespace App\Listeners;

use App\Events\PaymentProcessed;
use App\Models\Invoice;
use Illuminate\Support\Facades\Log;

class UpdateInvoiceOnPayment
{
    public function handle(PaymentProcessed $event): void
    {
        $payment = $event->payment;

        if ($payment->invoice) {
            $invoice = $payment->invoice;

            // Recalculate invoice totals
            $newPaidAmount = $invoice->paid_amount;
            if ($payment->status === 'completed') {
                $newPaidAmount += $payment->amount;
            }

            $newBalance = max(0, $invoice->total_amount - $newPaidAmount);
            $status = $newBalance == 0 ? 'paid' : ($newPaidAmount > 0 ? 'partial' : 'pending');

            $invoice->update([
                'paid_amount' => $newPaidAmount,
                'balance' => $newBalance,
                'status' => $status,
            ]);

            Log::info('Invoice updated after payment', [
                'invoice_id' => $invoice->id,
                'payment_id' => $payment->id,
                'new_status' => $status,
            ]);
        }
    }
}
