<?php

namespace App\Services\Auth;

use PragmaRX\Google2FA\Google2FA;
use App\Models\User;

class TwoFactorAuthService
{
    private Google2FA $google2fa;

    public function __construct()
    {
        $this->google2fa = new Google2FA();
    }

    public function enable(User $user): array
    {
        $secret = $this->google2fa->generateSecretKey();
        $qrCode = $this->google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        return [
            'secret' => $secret,
            'qr_code' => $qrCode,
        ];
    }

    public function confirm(User $user, string $secret, string $code): bool
    {
        if (!$this->google2fa->verifyKey($secret, $code)) {
            return false;
        }

        $user->update([
            'two_factor_secret' => encrypt($secret),
            'two_factor_enabled' => true,
        ]);

        return true;
    }

    public function disable(User $user): bool
    {
        return $user->update([
            'two_factor_secret' => null,
            'two_factor_enabled' => false,
        ]);
    }

    public function verify(User $user, string $code): bool
    {
        if (!$user->two_factor_enabled || !$user->two_factor_secret) {
            return false;
        }

        return $this->google2fa->verifyKey(
            decrypt($user->two_factor_secret),
            $code
        );
    }

    public function generateBackupCodes(User $user, int $count = 10): array
    {
        $codes = [];
        for ($i = 0; $i < $count; $i++) {
            $codes[] = bin2hex(random_bytes(4));
        }

        $user->update([
            'backup_codes' => json_encode($codes),
        ]);

        return $codes;
    }
}
