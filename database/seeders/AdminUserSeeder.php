<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = 'admin@nasdigital.uk';
        $password = 'nasdigital2026';

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Nasir Uddin',
                'email' => $email,
                'password' => Hash::make($password),
                'is_admin' => true,
            ]
        );

        $this->command?->info("Admin credentials -> {$email} / {$password}");
    }
}