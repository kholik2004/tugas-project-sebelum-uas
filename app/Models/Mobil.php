<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobils';

    protected $fillable = [
        'nama_mobil', 'merk', 'tahun', 'transmisi',
        'harga_per_hari', 'status', 'gambar', 'deskripsi',
    ];

    protected function casts(): array
    {
        return [
            'tahun' => 'integer',
            'harga_per_hari' => 'decimal:2',
        ];
    }
}