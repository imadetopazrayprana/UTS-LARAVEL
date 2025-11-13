<?php

use Illuminate\Support\Facades\Route;
use App\Models\Barang; // <!-- 1. TAMBAHKAN INI untuk mengambil data barang
use App\Http\Controllers\{
    BarangController,
    KategoriController,
    UserController,
    ProfileController,
    DashboardController
};
use App\Http\Controllers\Auth\{
    LoginController,
    RegisterController,
    LogoutController
};
// use App\Http\Controllers\BarangController; // <-- HAPUS INI (duplikat)

// ======================
// HALAMAN UTAMA (PUBLIC)
// ======================
Route::get('/', function () {
    // 2. Ambil 4 barang terbaru dari database
    $barangsTerbaru = Barang::latest()->take(4)->get();
    
    // 3. Kirim data ke view 'welcome'
    return view('welcome', [
        'barangsTerbaru' => $barangsTerbaru
    ]);
})->name('home');

// ======================
// AUTHENTICATION (LOGIN, REGISTER, LOGOUT)
// ======================
Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    // Register
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

// Logout hanya untuk user yang sudah login
Route::post('/logout', [LogoutController::class, 'logout'])->middleware('auth')->name('logout');

// ======================
// AREA YANG DIHARUSKAN LOGIN
// ======================
Route::middleware('auth')->group(function () {

    // Dashboard (Bisa diakses user biasa & admin)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil (Bisa diakses user biasa & admin)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ======================
    // AREA KHUSUS ADMIN
    // ======================
    Route::middleware('role:admin')->group(function () {
        
        // 4. PINDAHKAN INI KE DALAM GRUP ADMIN
        Route::resource('barang', BarangController::class);

        // 5. PINDAHKAN INI KE DALAM GRUP ADMIN
        Route::resource('kategori', KategoriController::class);

        // CRUD User (sudah benar)
        Route::resource('user', UserController::class)
                 ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    });
});