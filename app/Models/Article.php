<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = ['judul', 'slug', 'ringkasan', 'konten', 'gambar', 'status'];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }
}
