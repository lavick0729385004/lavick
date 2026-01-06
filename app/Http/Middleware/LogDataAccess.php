<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\Audit\DataAccessLogService;
use Illuminate\Support\Facades\Auth;

class LogDataAccess
{
    private DataAccessLogService $dataAccessService;

    public function __construct(DataAccessLogService $dataAccessService)
    {
        $this->dataAccessService = $dataAccessService;
    }

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Log patient data access
        if ($request->route() && $patientId = $request->route('patient')) {
            $this->dataAccessService->logAccess(
                $patientId->id ?? $patientId,
                $request->route()->getName(),
                $patientId->id ?? $patientId,
                'view',
                $request->input('reason')
            );
        }

        return $response;
    }
}
