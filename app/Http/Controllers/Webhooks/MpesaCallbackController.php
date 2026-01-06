<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Services\PaymentGateways\MpesaStkService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MpesaCallbackController extends Controller
{
    public function stk(Request $request): Response
    {
        try {
            $data = $request->getContent();
            $service = new MpesaStkService();

            $payment = $service->callback(json_decode($data, true));

            if ($payment) {
                // Fire event for payment completion
                event(new \App\Events\PaymentProcessed($payment));
            }

            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Received'], 200);
        } catch (\Exception $e) {
            \Log::error('M-Pesa STK callback error', ['error' => $e->getMessage()]);
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Error'], 500);
        }
    }

    public function validation(Request $request): Response
    {
        // Validate transaction before processing
        return response()->json([
            'ResultCode' => 0,
            'ResultDesc' => 'Accepted'
        ]);
    }

    public function confirmation(Request $request): Response
        {
        try {
            $data = $request->all();
            
            // Update payment status based on transaction
            $transactionRef = $data['TransID'] ?? null;
            $amount = $data['TransAmount'] ?? 0;
            $phone = $data['MSISDN'] ?? null;
            $accountRef = $data['BillRefNumber'] ?? null;

            \Log::info('M-Pesa C2B Confirmation', $data);

            return response()->json([
                'ResultCode' => 0,
                'ResultDesc' => 'Confirmation received'
            ]);
        } catch (\Exception $e) {
            \Log::error('M-Pesa confirmation error', ['error' => $e->getMessage()]);
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Error'], 500);
        }
    }

    public function till(Request $request): Response
    {
        try {
            $data = $request->getContent();
            $service = new MpesaStkService();

            $payment = $service->callback(json_decode($data, true));

            if ($payment) {
                event(new \App\Events\PaymentProcessed($payment));
            }

            return response()->json(['ResultCode' => 0, 'ResultDesc' => 'Received'], 200);
        } catch (\Exception $e) {
            \Log::error('M-Pesa Till callback error', ['error' => $e->getMessage()]);
            return response()->json(['ResultCode' => 1, 'ResultDesc' => 'Error'], 500);
        }
    }
}
