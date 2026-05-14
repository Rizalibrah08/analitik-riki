<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'tanggal', 'produk', 'kategori', 'jumlah', 'harga', 'total', 'is_cleaned',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'is_cleaned' => 'boolean',
    ];
}
