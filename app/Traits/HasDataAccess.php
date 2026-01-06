<?php

namespace App\Traits;

use App\Models\DataAccessLog;
use Illuminate\Support\Facades\Auth;

trait HasDataAccess
{
    /**
     * Log data access for HIPAA compliance
     */
    public function logDataAccess($accessType = 'view', $reason = null)
    {
        if (Auth::check()) {
            DataAccessLog::create([
                'user_id' => Auth::id(),
                'patient_id' => $this->patient_id ?? $this->id ?? null,
                'record_type' => get_class($this),
                'record_id' => $this->id,
                'access_type' => $accessType,
                'access_reason' => $reason,
                'ip_address' => request()->ip(),
            ]);
        }
    }

    public function accessLogs()
    {
        return DataAccessLog::where('record_type', get_class($this))
            ->where('record_id', $this->id)
            ->orderBy('created_at', 'desc');
    }
}
