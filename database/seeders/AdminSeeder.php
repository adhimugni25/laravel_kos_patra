<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@kosanpatra.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'auth_provider' => 'local',
                'nama_lengkap' => 'Administrator Kosan',
                'profil_lengkap' => 1,
            ]
        );
    }
}
