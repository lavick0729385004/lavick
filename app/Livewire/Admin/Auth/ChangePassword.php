<?php

namespace App\Livewire\Admin\Auth;

use Illuminate\Support\Facades\Auth;
use App\Services\Auth\PasswordPolicyService;
use Livewire\Component;

class ChangePassword extends Component
{
    public string $currentPassword = '';
    public string $newPassword = '';
    public string $passwordConfirmation = '';
    
    private PasswordPolicyService $passwordPolicy;

    protected $rules = [
        'currentPassword' => 'required|current_password',
        'newPassword' => 'required|string|min:12',
        'passwordConfirmation' => 'required|same:newPassword',
    ];

    public function mount()
    {
        $this->passwordPolicy = app(PasswordPolicyService::class);
    }

    public function changePassword()
    {
        $this->validate();

        $user = Auth::user();

        // Check password policy
        $errors = $this->passwordPolicy->validate($this->newPassword, $user);
        if (!empty($errors)) {
            foreach ($errors as $error) {
                $this->addError('newPassword', $error);
            }
            return;
        }

        // Store old password in history
        $this->passwordPolicy->addToHistory($user, $user->password);

        // Update password
        $user->update([
            'password' => bcrypt($this->newPassword),
            'force_password_change' => false,
        ]);

        // Clear all other sessions for security
        // This requires middleware/service setup

        session()->flash('message', 'Password changed successfully');
        $this->reset();
    }

    public function render()
    {
        return view('livewire.admin.auth.change-password');
    }
}
