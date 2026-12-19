<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class SetAdminPassword extends Command
{
    protected $signature = 'captain:admin-password {password : The new password for the teacher account}';

    protected $description = 'Set the password of the platform owner (admin) account.';

    public function handle(): int
    {
        $user = User::where('role', 'admin')->orderBy('id')->first();

        if (! $user) {
            $this->error('No admin account found. Run the seeder first.');

            return self::FAILURE;
        }

        $user->update(['password' => $this->argument('password')]);

        $this->info("Password updated for {$user->name} ({$user->phone}).");

        return self::SUCCESS;
    }
}
