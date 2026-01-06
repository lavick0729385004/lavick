<div class="max-w-2xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Two-Factor Authentication Setup</h2>

    @if(session('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
            {{ session('message') }}
        </div>
    @endif

    @error('verificationCode')
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ $message }}
        </div>
    @enderror

    <div class="bg-white rounded-lg shadow p-6">
        @if(!$twoFactorEnabled)
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-3">Enable Two-Factor Authentication</h3>
                <p class="text-gray-600 mb-4">Add an extra layer of security to your account by enabling two-factor authentication (2FA) using an authenticator app.</p>
                
                <button wire:click="enableTwoFactor" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Enable 2FA
                </button>
            </div>
        @else
            <div class="mb-6 p-4 bg-green-50 rounded-lg">
                <p class="text-green-800 font-semibold mb-2">✓ Two-Factor Authentication is Active</p>
                <p class="text-sm text-green-700">Your account is protected with two-factor authentication.</p>
            </div>

            @if($showBackupCodes && !empty($backupCodes))
                <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <h4 class="font-semibold text-yellow-900 mb-2">Backup Codes</h4>
                    <p class="text-sm text-yellow-800 mb-3">Save these codes in a safe place. You can use them if you lose access to your authenticator app.</p>
                    <div class="bg-white p-3 rounded font-mono text-sm space-y-1">
                        @foreach($backupCodes as $code)
                            <div>{{ $code }}</div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($qrCode && !$twoFactorEnabled)
                <div class="mb-6">
                    <h4 class="font-semibold mb-3">Scan QR Code</h4>
                    <div class="flex justify-center mb-4">
                        {!! $qrCode !!}
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Enter verification code from your app:</label>
                        <input type="text" wire:model="verificationCode" placeholder="000000" maxlength="6" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 text-center tracking-widest">
                    </div>
                    <button wire:click="verifyAndEnable" class="mt-4 w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        Verify and Enable
                    </button>
                </div>
            @endif

            <button wire:click="disableTwoFactor" onclick="confirm('Are you sure you want to disable 2FA?') || event.stopImmediatePropagation()" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                Disable 2FA
            </button>
        @endif
    </div>
</div>
