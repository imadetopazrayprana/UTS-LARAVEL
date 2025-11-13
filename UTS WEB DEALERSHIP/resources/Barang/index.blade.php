@extends('layouts.app')

@section('content')
<div class="container mt-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-light">🏍️ Koleksi Motor</h2>
    <a href="{{ route('barang.create') }}" class="btn btn-success px-4 py-2 fw-semibold shadow-sm">
      + Tambah Motor
    </a>
  </div>

  @if($barang->isEmpty())
    <div class="text-center py-5">
      <img src="{{ asset('images/empty.png') }}" alt="Kosong" width="200" class="mb-3 opacity-75">
      <h5 class="text-muted">Belum ada motor terdaftar.</h5>
    </div>
  @else
    <div class="row">
      @foreach($barang as $item)
        <div class="col-md-4 mb-4">
          <div class="card h-100 border-0 shadow-sm bg-dark text-light">
            {{-- Gambar motor --}}
            <img src="{{ asset('storage/'.$item->gambar) }}" 
                 class="card-img-top"
                 alt="{{ $item->nama_barang }}"
                 style="height: 220px; object-fit: cover;">

            {{-- Konten card --}}
            <div class="card-body">
              <h5 class="card-title fw-bold text-success">{{ $item->nama_barang }}</h5>
              <p class="text-secondary mb-1">{{ $item->kategori->nama_kategori }}</p>
              <p class="fw-semibold text-white mb-1">💰 Rp{{ number_format($item->harga, 0, ',', '.') }}</p>
              <p class="small">📦 Stok: <span class="text-success fw-semibold">{{ $item->stok }}</span></p>
            </div>

            {{-- Tombol aksi --}}
            <div class="card-footer bg-transparent border-top-0 pb-3">
              <a href="{{ route('barang.edit', $item->id) }}" class="btn btn-sm btn-outline-success me-2">Edit</a>
              <form action="{{ route('barang.destroy', $item->id) }}" method="POST" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Hapus</button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  @endif
</div>
@endsection
