<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data Admin
        User::create([
            'username' => 'Administrator',
            'email' => 'admin@gmail.com',
            'namalengkap' => 'Super Administrator',
            'alamat' => 'Jl. Admin No. 1',
            'password' => Hash::make('admin123'),
            'jenis' => 'admin',
        ]);

        // Data Petugas
        User::create([
            'username' => 'Petugas',
            'email' => 'petugas@gmail.com',
            'namalengkap' => 'Petugas Perpustakaan',
            'alamat' => 'Jl. Petugas No. 1',
            'password' => Hash::make('password'),
            'jenis' => 'petugas',
        ]);

        // Data Peminjam / User
        User::create([
            'username' => 'Peminjam',
            'email' => 'peminjam@gmail.com',
            'namalengkap' => 'User Peminjam',
            'alamat' => 'Jl. Peminjam No. 1',
            'password' => Hash::make('password'),
            'jenis' => 'peminjam',
        ]);
    }
}