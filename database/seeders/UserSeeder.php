<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed default users across all application roles.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            [
                'name' => 'Administrator LaporKampus',
                'email' => 'admin@laporkampus.ac.id',
                'identity_number' => '198801012015041001',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'petugas@laporkampus.ac.id',
                'identity_number' => '199205122019031002',
                'role' => User::ROLE_PETUGAS,
                'is_active' => true,
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'petugas2@laporkampus.ac.id',
                'identity_number' => '199408202020122003',
                'role' => User::ROLE_PETUGAS,
                'is_active' => true,
            ],
            [
                'name' => 'Milani Nuril Sandi',
                'email' => 'milani@laporkampus.ac.id',
                'identity_number' => '231011400889',
                'role' => User::ROLE_PELAPOR,
                'is_active' => true,
            ],
            [
                'name' => 'Ahmad Fauzan',
                'email' => 'pelapor@laporkampus.ac.id',
                'identity_number' => '231011400102',
                'role' => User::ROLE_PELAPOR,
                'is_active' => true,
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi@laporkampus.ac.id',
                'identity_number' => '231011400215',
                'role' => User::ROLE_PELAPOR,
                'is_active' => true,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                array_merge($userData, [
                    'password' => $password,
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}
