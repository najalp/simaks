<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Membuat akun Super Admin (Menggunakan Kolom 'role' sederhana)
        $superAdmin = User::firstOrCreate(
            [
                'email' => 'admin@sport.com'
            ],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'), // Password: 'password'
                'email_verified_at' => now(),
                'role' => 'admin', // <-- SETEL KOLOM ROLE UNTUK OTORISASI
            ]
        );

        // 2. Membuat Test User bawaan
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'user', // Set sebagai user biasa
            ]
        );

        // 3. Membuat user factory lainnya (opsional)
        // User::factory(10)->create(); 
        
        $this->command->info('Akun Super Admin berhasil disiapkan.');
    }
}