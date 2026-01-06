<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForcePasswordChange
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->force_password_change) {
            // Allow access to password change routes
            if (!in_array($request->route()->getName(), ['password.change', 'password.update'])) {
                return redirect()->route('password.change')
                    ->with('warning', 'You must change your password to continue.');
            }
        }

        return $next($request);
    }
}
