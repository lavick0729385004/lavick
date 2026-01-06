<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Webhooks\MpesaCallbackController;
use App\Http\Controllers\Webhooks\PaystackCallbackController;
use App\Http\Controllers\Webhooks\BankStkCallbackController;
use App\Http\Controllers\Webhooks\ZenoPayCallbackController;

Route::prefix('webhooks')->name('webhooks.')->withoutMiddleware(['web'])->group(function () {
    // M-Pesa STK Callback
    Route::post('mpesa/callback', [MpesaCallbackController::class, 'stk'])
        ->name('mpesa.stk');

    // M-Pesa C2B Validation
    Route::post('mpesa/validation', [MpesaCallbackController::class, 'validation'])
        ->name('mpesa.validation');

    // M-Pesa C2B Confirmation
    Route::post('mpesa/confirmation', [MpesaCallbackController::class, 'confirmation'])
        ->name('mpesa.confirmation');

    // M-Pesa Till Callback
    Route::post('mpesa/till/callback', [MpesaCallbackController::class, 'till'])
        ->name('mpesa.till');

    // Paystack Callback
    Route::post('paystack', [PaystackCallbackController::class, 'handle'])
        ->name('paystack');

    // Bank STK Callback
    Route::post('bank/callback', [BankStkCallbackController::class, 'handle'])
        ->name('bank.stk');

    // ZenoPay Callback
    Route::post('zenopay', [ZenoPayCallbackController::class, 'handle'])
        ->name('zenopay');
});
