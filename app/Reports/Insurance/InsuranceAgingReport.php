<?php

namespace App\Reports\Insurance;

use App\Models\InsuranceClaim;

class InsuranceAgingReport
{
    public function generate(): array
    {
        $claims = InsuranceClaim::where('status', '!=', 'paid')
            ->with('insuranceCompany', 'patientInsurance')
            ->get();

        $aging = [
            '0-30' => [],
            '31-60' => [],
            '61-90' => [],
            '90+' => [],
        ];

        foreach ($claims as $claim) {
            $daysOld = now()->diffInDays($claim->created_at);
            
            if ($daysOld <= 30) {
                $aging['0-30'][] = $claim;
            } elseif ($daysOld <= 60) {
                $aging['31-60'][] = $claim;
            } elseif ($daysOld <= 90) {
                $aging['61-90'][] = $claim;
            } else {
                $aging['90+'][] = $claim;
            }
        }

        return [
            'total_pending' => $claims->count(),
            'total_amount' => $claims->sum('claim_amount'),
            'aging_buckets' => array_map(fn ($group) => [
                'count' => count($group),
                'amount' => collect($group)->sum('claim_amount'),
            ], $aging),
            'by_company' => $claims->groupBy('insuranceCompany.company_code')->map(fn ($group) => [
                'count' => $group->count(),
                'amount' => $group->sum('claim_amount'),
            ]),
        ];
    }
}
