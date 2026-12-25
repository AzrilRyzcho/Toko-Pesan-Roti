<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $isLocal = app()->environment('local', 'testing');
        $adminPassword = config('app.admin_password') ?: ($isLocal ? 'password' : null);

        if (!$adminPassword) {
            throw new \RuntimeException('Isi ADMIN_PASSWORD di .env sebelum menjalankan seeder di server online.');
        }

        // firstOrCreate: seeding ulang tidak boleh mengembalikan password yang sudah diganti
        User::firstOrCreate(
            ['email' => 'admin@tokopesanroti.com'],
            [
                'name' => 'Administrator Roti',
                'password' => Hash::make($adminPassword),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Jl. Bakery Indah No. 1, Jakarta',
            ]
        );

        // Akun contoh dengan password yang diketahui umum, jangan sampai ada di server online
        if ($isLocal) {
            User::firstOrCreate(
                ['email' => 'customer@tokopesanroti.com'],
                [
                    'name' => 'Budi Santoso',
                    'password' => Hash::make('password'),
                    'role' => 'customer',
                    'phone' => '087766554433',
                    'address' => 'Jl. Kenari No. 12, Bandung',
                ]
            );
        }
    }
}
