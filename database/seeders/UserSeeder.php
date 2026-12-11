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
                'name' => 'Admin Sarpras',
                'email' => 'admin@laporkampus.test',
                'identity_number' => 'ADM-001',
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ],
            [
                'name' => 'Andi Petugas Teknis',
                'email' => 'petugas@laporkampus.test',
                'identity_number' => 'PTG-001',
                'role' => User::ROLE_PETUGAS,
                'is_active' => true,
            ],
            [
                'name' => 'Milani Nuril Sandi',
                'email' => 'milani@laporkampus.test',
                'identity_number' => '231011400889',
                'role' => User::ROLE_PELAPOR,
                'is_active' => true,
            ],
            [
                'name' => 'Rizky Pratama',
                'email' => 'mahasiswa@laporkampus.test',
                'identity_number' => '231011400901',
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
