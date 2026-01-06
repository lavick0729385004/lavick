<?php

namespace App\Http\Controllers;

use App\Models\InsuranceCompany;
use App\Models\InsuranceScheme;
use App\Models\InsuranceClaim;
use App\Models\InsurancePreauthorization;
use Illuminate\Http\Request;

class InsuranceController extends Controller
{
    public function createCompany()
    {
        return view('insurance.create-company');
    }

    public function schemes()
    {
        $schemes = InsuranceScheme::with('insuranceCompany')->paginate(15);
        return view('insurance.schemes', ['schemes' => $schemes]);
    }

    public function preauthorizations()
    {
        $preauthes = InsurancePreauthorization::with('patientInsurance', 'visit')
            ->paginate(15);
        
        return view('insurance.preauthorizations', ['preauthes' => $preauthes]);
    }

    public function storePreauthorization(Request $request)
    {
        // This is handled by PreauthorizationRequest Livewire component
        return response()->json(['message' => 'Use PreauthorizationRequest component']);
    }

    public function showClaim(InsuranceClaim $claim)
    {
        return view('insurance.claim-show', ['claim' => $claim]);
    }

    public function approveClaim(Request $request, InsuranceClaim $claim)
    {
        $validated = $request->validate([
            'approved_amount' => 'required|numeric|min:0|max:' . $claim->claim_amount,
        ]);

        $claim->update([
            'status' => 'approved',
            'approved_amount' => $validated['approved_amount'],
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        event(new \App\Events\ClaimStatusChanged($claim, 'submitted', 'approved'));

        return response()->json(['message' => 'Claim approved']);
    }

    public function rejectClaim(Request $request, InsuranceClaim $claim)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:500',
        ]);

        $claim->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['reason'],
            'reviewed_at' => now(),
            'reviewed_by' => auth()->id(),
        ]);

        event(new \App\Events\ClaimStatusChanged($claim, 'submitted', 'rejected'));

        return response()->json(['message' => 'Claim rejected']);
    }

    public function reconciliation()
    {
        return view('insurance.reconciliation');
    }

    public function recordPayment(Request $request, InsuranceCompany $company)
    {
        $validated = $request->validate([
            'claim_ids' => 'required|array',
            'total_amount' => 'required|numeric|min:1',
            'payment_reference' => 'required|string',
        ]);

        $payment = \App\Models\InsurancePayment::create([
            'insurance_company_id' => $company->id,
            'claim_ids' => $validated['claim_ids'],
            'total_amount' => $validated['total_amount'],
            'payment_reference' => $validated['payment_reference'],
            'payment_date' => now(),
            'reconciled_by' => auth()->id(),
        ]);

        return response()->json(['message' => 'Payment recorded', 'payment' => $payment]);
    }
}
