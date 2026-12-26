<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin Kampus pertama
        User::create([
            'email' => 'admin@luminar.ac.id',
            'password' => Hash::make('123456'), // Password default
            'role' => 'Admin Kampus',
            'is_default_password' => true, // Memaksa satpam lapis 2 bekerja
        ]);
    }
}