<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name'     => 'Admin',
                'password' => bcrypt('password'),
                'role'     => 'Admin',
            ]
        );

        // Pasien (untuk login di Flutter)
        \App\Models\User::updateOrCreate(
            ['email' => 'pasien1@klinik.com'],
            [
                'name'     => 'Pasien 1',
                'password' => bcrypt('pasien1'),
                'role'     => 'Pasien',
            ]
        );

        \App\Models\User::updateOrCreate(
            ['email' => 'pasien2@klinik.com'],
            [
                'name'     => 'Pasien 2',
                'password' => bcrypt('pasien2'),
                'role'     => 'Pasien',
            ]
        );
    }
}
