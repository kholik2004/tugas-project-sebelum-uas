<?php

namespace Database\Seeders;

use App\Models\Mobil;
use Illuminate\Database\Seeder;

class MobilSeeder extends Seeder
{
    public function run(): void
    {
        // Ganti tiga data placeholder yang tidak memiliki foto dengan unit pada foto pengguna.
        Mobil::whereIn('nama_mobil', ['Terios R', 'HiAce Commuter', 'HR-V SE'])->delete();

        $mobils = [
            ['nama_mobil' => 'Avanza Veloz', 'merk' => 'Toyota', 'tahun' => 2023, 'transmisi' => 'Automatic', 'harga_per_hari' => 450000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/avanza.jpeg', 'deskripsi' => 'MPV nyaman untuk perjalanan keluarga dan dalam kota.'],
            ['nama_mobil' => 'Brio RS', 'merk' => 'Honda', 'tahun' => 2022, 'transmisi' => 'Automatic', 'harga_per_hari' => 350000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/brio.jpeg', 'deskripsi' => 'City car praktis dan irit untuk aktivitas harian.'],
            ['nama_mobil' => 'Ertiga GX', 'merk' => 'Suzuki', 'tahun' => 2023, 'transmisi' => 'Manual', 'harga_per_hari' => 400000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/suzuki-ertiga.png', 'deskripsi' => 'Suzuki Ertiga adalah MPV keluarga dengan kabin lega dan nyaman untuk perjalanan bersama.'],
            ['nama_mobil' => 'Innova Zenix', 'merk' => 'Toyota', 'tahun' => 2024, 'transmisi' => 'Automatic', 'harga_per_hari' => 850000, 'status' => 'Tersedia', 'gambar' => 'images/zenix.png', 'deskripsi' => 'MPV premium untuk perjalanan bisnis maupun keluarga.'],
            ['nama_mobil' => 'Xpander Ultimate', 'merk' => 'Mitsubishi', 'tahun' => 2023, 'transmisi' => 'Automatic', 'harga_per_hari' => 600000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/xpander.jpeg', 'deskripsi' => 'MPV modern dengan ruang kabin luas dan nyaman.'],
            ['nama_mobil' => 'Honda BR-V N7X', 'merk' => 'Honda', 'tahun' => 2024, 'transmisi' => 'Automatic', 'harga_per_hari' => 500000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/honda-brv-n7x.png', 'deskripsi' => 'SUV keluarga Honda dengan kabin lega dan nyaman untuk perjalanan dalam maupun luar kota.'],
            ['nama_mobil' => 'Hyundai Stargazer', 'merk' => 'Hyundai', 'tahun' => 2023, 'transmisi' => 'Automatic', 'harga_per_hari' => 550000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/hyundai-stargazer.png', 'deskripsi' => 'MPV keluarga dengan kabin luas, nyaman, dan cocok untuk perjalanan bersama.'],
            ['nama_mobil' => 'Fortuner VRZ', 'merk' => 'Toyota', 'tahun' => 2023, 'transmisi' => 'Automatic', 'harga_per_hari' => 1500000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/fortuner.jpeg', 'deskripsi' => 'SUV premium dengan kabin luas dan performa tangguh.'],
            ['nama_mobil' => 'Toyota Camry', 'merk' => 'Toyota', 'tahun' => 2023, 'transmisi' => 'Automatic', 'harga_per_hari' => 1200000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/toyota-camry.png', 'deskripsi' => 'Sedan premium Toyota dengan kabin nyaman untuk perjalanan bisnis dan acara khusus.'],
            ['nama_mobil' => 'Honda Mobilio E', 'merk' => 'Honda', 'tahun' => 2021, 'transmisi' => 'Manual', 'harga_per_hari' => 375000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/honda-mobilio.png', 'deskripsi' => 'Honda Mobilio E merupakan MPV praktis dengan ruang kabin lapang untuk keluarga dan perjalanan harian.'],
            ['nama_mobil' => 'Toyota Alphard', 'merk' => 'Toyota', 'tahun' => 2024, 'transmisi' => 'Automatic', 'harga_per_hari' => 2500000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/toyota-alphard.png', 'deskripsi' => 'Toyota Alphard adalah MPV mewah dengan kabin luas dan nyaman untuk perjalanan keluarga, bisnis, maupun acara khusus.'],
            ['nama_mobil' => 'Toyota Innova Reborn', 'merk' => 'Toyota', 'tahun' => 2020, 'transmisi' => 'Automatic', 'harga_per_hari' => 650000, 'status' => 'Tersedia', 'gambar' => 'images/mobil/toyota-innova-reborn.png', 'deskripsi' => 'Toyota Innova Reborn menawarkan kabin lega dan kenyamanan untuk perjalanan keluarga maupun luar kota.'],
        ];

        foreach ($mobils as $mobil) {
            Mobil::updateOrCreate(['nama_mobil' => $mobil['nama_mobil']], $mobil);
        }
    }
}