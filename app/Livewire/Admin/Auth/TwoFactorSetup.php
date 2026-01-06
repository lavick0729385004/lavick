<?php

namespace App\Livewire\Admin\Auth;

use App\Services\Auth\TwoFactorAuthService;
use Livewire\Component;

class TwoFactorSetup extends Component
{
    public bool $twoFactorEnabled = false;
    public ?string $qrCode = null;
    public array $backupCodes = [];
    public string $verificationCode = '';
    public bool $showBackupCodes = false;

    private TwoFactorAuthService $twoFactorService;

    public function mount()
    {
        $this->twoFactorService = app(TwoFactorAuthService::class);
        $user = auth()->user();
        $this->twoFactorEnabled = $user->two_factor_enabled ?? false;
    }

    public function enableTwoFactor()
    {
        $user = auth()->user();
        
        $result = $this->twoFactorService->enable($user);
        
        $this->qrCode = $result['qr_code'];
        $this->showBackupCodes = true;
        $this->backupCodes = $result['backup_codes'] ?? [];

        session()->flash('message', 'Two-factor authentication setup initiated');
    }

    public function verifyAndEnable()
    {
        $user = auth()->user();
        
        if (!$this->twoFactorService->verify($user, $this->verificationCode)) {
            $this->addError('verificationCode', 'Invalid verification code');
            return;
        }

        $user->update(['two_factor_enabled' => true]);
        $this->twoFactorEnabled = true;
        $this->showBackupCodes = true;

        session()->flash('message', 'Two-factor authentication enabled successfully');
    }

    public function disableTwoFactor()
    {
        $user = auth()->user();
        $this->twoFactorService->disable($user);
        
        $user->update(['two_factor_enabled' => false]);
        $this->twoFactorEnabled = false;
        $this->qrCode = null;
        $this->backupCodes = [];

        session()->flash('message', 'Two-factor authentication disabled');
    }

    public function render()
    {
        return view('livewire.admin.auth.two-factor-setup');
    }
}
