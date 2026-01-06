<?php

namespace App\Services\PaymentGateways;

use App\Models\Payment;
use App\Models\PaymentGatewayLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MpesaStkService implements PaymentGatewayInterface
{
    private string $consumerKey;
    private string $consumerSecret;
    private string $businessShortCode;
    private string $passkey;
    private string $callbackUrl;
    private bool $isProduction;

    public function __construct()
    {
        $this->consumerKey = config('payment_gateways.mpesa_stk.consumer_key');
        $this->consumerSecret = config('payment_gateways.mpesa_stk.consumer_secret');
        $this->businessShortCode = config('payment_gateways.mpesa_stk.business_short_code');
        $this->passkey = config('payment_gateways.mpesa_stk.passkey');
        $this->callbackUrl = config('payment_gateways.mpesa_stk.callback_url');
        $this->isProduction = config('payment_gateways.mpesa_stk.is_production', false);
    }

    public function initiate(Payment $payment): array
    {
        if (!$this->validateAmount($payment->amount)) {
            return [
                'status' => 'error',
                'message' => 'Amount outside gateway limits',
            ];
        }

        try {
            $accessToken = $this->getAccessToken();
            $timestamp = now()->format('YmdHis');
            $password = base64_encode($this->businessShortCode . $this->passkey . $timestamp);

            $response = Http::withToken($accessToken)
                ->post($this->getBaseUrl() . '/mpesa/stkpush/v1/processrequest', [
                    'BusinessShortCode' => $this->businessShortCode,
                    'Password' => $password,
                    'Timestamp' => $timestamp,
                    'TransactionType' => 'CustomerPayBillOnline',
                    'Amount' => (int)$payment->amount,
                    'PartyA' => $this->sanitizePhoneNumber($payment->patient->phone),
                    'PartyB' => $this->businessShortCode,
                    'PhoneNumber' => $this->sanitizePhoneNumber($payment->patient->phone),
                    'CallBackURL' => $this->callbackUrl,
                    'AccountReference' => $payment->payment_number,
                    'TransactionDesc' => 'Medical Bill Payment',
                ]);

            $this->logTransaction($payment, 'outbound', '/mpesa/stkpush', null, $response->json());

            if ($response->successful()) {
                $data = $response->json();
                return [
                    'status' => 'success',
                    'message' => 'STK Push sent',
                    'request_id' => $data['RequestID'] ?? null,
                    'checkout_request_id' => $data['CheckoutRequestID'] ?? null,
                ];
            }

            return [
                'status' => 'error',
                'message' => $response->json()['errorMessage'] ?? 'STK Push failed',
            ];
        } catch (\Exception $e) {
            Log::error('M-Pesa STK initiation error', ['error' => $e->getMessage()]);
            return [
                'status' => 'error',
                'message' => 'Payment initiation failed',
            ];
        }
    }

    public function callback(array $data): ?Payment
    {
        $body = $data['Body']['stkCallback'] ?? [];
        $checkoutRequestID = $body['CheckoutRequestID'] ?? null;
        $resultCode = $body['ResultCode'] ?? 1;
        $resultDesc = $body['ResultDesc'] ?? 'Unknown error';

        $payment = Payment::where('gateway_reference', $checkoutRequestID)->first();
        if (!$payment) {
            return null;
        }

        if ($resultCode == 0) {
            $callbackMetadata = collect($body['CallbackMetadata']['Item'] ?? [])
                ->keyBy('Name')
                ->mapWithKeys(fn ($item) => [$item['Name'] => $item['Value']])
                ->all();

            $payment->update([
                'status' => 'completed',
                'transaction_id' => $callbackMetadata['MpesaReceiptNumber'] ?? null,
                'paid_at' => now(),
                'metadata' => array_merge($payment->metadata ?? [], $callbackMetadata),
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
        } else {
            $payment->update([
                'status' => 'failed',
                'metadata' => array_merge($payment->metadata ?? [], ['error' => $resultDesc]),
            ]);
        }

        return $payment;
    }

    public function query(string $reference): array
    {
        try {
            $accessToken = $this->getAccessToken();
            $timestamp = now()->format('YmdHis');
            $password = base64_encode($this->businessShortCode . $this->passkey . $timestamp);

            $response = Http::withToken($accessToken)
                ->post($this->getBaseUrl() . '/mpesa/stkpushquery/v1/query', [
                    'BusinessShortCode' => $this->businessShortCode,
                    'Password' => $password,
                    'Timestamp' => $timestamp,
                    'CheckoutRequestID' => $reference,
                ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('M-Pesa query error', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'Query failed'];
        }
    }

    public function refund(Payment $payment, float $amount): array
    {
        try {
            $accessToken = $this->getAccessToken();

            $response = Http::withToken($accessToken)
                ->post($this->getBaseUrl() . '/mpesa/reversal/v1/request', [
                    'Initiator' => config('payment_gateways.mpesa_stk.initiator_name'),
                    'SecurityCredential' => $this->getSecurityCredential(),
                    'CommandID' => 'TransactionReversal',
                    'TransactionID' => $payment->transaction_id,
                    'Amount' => (int)$amount,
                    'ReceiverParty' => $this->businessShortCode,
                    'RecieverIdentifierType' => '11',
                    'ResultURL' => $this->callbackUrl,
                    'QueueTimeOutURL' => $this->callbackUrl,
                    'Remarks' => 'Refund for invoice ' . $payment->invoice?->invoice_number,
                ]);

            return $response->json();
        } catch (\Exception $e) {
            Log::error('M-Pesa refund error', ['error' => $e->getMessage()]);
            return ['status' => 'error', 'message' => 'Refund failed'];
        }
    }

    public function validateAmount(float $amount): bool
    {
        return $amount >= 1 && $amount <= 500000;
    }

    private function getAccessToken(): string
    {
        $url = $this->getBaseUrl() . '/oauth/v1/generate?grant_type=client_credentials';

        $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
            ->get($url);

        return $response->json()['access_token'] ?? '';
    }

    private function getBaseUrl(): string
    {
        return $this->isProduction
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    private function sanitizePhoneNumber(string $phone): string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }
        return $phone;
    }

    private function getSecurityCredential(): string
    {
        // In production, this should be encrypted with M-Pesa's public certificate
        return base64_encode(config('payment_gateways.mpesa_stk.initiator_password'));
    }

    private function logTransaction(Payment $payment, string $direction, string $endpoint, ?array $request, ?array $response): void
    {
        PaymentGatewayLog::create([
            'gateway_id' => $payment->gateway ?? 1,
            'payment_id' => $payment->id,
            'direction' => $direction,
            'endpoint' => $endpoint,
            'request_payload' => $request,
            'response_payload' => $response,
            'status_code' => $response['ResponseCode'] ?? null,
        ]);
    }
}
