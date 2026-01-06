<?php

namespace App\Listeners;

use App\Events\PaymentProcessed;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class LogPaymentAttempt
{
    public function handle(PaymentProcessed $event): void
    {
        $payment = $event->payment;

        Log::channel('payments')->info('Payment processed', [
            'payment_id' => $payment->id,
            'payment_number' => $payment->payment_number,
            'amount' => $payment->amount,
            'gateway' => $payment->gateway,
            'status' => $payment->status,
            'patient_id' => $payment->patient_id,
            'invoice_id' => $payment->invoice_id,
            'transaction_id' => $payment->transaction_id,
            'timestamp' => now(),
        ]);
    }
}
