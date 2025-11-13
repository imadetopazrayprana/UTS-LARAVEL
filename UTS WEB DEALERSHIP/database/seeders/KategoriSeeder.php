<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Sport', 'deskripsi' => 'Motor sport dengan performa tinggi'],
            ['nama_kategori' => 'Tourer', 'deskripsi' => 'Motor touring untuk perjalanan jauh'],
            ['nama_kategori' => 'Trail', 'deskripsi' => 'Motor untuk medan offroad dan petualangan'],
        ];

        foreach ($kategori as $item) {
            Kategori::create($item);
        }
    }
}
