<?php

return [
    'default_gateway' => env('PAYMENT_GATEWAY_DEFAULT', 'mpesa_stk'),

    'mpesa_stk' => [
        'name' => 'M-Pesa STK Push',
        'consumer_key' => env('MPESA_CONSUMER_KEY'),
        'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
        'business_short_code' => env('MPESA_BUSINESS_SHORT_CODE'),
        'passkey' => env('MPESA_PASSKEY'),
        'callback_url' => env('MPESA_CALLBACK_URL', url('/webhooks/mpesa/callback')),
        'initiator_name' => env('MPESA_INITIATOR_NAME'),
        'initiator_password' => env('MPESA_INITIATOR_PASSWORD'),
        'is_production' => env('MPESA_IS_PRODUCTION', false),
        'min_amount' => 1,
        'max_amount' => 500000,
        'currency' => 'KES',
        'timeout' => 30,
    ],

    'mpesa_paybill' => [
        'name' => 'M-Pesa Paybill',
        'business_short_code' => env('MPESA_PAYBILL_CODE'),
        'paybill_name' => env('MPESA_PAYBILL_NAME'),
        'validation_url' => env('MPESA_VALIDATION_URL', url('/webhooks/mpesa/validation')),
        'confirmation_url' => env('MPESA_CONFIRMATION_URL', url('/webhooks/mpesa/confirmation')),
        'is_production' => env('MPESA_IS_PRODUCTION', false),
        'min_amount' => 1,
        'max_amount' => 500000,
        'currency' => 'KES',
    ],

    'mpesa_till' => [
        'name' => 'M-Pesa Buy Goods Till',
        'till_number' => env('MPESA_TILL_NUMBER'),
        'till_name' => env('MPESA_TILL_NAME'),
        'consumer_key' => env('MPESA_CONSUMER_KEY'),
        'consumer_secret' => env('MPESA_CONSUMER_SECRET'),
        'callback_url' => env('MPESA_TILL_CALLBACK_URL', url('/webhooks/mpesa/till/callback')),
        'is_production' => env('MPESA_IS_PRODUCTION', false),
        'min_amount' => 1,
        'max_amount' => 500000,
        'currency' => 'KES',
    ],

    'bank_stk' => [
        'name' => 'Bank STK',
        'api_key' => env('BANK_STK_API_KEY'),
        'api_secret' => env('BANK_STK_API_SECRET'),
        'callback_url' => env('BANK_STK_CALLBACK_URL', url('/webhooks/bank/callback')),
        'supported_banks' => ['KCB', 'Equity', 'I&M', 'Standard', 'Co-op', 'Barclays', 'NCBA'],
        'min_amount' => 100,
        'max_amount' => 1000000,
        'currency' => 'KES',
    ],

    'paystack' => [
        'name' => 'Paystack',
        'public_key' => env('PAYSTACK_PUBLIC_KEY'),
        'secret_key' => env('PAYSTACK_SECRET_KEY'),
        'callback_url' => env('PAYSTACK_CALLBACK_URL', url('/webhooks/paystack')),
        'min_amount' => 100,
        'max_amount' => 500000,
        'currency' => 'NGN',
        'timeout' => 30,
    ],

    'zenopay' => [
        'name' => 'ZenoPay',
        'merchant_id' => env('ZENOPAY_MERCHANT_ID'),
        'api_key' => env('ZENOPAY_API_KEY'),
        'callback_url' => env('ZENOPAY_CALLBACK_URL', url('/webhooks/zenopay')),
        'supported_channels' => ['MOPESA', 'TIGOPESA', 'AIRTEL'],
        'min_amount' => 500,
        'max_amount' => 1000000,
        'currency' => 'TZS',
    ],

    'pci_compliance' => [
        'encrypt_gateway_config' => true,
        'log_all_transactions' => true,
        'log_request_payloads' => true,
        'log_response_payloads' => true,
        'retention_days' => 2555, // ~7 years for PCI DSS compliance
        'mask_card_numbers' => true,
        'require_ssl' => env('APP_ENV') === 'production',
    ],

    'webhook_secret' => env('WEBHOOK_SECRET'),
    'webhook_timeout' => 30,

    'retry_policy' => [
        'max_attempts' => 3,
        'delay_seconds' => 300, // 5 minutes between retries
        'backoff_multiplier' => 2,
    ],

    'rate_limiting' => [
        'enabled' => true,
        'max_requests' => 100,
        'window_seconds' => 60,
    ],
];
