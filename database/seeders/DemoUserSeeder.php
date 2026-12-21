<?php

namespace Database\Seeders;

use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kampus.ac.id'],
            [
                'name' => 'Admin Sarpras',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'mahasiswa@kampus.ac.id'],
            [
                'name' => 'Mahasiswa Uji',
                'password' => Hash::make('password123'),
                'role' => 'user',
            ]
        );

        foreach ([
            ['LCD Proyektor Epson', 'Alat', 'Baik', true],
            ['Kamera DSLR Canon', 'Alat', 'Baik', true],
            ['Ruang Rapat Lt. 2', 'Ruangan', 'Baik', true],
            ['Mic Wireless Set', 'Alat', 'Perlu Cek', false],
        ] as [$name, $category, $condition, $isAvailable]) {
            Item::firstOrCreate(
                ['name' => $name],
                [
                    'category' => $category,
                    'condition_status' => $condition,
                    'is_available' => $isAvailable,
                ]
            );
        }
    }
}
