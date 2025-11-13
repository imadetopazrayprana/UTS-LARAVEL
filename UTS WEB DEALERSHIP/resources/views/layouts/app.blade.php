<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kawasaki Dealership</title>

    {{-- Laravel Vite (Ini akan memuat CSS dan JS Anda) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Font (Biarkan ini) --}}
    @stack('scripts')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

    {{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-success d-flex align-items-center" href="{{ url('/') }}">
            <img src="{{ asset('images/logo.png') }}" height="32" class="me-2" alt="Logo">
            Kawasaki Dealership
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- ================================================= --}}
        {{-- MULAI GANTI DARI SINI --}}
        {{-- ================================================= --}}
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav text-center align-items-lg-center gap-3">
                
                @guest 
                    {{-- 1. TAMPILKAN INI JIKA PENGUNJUNG (GUEST) --}}
                    <li class="nav-item">
                        <a class="nav-link fw-semibold" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item">
                        {{-- Saya ganti jadi tombol hijau agar serasi --}}
                        <a href="{{ route('register') }}" class="btn btn-success btn-sm fw-bold">Register</a>
                    </li>
                @endguest

                @auth
                    {{-- 2. TAMPILKAN INI JIKA SUDAH LOGIN (ROLE APAPUN) --}}
                    
                    {{-- 
                      Cek apakah role-nya 'admin'. 
                      Asumsi: Anda punya kolom 'role' di tabel 'users'.
                    --}}
                    @if(Auth::user()->role == 'admin')
                        {{-- 3. HANYA TAMPILKAN INI UNTUK ADMIN --}}
                        <li class="nav-item">
                            <a class="nav-link fw-semibold {{ request()->routeIs('barang.index') ? 'active' : '' }}" 
                               href="{{ route('barang.index') }}">Motor</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold {{ request()->routeIs('kategori.index') ? 'active' : '' }}" 
                               href="{{ route('kategori.index') }}">Kategori</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link fw-semibold {{ request()->routeIs('user.index') ? 'active' : '' }}" 
                               href="{{ route('user.index') }}">Users</a>
                        </li>
                    @endif

                    {{-- 4. TAMPILKAN INI UNTUK SEMUA YANG LOGIN (ADMIN & USER BIASA) --}}
                    <li class="nav-item ms-lg-2 dropdown">
                        {{-- Tampilkan nama user --}}
                        <a class="nav-link dropdown-toggle fw-semibold" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Edit Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    Logout
                                </a>
                            </li>
                        </ul>
                    </li>

                    {{-- Form Logout (tersembunyi) --}}
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth

            </ul>
        </div>
    </nav>

    {{-- CONTENT (Di sinilah home.blade.php / welcome.blade.php akan dimuat) --}}
    <main class="py-5">
        {{-- Kita tidak perlu .container di sini, biarkan halaman konten yang mengaturnya --}}
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="footer-custom mt-auto py-4">
        <div class="container text-center">
            <small class="text-light text-opacity-75">
                © {{ date('Y') }} Kawasaki Dealership — Semua Hak Dilindungi
            </small>
        </div>
    </footer>

</body>
</html>