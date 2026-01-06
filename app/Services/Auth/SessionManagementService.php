<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class SessionManagementService
{
    public function getActiveSessions(User $user)
    {
        return DB::table('sessions')
            ->where('user_id', $user->id)
            ->get();
    }

    public function getSessionCount(User $user): int
    {
        return DB::table('sessions')
            ->where('user_id', $user->id)
            ->count();
    }

    public function forceLogoutOtherSessions(User $user, string $currentSessionId = null): int
    {
        $query = DB::table('sessions')->where('user_id', $user->id);
        
        if ($currentSessionId) {
            $query->where('id', '!=', $currentSessionId);
        }

        return $query->delete();
    }

    public function forceLogoutAllSessions(User $user): int
    {
        return DB::table('sessions')
            ->where('user_id', $user->id)
            ->delete();
    }

    public function revokeSession(string $sessionId): bool
    {
        return DB::table('sessions')
            ->where('id', $sessionId)
            ->delete() > 0;
    }

    public function getSessionDetails(string $sessionId)
    {
        return DB::table('sessions')
            ->where('id', $sessionId)
            ->first();
    }

    public function isSessionValid(string $sessionId): bool
    {
        $session = DB::table('sessions')
            ->where('id', $sessionId)
            ->first();

        if (!$session) {
            return false;
        }

        return $session->last_activity + (config('session.lifetime') * 60) > time();
    }
}
