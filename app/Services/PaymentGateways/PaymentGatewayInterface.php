<?php

namespace App\Services\PaymentGateways;

use App\Models\Payment;

interface PaymentGatewayInterface
{
    /**
     * Initialize a payment with the gateway
     * Returns array with redirect_url, status, reference, etc
     */
    public function initiate(Payment $payment): array;

    /**
     * Handle callback/webhook from gateway
     * Returns updated Payment
     */
    public function callback(array $data): ?Payment;

    /**
     * Query transaction status from gateway
     */
    public function query(string $reference): array;

    /**
     * Initiate refund through gateway
     */
    public function refund(Payment $payment, float $amount): array;

    /**
     * Validate if payment amount is within gateway limits
     */
    public function validateAmount(float $amount): bool;
}
