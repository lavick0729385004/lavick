<?php

namespace App\Services\Analytics;

use App\Models\AnalyticsEvent;
use App\Models\PatientAnalytics;
use App\Models\RevenueAnalytics;
use App\Models\OperationalMetric;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function trackEvent(string $eventType, string $eventName, array $properties = []): AnalyticsEvent
    {
        return AnalyticsEvent::create([
            'event_type' => $eventType,
            'event_name' => $eventName,
            'user_id' => auth()->id(),
            'properties' => $properties,
            'session_id' => session()->getId(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    public function getEventMetrics(string $eventType, \Carbon\Carbon $startDate, \Carbon\Carbon $endDate): array
    {
        $events = AnalyticsEvent::where('event_type', $eventType)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        return [
            'total_events' => $events->count(),
            'unique_users' => $events->unique('user_id')->count(),
            'unique_sessions' => $events->unique('session_id')->count(),
            'daily_breakdown' => $events->groupBy(fn ($e) => $e->created_at->toDateString())
                ->map->count(),
        ];
    }

    public function getUserEventStats(int $userId, string $eventType = null): array
    {
        $query = AnalyticsEvent::where('user_id', $userId);
        
        if ($eventType) {
            $query->where('event_type', $eventType);
        }

        $events = $query->get();

        return [
            'total_events' => $events->count(),
            'event_breakdown' => $events->groupBy('event_name')->map->count(),
            'last_event_at' => $events->max('created_at'),
        ];
    }

    public function calculatePatientAnalytics(int $patientId): void
    {
        $patient = \App\Models\Patient::find($patientId);
        if (!$patient) return;

        $visits = $patient->appointments()
            ->where('status', 'completed')
            ->with('department')
            ->get();

        $invoices = $patient->invoices()
            ->where('status', 'paid')
            ->get();

        $totalSpent = $invoices->sum('final_amount');
        $totalVisits = $visits->count();
        $avgVisitValue = $totalVisits > 0 ? $totalSpent / $totalVisits : 0;

        PatientAnalytics::updateOrCreate(
            ['patient_id' => $patientId],
            [
                'total_visits' => $totalVisits,
                'total_spent' => $totalSpent,
                'last_visit_date' => $visits->max('appointment_date'),
                'avg_visit_value' => $avgVisitValue,
                'primary_department' => $visits->groupBy('department_id')->sortByDesc('count')->first()?->first()?->department?->name,
                'risk_score' => $this->calculateRiskScore($patient, $visits, $invoices),
                'churn_probability' => $this->calculateChurnProbability($patient, $visits),
                'lifetime_value' => $this->calculateLifetimeValue($patient, $totalSpent, $totalVisits),
            ]
        );
    }

    protected function calculateRiskScore($patient, $visits, $invoices): float
    {
        $score = 0;

        // Age risk
        if ($patient->date_of_birth) {
            $age = $patient->date_of_birth->diffInYears(now());
            if ($age > 60) $score += 15;
            if ($age < 5) $score += 10;
        }

        // Outstanding balance
        $outstanding = $patient->invoices()
            ->where('status', '!=', 'paid')
            ->sum('final_amount');
        if ($outstanding > 50000) $score += 20;

        // Low compliance
        if ($visits->count() === 0) $score += 25;

        return min($score, 100);
    }

    protected function calculateChurnProbability($patient, $visits): float
    {
        if ($visits->count() === 0) return 100;

        $lastVisit = $visits->max('appointment_date');
        if (!$lastVisit) return 100;

        $daysSinceVisit = $lastVisit->diffInDays(now());
        
        // Probability increases with days since last visit
        $probability = min(($daysSinceVisit / 365) * 100, 100);

        return $probability;
    }

    protected function calculateLifetimeValue($patient, $totalSpent, $totalVisits): float
    {
        if ($totalVisits === 0) return 0;

        $avgVisitValue = $totalSpent / $totalVisits;
        // Assume 10 more visits in lifetime
        return $avgVisitValue * 10;
    }
}
