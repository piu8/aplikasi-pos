<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// app/Models/Barang.php
class Barang extends Model
{
    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'tanggal_expired',
        'stock',
        'harga_beli',
        'harga_jual',
    ];
}
