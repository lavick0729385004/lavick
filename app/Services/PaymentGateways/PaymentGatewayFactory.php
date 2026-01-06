<?php

namespace App\Services\PaymentGateways;

use App\Models\Payment;
use App\Services\PaymentGateways\MpesaStkService;
use App\Services\PaymentGateways\PaystackService;

class PaymentGatewayFactory
{
    public static function make(string $gateway): PaymentGatewayInterface
    {
        return match($gateway) {
            'mpesa_stk' => new MpesaStkService(),
            'paystack' => new PaystackService(),
            default => throw new \InvalidArgumentException("Gateway {$gateway} not supported"),
        };
    }

    public static function getDefaultGateway(): PaymentGatewayInterface
    {
        $code = config('payment_gateways.default_gateway', 'mpesa_stk');
        return self::make($code);
    }

    public static function getAvailableGateways(): array
    {
        return [
            'mpesa_stk' => 'M-Pesa (STK Push)',
            'paystack' => 'Paystack',
        ];
    }
}
