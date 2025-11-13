@extends('layouts.app')
@section('title', 'Edit Barang')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm" style="background-color: var(--gray); border: none;">
                <div class="card-body text-light">
                    <h3 class="text-light mb-4">Edit Barang</h3>
                    
                    <form method="POST" action="{{ route('barang.update', $barang->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" name="nama_barang" id="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select name="kategori_id" id="kategori_id" class="form-control" required>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $barang->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" name="stok" id="stok" value="{{ old('stok', $barang->stok) }}" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" name="harga" id="harga" value="{{ old('harga', $barang->harga) }}" class="form-control" required>
                            </div>
                        </div>

                        {{-- PERUBAHAN MULAI DARI SINI --}}
                        <div class="mb-3">
                            <label for="gambarInput" class="form-label">Gambar</label>
                            
                            {{-- 1. Area untuk preview gambar --}}
                            <img id="imagePreview" 
                                 src="{{ $barang->gambar ? asset('storage/' . $barang->gambar) : 'https://via.placeholder.com/150' }}" 
                                 alt="Preview Gambar" 
                                 class="img-fluid rounded mb-2 d-block" 
                                 style="width: 150px; height: 150px; object-fit: cover; border: 1px solid #555;">
                            
                            {{-- 2. Input file diberi ID --}}
                            <input type="file" 
                                   name="gambar" 
                                   id="gambarInput" 
                                   class="form-control">
                        </div>
                        {{-- PERUBAHAN SELESAI --}}

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary fw-bold">Perbarui Barang</button>
                            <a href="{{ route('barang.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

{{-- TAMBAHAN SCRIPT JAVASCRIPT DI BAWAH INI --}}
{{-- 
  Jika layout 'layouts.app' Anda memiliki @stack('scripts'), gunakan @push('scripts')
  Jika tidak, letakkan ini di @section('scripts') (jika layout punya @yield('scripts'))
  Atau, letakkan saja di bawah @endsection seperti ini (tapi @push lebih rapi).
--}}
@push('scripts')
<script>
    // 1. Ambil elemen input file dan elemen preview gambar
    const gambarInput = document.getElementById('gambarInput');
    const imagePreview = document.getElementById('imagePreview');

    // 2. Tambahkan event listener 'change' pada input file
    gambarInput.addEventListener('change', function() {
        // 3. Ambil file yang dipilih (kita ambil file pertama)
        const file = this.files[0];

        // 4. Pastikan ada file yang dipilih
        if (file) {
            // 5. Buat objek FileReader
            const reader = new FileReader();

            // 6. Tentukan apa yang terjadi saat file selesai dibaca
            reader.onload = function(e) {
                // 7. Set 'src' dari <img> preview dengan hasil data URL gambar
                imagePreview.setAttribute('src', e.target.result);
            }

            // 8. Baca file sebagai Data URL (string base64)
            reader.readAsDataURL(file);
        }
    });
</script>
@endpush