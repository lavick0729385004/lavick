<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminCommand extends Command
{
    protected $signature = 'lavick:create-admin';
    protected $description = 'Create a super admin user interactively';

    public function handle(): int
    {
        $this->info('Creating Super Admin User');
        $this->info('=======================');
        $this->newLine();

        $name = $this->ask('Full Name');
        $email = $this->ask('Email Address');
        $phone = $this->ask('Phone Number');
        $password = $this->secret('Password (min 12 chars, uppercase, lowercase, number, special char)');
        $passwordConfirm = $this->secret('Confirm Password');

        if ($password !== $passwordConfirm) {
            $this->error('Passwords do not match.');
            return 1;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('User with this email already exists.');
            return 1;
        }

        try {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'password' => Hash::make($password),
                'designation' => 'System Administrator',
                'employment_status' => 'active',
            ]);

            $user->assignRole('Super Admin');

            $this->info('Super Admin user created successfully!');
            $this->info("Email: {$email}");
            $this->info("Employee ID: {$user->employee_id}");

            return 0;
        } catch (\Exception $e) {
            $this->error('Error creating user: ' . $e->getMessage());
            return 1;
        }
    }
}
