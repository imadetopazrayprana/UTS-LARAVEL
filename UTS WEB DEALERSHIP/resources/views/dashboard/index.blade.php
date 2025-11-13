@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
  <div class="col-12 text-center mb-4">
    <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p class="text-muted">Anda login sebagai <strong>{{ ucfirst(auth()->user()->role) }}</strong></p>
  </div>

  <div class="col-md-4">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5>Total Barang</h5>
        <h3>{{ $totalBarang }}</h3>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5>Total Kategori</h5>
        <h3>{{ $totalKategori }}</h3>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card text-center shadow-sm">
      <div class="card-body">
        <h5>Total Pengguna</h5>
        <h3>{{ $totalUser }}</h3>
      </div>
    </div>
  </div>
</div>
@endsection
