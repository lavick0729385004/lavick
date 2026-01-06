<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\PaymentGateways\PaystackService;
use Illuminate\Http\Request;

class PaystackCallbackController extends Controller
{
    public function handle(Request $request)
    {
        try {
            // Verify webhook signature
            if (!$this->verifySignature($request)) {
                return response()->json(['error' => 'Invalid signature'], 401);
            }

            $data = $request->all();
            $service = new PaystackService();

            $payment = $service->callback($data);

            if ($payment) {
                event(new \App\Events\PaymentProcessed($payment));
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            \Log::error('Paystack webhook error', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Error'], 500);
        }
    }

    private function verifySignature(Request $request): bool
    {
        $hash = hash_hmac('sha512', $request->getContent(), config('payment_gateways.paystack.secret_key'));
        return hash_equals($hash, $request->header('X-Paystack-Signature', ''));
    }
}
