<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPermission
{
    public function handle(Request $request, Closure $next, $permission = null, $resource = null)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Check if user has the permission
        if ($permission && !$user->hasPermissionTo($permission)) {
            abort(403, 'Unauthorized action.');
        }

        // Additional resource-level authorization
        if ($resource && $request->route($resource)) {
            // This would be handled by policies, but can add extra checks here
        }

        return $next($request);
    }
}
