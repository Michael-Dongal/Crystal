<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// The login comes from .env, so no password is ever committed to GitHub
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command->warn('Admin not created: set ADMIN_EMAIL and ADMIN_PASSWORD in .env');

            return;
        }

        $user = User::firstOrNew(['email' => $email]);
        $user->name = 'Admin';
        $user->password = $password; // hashed automatically
        $user->role = 'admin';
        $user->save();
    }
}
