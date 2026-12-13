<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin. 'role' tidak ada di $fillable, jadi pakai unguarded().
        User::unguarded(function () {
            User::updateOrCreate(
                ['email' => 'admin@galeri.test'],
                [
                    'name' => 'Admin Galeri',
                    'npm' => '10000001',
                    'telepon' => '0812-0000-0000-0001',
                    'password' => 'password123',
                    'role' => 'admin',
                ]
            );
        });

        // Satu akun user biasa untuk uji coba login.
        User::updateOrCreate(
            ['email' => 'user@galeri.test'],
            [
                'name' => 'User Contoh',
                'npm' => '10000002',
                'telepon' => '0812-0000-0000-0002',
                'password' => 'password123',
            ]
        );

        foreach (['Wisata Alam', 'Wisata Budaya', 'Kuliner', 'Kafe'] as $nama) {
            Category::firstOrCreate(['nama' => $nama]);
        }
    }
}