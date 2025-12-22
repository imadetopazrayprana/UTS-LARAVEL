<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_barang',
        'stok',
        'harga',
        'kategori_id',
        'gambar',     // Jangan lupa ini
        // 'deskripsi',  // Dan ini
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
