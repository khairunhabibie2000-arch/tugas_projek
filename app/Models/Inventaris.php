<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    protected $table = 'inventaris';

    protected $fillable = [
        'nama_produk',
        'sku',
        'kategori',
        'jumlah',
        'stok_min',
        'harga',
        'supplier',
        'status',
        'terakhir_diperbarui',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'terakhir_diperbarui' => 'datetime',
    ];
}
