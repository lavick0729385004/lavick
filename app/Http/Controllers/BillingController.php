<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Reports\Billing\DailyCollectionsReport;
use App\Reports\Billing\OutstandingInvoicesReport;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function quickBilling(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'items' => 'required|array|min:1',
            'items.*.service_id' => 'required|exists:services,id',
            'items.*.quantity' => 'required|numeric|min:1',
        ]);

        // This would be handled by InvoiceCreate Livewire component
        return response()->json(['message' => 'Use InvoiceCreate component for billing']);
    }

    public function reports()
    {
        $dailyReport = new DailyCollectionsReport();
        $outstandingReport = new OutstandingInvoicesReport();

        return view('billing.reports', [
            'daily_collections' => $dailyReport->generate(),
            'outstanding_invoices' => $outstandingReport->generate(),
        ]);
    }
}
