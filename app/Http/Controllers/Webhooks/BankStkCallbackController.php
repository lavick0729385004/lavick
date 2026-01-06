<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BankStkCallbackController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $data = $request->all();

            // Parse bank callback and update payment
            $transactionId = $data['transaction_id'] ?? null;
            $status = $data['status'] ?? null;
            $amount = $data['amount'] ?? 0;

            // Update payment in system
            $payment = \App\Models\Payment::where('transaction_id', $transactionId)->first();

            if ($payment && $status === 'success') {
                $payment->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                ]);

                // Update invoice
                if ($payment->invoice) {
                    $newPaidAmount = $payment->invoice->paid_amount + $payment->amount;
                    $newBalance = max(0, $payment->invoice->total_amount - $newPaidAmount);
                    $status = $newBalance == 0 ? 'paid' : 'partial';

                    $payment->invoice->update([
                        'paid_amount' => $newPaidAmount,
                        'balance' => $newBalance,
                        'status' => $status,
                    ]);
                }

                event(new \App\Events\PaymentProcessed($payment));
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            \Log::error('Bank STK webhook error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error'], 500);
        }
    }
}
