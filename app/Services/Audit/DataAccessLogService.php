<?php

namespace App\Services\Audit;

use App\Models\DataAccessLog;
use Illuminate\Support\Facades\Auth;

class DataAccessLogService
{
    /**
     * Log HIPAA-compliant patient data access
     */
    public function logAccess($patientId, $recordType, $recordId, $accessType = 'view', $reason = null)
    {
        return DataAccessLog::create([
            'user_id' => Auth::id(),
            'patient_id' => $patientId,
            'record_type' => $recordType,
            'record_id' => $recordId,
            'access_type' => $accessType,
            'access_reason' => $reason,
            'ip_address' => request()->ip(),
        ]);
    }

    public function getPatientAccessLog($patientId, $days = 90)
    {
        return DataAccessLog::where('patient_id', $patientId)
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUserAccessLog($userId, $days = 90)
    {
        return DataAccessLog::where('user_id', $userId)
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUnauthorizedAccessAttempts($days = 7)
    {
        // This would need to be tracked separately
        // For now, it logs actual access
        return DataAccessLog::where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function generateComplianceReport($days = 90)
    {
        $logs = DataAccessLog::where('created_at', '>=', now()->subDays($days))->get();

        return [
            'period_days' => $days,
            'total_accesses' => $logs->count(),
            'by_access_type' => $logs->groupBy('access_type')->map->count(),
            'by_record_type' => $logs->groupBy('record_type')->map->count(),
            'top_accessed_patients' => $logs->groupBy('patient_id')->map->count()->sortDesc()->take(10),
            'top_accessing_users' => $logs->groupBy('user_id')->map->count()->sortDesc()->take(10),
        ];
    }

    public function cleanup($daysOld = 2555) // ~7 years for HIPAA
    {
        return DataAccessLog::where('created_at', '<', now()->subDays($daysOld))->delete();
    }
}
