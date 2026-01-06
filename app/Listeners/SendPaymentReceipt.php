<?php

namespace App\Listeners;

use App\Events\PaymentProcessed;
use App\Notifications\PaymentReceiptNotification;
use Illuminate\Support\Facades\Notification;

class SendPaymentReceipt
{
    public function handle(PaymentProcessed $event): void
    {
        $payment = $event->payment;
        $patient = $payment->patient;

        if ($patient && $payment->status === 'completed') {
            Notification::send($patient, new PaymentReceiptNotification($payment));
        }
    }
}
