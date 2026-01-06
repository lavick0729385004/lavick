<?php

namespace App\Services\Analytics;

use App\Models\PatientAnalytics;
use App\Models\Visit;
use App\Models\Invoice;
use Carbon\Carbon;

class PatientAnalyticsService
{
    public function refreshPatientAnalytics($patientId = null)
    {
        $query = PatientAnalytics::query();
        
        if ($patientId) {
            $query->where('patient_id', $patientId);
        }

        foreach ($query->get() as $analytics) {
            $this->calculatePatientMetrics($analytics);
        }
    }

    private function calculatePatientMetrics(PatientAnalytics $analytics)
    {
        $patient = $analytics->patient;
        
        // Visit metrics
        $visits = Visit::where('patient_id', $patient->id)->get();
        $analytics->total_visits = $visits->count();
        $analytics->last_visit_date = $visits->max('visit_date');

        // Revenue metrics
        $invoices = Invoice::where('patient_id', $patient->id)->get();
        $analytics->total_spent = $invoices->sum('total_amount');
        $analytics->avg_visit_value = $analytics->total_visits > 0 
            ? $analytics->total_spent / $analytics->total_visits 
            : 0;

        // Risk and churn scoring
        $lastVisitDays = $analytics->last_visit_date 
            ? $analytics->last_visit_date->diffInDays(now())
            : 999;

        // Risk score: High if haven't visited recently
        $analytics->risk_score = min(100, ($lastVisitDays / 90) * 100);

        // Churn probability: High if declining visit frequency
        $visitLast90Days = Visit::where('patient_id', $patient->id)
            ->where('visit_date', '>=', now()->subDays(90))
            ->count();
        
        $analytics->churn_probability = $visitLast90Days < ($analytics->total_visits / 12) 
            ? 75 
            : 25;

        // Lifetime value: Projected future revenue
        if ($analytics->total_visits > 0) {
            $monthsActive = max(1, $patient->created_at->diffInMonths(now()));
            $monthlyAvg = $analytics->total_spent / $monthsActive;
            $analytics->lifetime_value = $monthlyAvg * 36; // 3-year projection
        }

        $analytics->save();
    }

    public function getPatientRiskMatrix()
    {
        return PatientAnalytics::selectRaw('risk_score, COUNT(*) as count')
            ->groupByRaw('FLOOR(risk_score / 10) * 10')
            ->get();
    }

    public function getChurnRiskPatients(int $limit = 50)
    {
        return PatientAnalytics::churnRisk()
            ->with('patient')
            ->orderByDesc('churn_probability')
            ->limit($limit)
            ->get();
    }
}
