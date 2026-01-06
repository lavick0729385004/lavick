<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class TwoFactorVerified
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->two_factor_enabled && !Session::get('two_factor_verified')) {
                // Allow access to 2FA verification routes
                if (!in_array($request->route()->getName(), ['two-factor.verify', 'two-factor.check'])) {
                    return redirect()->route('two-factor.verify')
                        ->with('info', 'Please verify with your authenticator.');
                }
            }
        }

        return $next($request);
    }
}
