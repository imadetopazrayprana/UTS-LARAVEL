<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BarangResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
public function toArray($request)
{
    return [
        'id' => $this->id,
        'nama_barang' => $this->nama_barang,
        'stok' => $this->stok,
        'harga' => $this->harga,
        // Asumsi relasi kategori sudah dibuat di model. Jika belum, tampilkan ID saja dulu
        'kategori_id' => $this->kategori_id, 
        'gambar_url' => $this->gambar ? asset('storage/' . $this->gambar) : null,
        'created_at' => $this->created_at,
    ];
}
}
