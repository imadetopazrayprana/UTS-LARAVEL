<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Barang; // Pastikan Model Barang Anda namanya 'Barang' (Singular)
use App\Http\Resources\BarangResource;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    // PUBLIC: Semua user (login/tidak) bisa lihat barang? 
    // Jika harus login, middleware diatur di route.
    public function index()
    {
        $barangs = Barang::all();
        return BarangResource::collection($barangs);
    }
public function store(Request $request)
    {
        // 1. Cek apakah user adalah Admin
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak. Bukan Admin.'], 403);
        }

        // 2. Validasi Input
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'stok'        => 'required|integer',
            'harga'       => 'required|numeric',
            'kategori_id' => 'required|integer', // Pastikan Anda punya tabel kategori
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'deskripsi'   => 'nullable|string',
        ]);

        // 3. Proses Upload Gambar (Jika ada)
        $path = null;
        if ($request->hasFile('gambar')) {
            // Simpan ke folder 'public/barangs'
            $path = $request->file('gambar')->store('barangs', 'public');
        }

        // 4. Simpan ke Database
        $barang = Barang::create([
            'nama_barang' => $request->nama_barang,
            'stok'        => $request->stok,
            'harga'       => $request->harga,
            'kategori_id' => $request->kategori_id,
            'gambar'      => $path, // Simpan path-nya saja (misal: barangs/foto.jpg)
            'deskripsi'   => $request->deskripsi,
        ]);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan',
            'data'    => new BarangResource($barang)
        ], 201);
    }
    // ADMIN ONLY: Update Stok/Harga
    public function update(Request $request, $id)
    {
        // Cek Role Admin
        if ($request->user()->role !== 'admin') {
            return response()->json(['message' => 'Akses ditolak. Bukan Admin.'], 403);
        }

        $barang = Barang::findOrFail($id);

        $request->validate([
            'stok' => 'sometimes|integer',
            'harga' => 'sometimes|numeric',
            // Tambahkan validasi lain jika perlu
        ]);

        $barang->update($request->all());

        return response()->json([
            'message' => 'Barang berhasil diupdate',
            'data' => new BarangResource($barang)
        ]);
    }
}