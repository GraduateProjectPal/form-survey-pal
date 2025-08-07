<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Divisi;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Buat Super Admin (tidak terikat divisi)
        User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@pal.com',
            'password' => Hash::make('password'),
            'role' => 'superadmin',
            'divisi_id' => null,
        ]);

        // 2. Buat beberapa contoh Divisi
        $divisiTI = Divisi::create(['nama_divisi' => 'Teknologi Informasi']);
        $divisiHR = Divisi::create(['nama_divisi' => 'Human Resources']);
        $divisiProduksi = Divisi::create(['nama_divisi' => 'Produksi']);

        // 3. Buat contoh Admin Divisi untuk Divisi TI
        User::create([
            'name' => 'Admin TI',
            'username' => 'adminti',
            'email' => 'adminti@pal.com',
            'password' => Hash::make('password'),
            'role' => 'admindivisi',
            'divisi_id' => $divisiTI->id,
        ]);

        // 4. Buat contoh User biasa untuk Divisi TI
        User::create([
            'name' => 'Budi Worker',
            'username' => 'budi_ti',
            'email' => 'budi@pal.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'divisi_id' => $divisiTI->id,
        ]);

        // 5. Buat contoh User biasa untuk Divisi HR
        User::create([
            'name' => 'Ani Staff',
            'username' => 'ani_hr',
            'email' => 'ani@pal.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'divisi_id' => $divisiHR->id,
        ]);
    }
}