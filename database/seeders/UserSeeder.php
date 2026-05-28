<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat akun admin/test secara spesifik
        User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'), // Password di-hash dengan aman
        ]);

            User::create([
            'name' => 'Admin',
            'email' => 'rehanalfareza0@gmail.com',
            'password' => Hash::make('admin123'), // Password di-hash dengan aman
            'role' => 'admin',
        ]);

            User::create([
            'name' => 'User',
            'email' => 'rehanalfareza17@gmail.com',
            'password' => Hash::make('user123'), // Password di-hash dengan aman
            'role' => 'produksi'
        ]);

        // Opsional: Jika ingin membuat 10 user acak tambahan menggunakan factory bawaan Laravel
        //User::factory(10)->create();
    }
}