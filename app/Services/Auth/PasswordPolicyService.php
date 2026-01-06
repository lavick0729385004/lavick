<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PasswordPolicyService
{
    const MIN_LENGTH = 12;
    const MAX_DAYS = 90;

    public function validate(string $password, User $user = null): array
    {
        $errors = [];

        // Minimum length
        if (strlen($password) < self::MIN_LENGTH) {
            $errors[] = "Password must be at least " . self::MIN_LENGTH . " characters long";
        }

        // Uppercase
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = "Password must contain at least one uppercase letter";
        }

        // Lowercase
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = "Password must contain at least one lowercase letter";
        }

        // Numbers
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = "Password must contain at least one number";
        }

        // Special characters
        if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};:\'",.<>?\/\\|`~]/', $password)) {
            $errors[] = "Password must contain at least one special character";
        }

        // Check against history
        if ($user) {
            if ($this->isInPasswordHistory($user, $password)) {
                $errors[] = "Password has been used recently. Choose a different one.";
            }
        }

        return $errors;
    }

    public function isValid(string $password, User $user = null): bool
    {
        return empty($this->validate($password, $user));
    }

    public function isExpired(User $user): bool
    {
        $lastPasswordChange = $user->password_changed_at ?? $user->created_at;
        return $lastPasswordChange->addDays(self::MAX_DAYS)->isPast();
    }

    private function isInPasswordHistory(User $user, string $password): bool
    {
        $history = json_decode($user->password_history ?? '[]', true);
        foreach ($history as $oldHash) {
            if (Hash::check($password, $oldHash)) {
                return true;
            }
        }
        return false;
    }

    public function addToHistory(User $user, string $oldPassword): void
    {
        $history = json_decode($user->password_history ?? '[]', true);
        array_unshift($history, $oldPassword);
        
        // Keep only last 5 passwords
        $history = array_slice($history, 0, 5);
        
        $user->update([
            'password_history' => json_encode($history),
            'password_changed_at' => now(),
        ]);
    }
}
