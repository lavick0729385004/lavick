<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\SystemNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;

class PasswordExpiryCheckCommand extends Command
{
    protected $signature = 'lavick:password-expiry-check';
    protected $description = 'Notify users of expiring passwords';

    public function handle(): int
    {
        $this->info('Checking for password expiry...');

        $maxAgeDays = config('lavick.password_policy.max_age_days', 90);
        $warningDays = intval($maxAgeDays * 0.75); // Warn at 75% of max age

        $cutoffDate = Carbon::now()->subDays($warningDays);

        $users = User::where('updated_at', '<', $cutoffDate)
            ->where('employment_status', 'active')
            ->get();

        $notified = 0;

        foreach ($users as $user) {
            // Create notification
            SystemNotification::create([
                'user_id' => $user->id,
                'title' => 'Password Expiry Warning',
                'message' => 'Your password will expire in ' . ($maxAgeDays - $warningDays) . ' days. Please change it now.',
                'type' => 'warning',
                'action_url' => route('profile.change-password'),
            ]);

            $notified++;
        }

        $this->info("Notified {$notified} users about password expiry");

        return 0;
    }
}
