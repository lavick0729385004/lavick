<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Services\Audit\AuditLogService;

class AuditActivity
{
    private AuditLogService $auditService;

    public function __construct(AuditLogService $auditService)
    {
        $this->auditService = $auditService;
    }

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Log non-GET requests
        if (!in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'])) {
            $this->auditService->log(
                'Request',
                0,
                $request->method(),
                null,
                [
                    'path' => $request->path(),
                    'method' => $request->method(),
                    'status_code' => $response->getStatusCode(),
                ],
                ['request']
            );
        }

        return $response;
    }
}
