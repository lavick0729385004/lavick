<?php

use App\Livewire\Appointment\AppointmentCalendar;
use App\Livewire\Appointment\AppointmentIndex;
use App\Livewire\Appointment\AppointmentScheduler;
use App\Livewire\Patient\PatientCreate;
use App\Livewire\Patient\PatientEdit;
use App\Livewire\Patient\PatientIndex;
use App\Livewire\Patient\PatientShow;
use App\Livewire\Pharmacy\DrugIndex;
use App\Livewire\Pharmacy\DrugForm;
use App\Livewire\Pharmacy\PrescriptionQueue;
use App\Livewire\Pharmacy\DispensingForm;
use App\Livewire\Pharmacy\DrugInteractionChecker;
use App\Livewire\Pharmacy\PrescriptionHistory;
use App\Livewire\Inventory\Dashboard as InventoryDashboard;
use App\Livewire\Inventory\StockIndex;
use App\Livewire\Inventory\StockAdjustment;
use App\Livewire\Inventory\PurchaseOrderIndex;
use App\Livewire\Inventory\PurchaseOrderForm;
use App\Livewire\Inventory\GoodsReceiving;
use App\Livewire\Inventory\ExpiryTracker;
use App\Livewire\Inventory\SupplierIndex;
use App\Livewire\Lab\TestCatalog;
use App\Livewire\Lab\OrdersQueue;
use App\Livewire\Lab\SampleCollection;
use App\Livewire\Lab\ResultEntry;
use App\Livewire\Lab\PatientLabHistory;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'verified'])->group(function () {
    // Patient Management Routes
    Route::prefix('patients')->name('patients.')->group(function () {
        Route::get('/', PatientIndex::class)->name('index')->middleware('can:patients.view');
        Route::get('/create', PatientCreate::class)->name('create')->middleware('can:patients.create');
        Route::get('/{patient}', PatientShow::class)->name('show')->middleware('can:patients.view');
        Route::get('/{patient}/edit', PatientEdit::class)->name('edit')->middleware('can:patients.edit');
    });

    // Appointment Routes
    Route::prefix('appointments')->name('appointments.')->group(function () {
        Route::get('/', AppointmentIndex::class)->name('index')->middleware('can:appointments.view');
        Route::get('/create', AppointmentScheduler::class)->name('create')->middleware('can:appointments.create');
        Route::get('/calendar', AppointmentCalendar::class)->name('calendar')->middleware('can:appointments.view');
    });

    // EHR Routes
    Route::prefix('ehr')->name('ehr.')->group(function () {
        // Health records will be accessible from patient show page
    });

    // Pharmacy Routes
    Route::prefix('pharmacy')->name('pharmacy.')->group(function () {
        // Drug Management
        Route::prefix('drugs')->group(function () {
            Route::get('/', DrugIndex::class)->name('index')->middleware('can:pharmacy.view');
            Route::get('/create', DrugForm::class)->name('create')->middleware('can:pharmacy.manage');
            Route::get('/{drug}/edit', DrugForm::class)->name('edit')->middleware('can:pharmacy.manage');
        });

        // Prescriptions
        Route::prefix('prescriptions')->group(function () {
            Route::get('/', PrescriptionQueue::class)->name('queue')->middleware('can:pharmacy.dispense');
            Route::get('/{prescription}/dispense', DispensingForm::class)->name('dispense')->middleware('can:pharmacy.dispense');
            Route::get('/patient/{patient}/history', PrescriptionHistory::class)->name('history')->middleware('can:pharmacy.view');
        });

        // Tools
        Route::get('/interaction-checker', DrugInteractionChecker::class)->name('interaction-checker')->middleware('can:pharmacy.view');
    });

    // Inventory Routes
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/', InventoryDashboard::class)->name('dashboard')->middleware('can:inventory.view');

        // Stock Management
        Route::prefix('stock')->group(function () {
            Route::get('/', StockIndex::class)->name('index')->middleware('can:inventory.view');
            Route::get('/{item}/adjust', StockAdjustment::class)->name('adjust')->middleware('can:inventory.manage');
        });

        // Purchase Orders
        Route::prefix('purchase-orders')->group(function () {
            Route::get('/', PurchaseOrderIndex::class)->name('index')->middleware('can:inventory.view');
            Route::get('/create', PurchaseOrderForm::class)->name('create')->middleware('can:inventory.manage');
            Route::get('/{po}/edit', PurchaseOrderForm::class)->name('edit')->middleware('can:inventory.manage');
            Route::get('/{po}/receive', GoodsReceiving::class)->name('receive')->middleware('can:inventory.manage');
        });

        // Tracking
        Route::get('/expiry', ExpiryTracker::class)->name('expiry-tracker')->middleware('can:inventory.view');

        // Suppliers
        Route::get('/suppliers', SupplierIndex::class)->name('suppliers')->middleware('can:inventory.view');
    });

    // Lab & Diagnostics Routes
    Route::prefix('lab')->name('lab.')->group(function () {
        // Test Catalog
        Route::prefix('tests')->group(function () {
            Route::get('/', TestCatalog::class)->name('index')->middleware('can:lab.view');
            Route::get('/create', TestCatalog::class)->name('create')->middleware('can:lab.manage');
        });

        // Orders
        Route::prefix('orders')->group(function () {
            Route::get('/', OrdersQueue::class)->name('queue')->middleware('can:lab.view');
            Route::get('/{order}/sample-collection', SampleCollection::class)->name('sample-collection')->middleware('can:lab.collect');
        });

        // Results
        Route::prefix('results')->group(function () {
            Route::get('/{item}', ResultEntry::class)->name('entry')->middleware('can:lab.result');
        });

        // Patient History
        Route::get('/patient/{patient}/history', PatientLabHistory::class)->name('patient-history')->middleware('can:lab.view');
    });

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// Public routes
Route::get('/', function () {
    return view('welcome');
});
