<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@clinic.com'],
            [
                'name'     => 'Admin Klinik',
                'password' => Hash::make('password123'),
                'role'     => 'admin',
            ]
        );

        // Pasien
        User::firstOrCreate(
            ['email' => 'pasien@clinic.com'],
            [
                'name'     => 'Pasien Test',
                'password' => Hash::make('password123'),
                'role'     => 'patient',
            ]
        );
    }
}
