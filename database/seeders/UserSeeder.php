<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Akun demo untuk pengujian lokal.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Klinik',
                'email' => 'admin@klinik.test',
            ],
            [
                'name' => 'Petugas Pendaftaran',
                'email' => 'petugas@klinik.test',
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => Hash::make('password123'),
                ]
            );
        }
    }
}