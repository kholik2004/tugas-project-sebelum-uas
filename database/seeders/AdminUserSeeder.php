<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::firstOrCreate(['id' => 1], [
            'nama_perusahaan' => 'Kholik Rent Car',
            'tagline' => 'Self Driver & With Driver',
            'tentang' => 'Kholik Rent Car menyediakan layanan penyewaan mobil untuk kebutuhan keluarga, bisnis, wisata, dan acara khusus.',
            'alamat' => 'Indonesia',
            'telepon' => '0851-6134-2107',
        ]);

        User::updateOrCreate(
            ['email' => 'admin@kholikrentcar.local'],
            ['name' => 'Administrator', 'password' => Hash::make('KholikAdmin2026!')],
        );
    }
}
