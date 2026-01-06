<?php

namespace App\Services\Audit;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class ReportExportLogger
{
    public function logExport($reportName, $format = 'pdf', $filters = [])
    {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'auditable_type' => 'Report',
            'auditable_id' => 0,
            'event' => 'exported',
            'new_values' => [
                'report_name' => $reportName,
                'format' => $format,
                'filters' => $filters,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->url(),
            'method' => request()->method(),
            'tags' => ['export', $reportName],
        ]);
    }

    public function logPrint($documentName, $pages = null)
    {
        return AuditLog::create([
            'user_id' => Auth::id(),
            'auditable_type' => 'Document',
            'auditable_id' => 0,
            'event' => 'printed',
            'new_values' => [
                'document_name' => $documentName,
                'pages' => $pages,
            ],
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'url' => request()->url(),
            'method' => request()->method(),
            'tags' => ['print', $documentName],
        ]);
    }

    public function getExportHistory($days = 30)
    {
        return AuditLog::where('event', 'exported')
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getPrintHistory($days = 30)
    {
        return AuditLog::where('event', 'printed')
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getUserExports($userId, $days = 90)
    {
        return AuditLog::where('user_id', $userId)
            ->where('event', 'exported')
            ->where('created_at', '>=', now()->subDays($days))
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function cleanup($daysOld = 365)
    {
        return AuditLog::where('event', 'exported')
            ->orWhere('event', 'printed')
            ->where('created_at', '<', now()->subDays($daysOld))
            ->delete();
    }
}
