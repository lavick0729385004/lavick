<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Billing\InvoiceIndex;
use App\Livewire\Billing\InvoiceCreate;
use App\Livewire\Billing\InvoiceShow;
use App\Livewire\Insurance\CompanyIndex;
use App\Livewire\Insurance\ClaimTracker;
use App\Livewire\Insurance\PatientCoverage;

Route::middleware(['auth', 'verified'])->group(function () {
    // ============================================
    // BILLING ROUTES
    // ============================================
    Route::prefix('billing')->name('billing.')->group(function () {
        // Invoices
        Route::get('invoices', InvoiceIndex::class)->name('invoices.index');
        Route::get('invoices/create', InvoiceCreate::class)->name('invoices.create');
        Route::get('invoices/{invoice}', InvoiceShow::class)->name('invoices.show');

        // Quick billing
        Route::post('quick-billing', [\App\Http\Controllers\BillingController::class, 'quickBilling'])->name('quick');
        Route::get('billing-reports', [\App\Http\Controllers\BillingController::class, 'reports'])->name('reports');
    });

    // ============================================
    // PAYMENT ROUTES
    // ============================================
    Route::prefix('payments')->name('payments.')->group(function () {
        // Payment processing
        Route::post('initiate', [\App\Http\Controllers\PaymentController::class, 'initiate'])->name('initiate');
        Route::get('confirm/{payment}', [\App\Http\Controllers\PaymentController::class, 'confirm'])->name('confirm');
        Route::get('history', [\App\Http\Controllers\PaymentController::class, 'history'])->name('history');
        
        // Refunds
        Route::post('{payment}/refund', [\App\Http\Controllers\PaymentController::class, 'requestRefund'])->name('refund');
        Route::get('refunds', [\App\Http\Controllers\PaymentController::class, 'refunds'])->name('refunds');

        // Reconciliation
        Route::get('reconciliation', [\App\Http\Controllers\PaymentController::class, 'reconciliation'])->name('reconciliation');
    });

    // ============================================
    // INSURANCE ROUTES
    // ============================================
    Route::prefix('insurance')->name('insurance.')->group(function () {
        // Companies
        Route::get('companies', CompanyIndex::class)->name('companies.index');
        Route::get('companies/create', [\App\Http\Controllers\InsuranceController::class, 'createCompany'])->name('companies.create');

        // Schemes
        Route::get('schemes', [\App\Http\Controllers\InsuranceController::class, 'schemes'])->name('schemes.index');

        // Patient Coverage
        Route::get('patients/{patient}/coverage', PatientCoverage::class)->name('patients.coverage');

        // Pre-authorizations
        Route::get('preauthorizations', [\App\Http\Controllers\InsuranceController::class, 'preauthorizations'])->name('preauthorizations.index');
        Route::post('preauthorizations', [\App\Http\Controllers\InsuranceController::class, 'storePreauthorization'])->name('preauthorizations.store');

        // Claims
        Route::get('claims', ClaimTracker::class)->name('claims.index');
        Route::get('claims/{claim}', [\App\Http\Controllers\InsuranceController::class, 'showClaim'])->name('claims.show');
        Route::post('claims/{claim}/approve', [\App\Http\Controllers\InsuranceController::class, 'approveClaim'])->name('claims.approve');
        Route::post('claims/{claim}/reject', [\App\Http\Controllers\InsuranceController::class, 'rejectClaim'])->name('claims.reject');

        // Reconciliation
        Route::get('reconciliation', [\App\Http\Controllers\InsuranceController::class, 'reconciliation'])->name('reconciliation');
        Route::post('payments/{company}', [\App\Http\Controllers\InsuranceController::class, 'recordPayment'])->name('payments.store');
    });
});

// ============================================
// WEBHOOK ROUTES (No Auth Required)
// ============================================
require __DIR__ . '/webhooks.php';
