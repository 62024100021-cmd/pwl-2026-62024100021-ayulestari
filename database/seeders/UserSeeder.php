<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun demo untuk pengujian lokal, satu untuk setiap role.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Klinik',
                'email' => 'admin@klinik.test',
                'role' => 'admin',
            ],
            [
                'name' => 'Petugas Pendaftaran',
                'email' => 'petugas@klinik.test',
                'role' => 'registration',
            ],
            [
                'name' => 'Dokter Demo',
                'email' => 'dokter@klinik.test',
                'role' => 'doctor',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password123'),
                    'role' => $user['role'],
                ]
            );
        }
    }
}