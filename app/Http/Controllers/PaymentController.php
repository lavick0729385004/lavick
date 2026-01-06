<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Refund;
use App\Services\PaymentGateways\PaymentGatewayFactory;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function initiate(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount' => 'required|numeric|min:1',
            'gateway' => 'required|in:mpesa_stk,paystack',
        ]);

        // This is handled by QuickPaymentModal Livewire component
        return response()->json(['message' => 'Use QuickPaymentModal component']);
    }

    public function confirm(Payment $payment)
    {
        return view('payments.confirm', ['payment' => $payment]);
    }

    public function history(Request $request)
    {
        $payments = Payment::where('patient_id', auth()->user()->patient?->id)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('payments.history', ['payments' => $payments]);
    }

    public function requestRefund(Request $request, Payment $payment)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|max:' . $payment->amount,
            'reason' => 'required|string|max:500',
        ]);

        if ($payment->status !== 'completed') {
            return response()->json(['error' => 'Only completed payments can be refunded'], 400);
        }

        $refund = Refund::create([
            'payment_id' => $payment->id,
            'amount' => $validated['amount'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return response()->json(['refund' => $refund, 'message' => 'Refund requested']);
    }

    public function refunds()
    {
        $refunds = Refund::orderBy('created_at', 'desc')->paginate(15);
        return view('payments.refunds', ['refunds' => $refunds]);
    }

    public function reconciliation()
    {
        return view('payments.reconciliation');
    }
}
