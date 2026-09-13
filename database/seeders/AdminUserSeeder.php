<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@itpgrup.ro'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('parola-admin-123'), // schimbă imediat după primul login
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}
