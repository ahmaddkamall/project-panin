<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    // Pastikan nama tabelnya 'produks' (default Laravel)
    protected $table = 'produks'; 
    
    // Kolom yang boleh diisi secara massal
    protected $fillable = [
        'nama_produk',
        'stok',
        'harga',
    ];
}