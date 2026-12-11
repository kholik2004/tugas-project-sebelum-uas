<?php

namespace Database\Seeders;

use App\Models\Gallery;
use App\Models\Mobil;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        Mobil::query()->whereNotNull('gambar')->get()->each(function (Mobil $mobil): void {
            Gallery::updateOrCreate(
                ['judul' => $mobil->nama_mobil],
                ['gambar' => $mobil->gambar, 'keterangan' => $mobil->merk.' '.$mobil->tahun.' · '.$mobil->transmisi],
            );
        });
    }
}
