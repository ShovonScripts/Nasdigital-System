<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $random = \Illuminate\Support\Str::random(16);

        User::updateOrCreate(
            ['email' => 'admin@nasdigital.uk'],
            [
                'name' => 'Nasir Uddin',
                'email' => 'admin@nasdigital.uk',
                'password' => \Illuminate\Support\Facades\Hash::make($random),
                'is_admin' => true,
            ]
        );

        $this->command?->info('Admin credentials -> admin@nasdigital.uk / ' . $random);
    }
}