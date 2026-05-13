<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat satu akun admin default
        User::create([
            'name' => 'Admin Dinkes',
            'email' => 'admin@dinkes.com',
            'password' => Hash::make('password123'), // Ini adalah passwordnya
        ]);
    }
}