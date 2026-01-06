<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ZenoPayCallbackController extends Controller
{
    public function handle(Request $request)
    {
        try {
            $data = $request->all();

            // Verify ZenoPay signature
            if (!$this->verifySignature($request)) {
                return response()->json(['error' => 'Invalid signature'], 401);
            }

            $transactionId = $data['transaction_id'] ?? null;
            $status = $data['status'] ?? null;
            $amount = $data['amount'] ?? 0;

            $payment = \App\Models\Payment::where('transaction_id', $transactionId)->first();

            if ($payment && $status === 'completed') {
                $payment->update([
                    'status' => 'completed',
                    'paid_at' => now(),
                    'metadata' => array_merge($payment->metadata ?? [], $data),
                ]);

                if ($payment->invoice) {
                    $newPaidAmount = $payment->invoice->paid_amount + $payment->amount;
                    $newBalance = max(0, $payment->invoice->total_amount - $newPaidAmount);
                    $invoiceStatus = $newBalance == 0 ? 'paid' : 'partial';

                    $payment->invoice->update([
                        'paid_amount' => $newPaidAmount,
                        'balance' => $newBalance,
                        'status' => $invoiceStatus,
                    ]);
                }

                event(new \App\Events\PaymentProcessed($payment));
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            \Log::error('ZenoPay webhook error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error'], 500);
        }
    }

    private function verifySignature(Request $request): bool
    {
        $signature = $request->header('X-ZenoPay-Signature', '');
        $hash = hash_hmac('sha256', $request->getContent(), config('payment_gateways.zenopay.api_key'));
        return hash_equals($hash, $signature);
    }
}
