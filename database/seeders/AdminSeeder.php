<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

// Login for local testing only
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            return;
        }

        $user = User::firstOrNew(['email' => 'admin@crystal.test']);
        $user->name = 'Admin';
        $user->password = 'crystal12345'; // hashed automatically
        $user->role = 'admin';
        $user->save();

        $this->command->info('Admin ready: admin@crystal.test');
    }
}