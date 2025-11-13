{{-- PERINTAH INI WAJIB ADA DI BARIS PERTAMA --}}
@extends('layouts.app')

{{-- 
  Ini adalah tempat konten Anda akan dimasukkan ke dalam layout 'app'.
--}}
@section('content')

    {{-- 1. HERO SECTION --}}
    {{-- Ganti 'hero-background.jpg' dengan nama file gambar hero Anda di public/images --}}
    <div class="hero-section rounded-4" style="background-image: url('{{ asset('images/hero-background.jpg') }}');">
        <div class="hero-overlay rounded-4"></div>
        <div class="container text-center hero-content">
            <h1 class="display-3 fw-bold text-light mb-3">TEMUKAN JALANMU</h1>
            <p class="lead text-light text-opacity-75 mb-4">
                Jelajahi koleksi terbaru motor sport, off-road, dan street dari Kawasaki.
            </p>
            <a href="{{ route('barang.index') }}" class="btn btn-success btn-lg fw-bold px-5 py-3">
                Lihat Semua Motor
            </a>
        </div>
    </div>
    

    {{-- 2. FEATURED CATEGORIES SECTION (Ini masih statis, Anda bisa ubah nanti) --}}
    <section class="py-5 mt-5">
        <div class="container"> 
            <h2 class="text-center fw-bold mb-4">Jelajahi Kategori</h2>
            <div class="row g-4">
                
                {{-- Kategori 1: Sport --}}
                <div class="col-md-4">
                    <a href="#" class="card category-card text-decoration-none">
                        <img src="{{ asset('images/ninja.jpeg') }}" class="card-img" alt="Sport Bikes">
                        <div class="card-body d-flex align-items-end">
                            <h4 class="card-title text-light fw-bold">SPORT (NINJA)</h4>
                        </div>
                    </a>
                </div>

                {{-- Kategori 2: Off-Road --}}
                <div class="col-md-4">
                    <a href="#" class="card category-card text-decoration-none">
                        <img src="{{ asset('images/offroadkx.jpg') }}" class="card-img" alt="Off-Road Bikes">
                        <div class="card-body d-flex align-items-end">
                            <h4 class="card-title text-light fw-bold">OFF-ROAD (KX)</h4>
                        </div>
                    </a>
                </div>

                {{-- Kategori 3: Street/Naked --}}
                <div class="col-md-4">
                    <a href="#" class="card category-card text-decoration-none">
                        <img src="{{ asset('images/streetbikez.png') }}" class="card-img" alt="Street Bikes">
                        <div class="card-body d-flex align-items-end">
                            <h4 class="card-title text-light fw-bold">STREET (Z)</h4>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    {{-- ====================================== --}}
    {{-- 3. NEW ARRIVALS SECTION (DINAMIS) --}}
    {{-- ====================================== --}}
    <section class="py-5">
        <div class="container"> 
            <h2 class="text-center fw-bold mb-4">Pendatang Baru</h2>
            
            <div class="row g-4">
                
                {{-- 
                  Kita loop data $barangsTerbaru yang dikirim dari routes/web.php
                --}}
                @forelse($barangsTerbaru as $barang)
                <div class="col-lg-4 col-md-6">
                    <div class="card text-light h-100">
                        
                        {{-- Tampilkan gambar barang, atau gambar placeholder jika tidak ada --}}
                        @if($barang->gambar)
                            <img src="{{ asset('storage/' . $barang->gambar) }}" class="card-img-top" alt="{{ $barang->nama_barang }}">
                        @else
                            <img src="https://via.placeholder.com/300x220" class="card-img-top" alt="Tidak ada gambar">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-bold">{{ $barang->nama_barang }}</h5>
                            
                            {{-- Ganti paragraf statis dengan info dinamis --}}
                            <p class="card-text text-light text-opacity-75 small">
                                Kategori: {{ $barang->kategori->nama_kategori ?? 'N/A' }} <br>
                                Stok: {{ $barang->stok }}
                            </p>
                            
                            <div class="mt-auto pt-3">
                                <h4 class="text-success fw-bold mb-3">Rp {{ number_format($barang->harga, 0, ',', '.') }}</h4>
                                {{-- Nanti Anda bisa buat route 'barang.show' untuk detail --}}
                                <a href="#" class="btn btn-success w-100 fw-bold">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                {{-- Ini akan tampil jika tidak ada barang sama sekali di database --}}
                <div class="col-12">
                    <p class="text-center text-light text-opacity-75">Belum ada barang baru untuk ditampilkan.</p>
                </div>
                @endforelse
                
            </div>
        </div>
    </section>

@endsection