<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin JobFinder',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Akun Pelamar
        User::create([
            'name' => 'Pelamar JobFinder',
            'email' => 'pelamar@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pelamar',
        ]);
    }
}
