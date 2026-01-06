<?php

namespace App\Services\PaymentGateways;

use App\Models\Payment;

class PaystackService implements PaymentGatewayInterface
{
    private string $secretKey;
    private string $publicKey;
    private string $baseUrl = 'https://api.paystack.co';

    public function __construct()
    {
        $this->secretKey = config('payment_gateways.paystack.secret_key');
        $this->publicKey = config('payment_gateways.paystack.public_key');
    }

    public function initiate(Payment $payment): array
    {
        if (!$this->validateAmount($payment->amount)) {
            return [
                'status' => 'error',
                'message' => 'Amount outside gateway limits',
            ];
        }

        $data = [
            'email' => $payment->patient->email,
            'amount' => (int)($payment->amount * 100), // Paystack uses cents
            'reference' => $payment->payment_number,
            'callback_url' => route('webhooks.paystack'),
            'metadata' => [
                'patient_id' => $payment->patient_id,
                'invoice_id' => $payment->invoice_id,
                'patient_name' => $payment->patient->full_name,
            ],
        ];

        return [
            'status' => 'success',
            'authorization_url' => $this->getAuthorizationUrl($payment->payment_number, $data),
            'access_code' => 'paystack_access_' . uniqid(),
        ];
    }

    public function callback(array $data): ?Payment
    {
        $reference = $data['reference'] ?? null;
        $payment = Payment::where('payment_number', $reference)->first();

        if (!$payment) {
            return null;
        }

        if ($data['status'] === 'success') {
            $payment->update([
                'status' => 'completed',
                'transaction_id' => $data['transaction_id'] ?? null,
                'paid_at' => now(),
                'metadata' => array_merge($payment->metadata ?? [], $data),
            ]);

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
        } else {
            $payment->update(['status' => 'failed']);
        }

        return $payment;
    }

    public function query(string $reference): array
    {
        // Implement Paystack verify endpoint
        return ['status' => 'pending'];
    }

    public function refund(Payment $payment, float $amount): array
    {
        // Implement Paystack refund
        return ['status' => 'success'];
    }

    public function validateAmount(float $amount): bool
    {
        return $amount >= 1 && $amount <= 500000;
    }

    private function getAuthorizationUrl(string $reference, array $data): string
    {
        return "https://checkout.paystack.com/pay/{$this->publicKey}?reference={$reference}";
    }
}
