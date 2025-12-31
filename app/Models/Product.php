<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'harga',
        'toko',
        'lokasi',
        'terjual',
        'rating',
        'ulasan',
        'kategori',
        'gambar',
        'link',       // ✅ tambahkan link
        'scraped_at',
    ];
}
