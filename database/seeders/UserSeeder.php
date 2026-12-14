<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Siswa',
                'email' => 'siswa@perpus.com',
                'password' => 'siswa123',
                'role' => 'siswa',
            ],
            [
                'name' => 'Petugas',
                'email' => 'petugas@perpus.com',
                'password' => 'petugas123',
                'role' => 'petugas',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@perpus.com',
                'password' => 'admin123',
                'role' => 'admin',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'role' => $data['role'],
                ]
            );
        }
    }
}