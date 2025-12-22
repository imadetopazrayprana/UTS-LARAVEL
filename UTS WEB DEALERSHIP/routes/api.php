<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BarangController;

// 1. Route Public (Bisa diakses siapa saja)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 2. Route Protected (Harus Login dan punya Token)
Route::middleware(['auth:sanctum'])->group(function () {
    
    // Fitur User & Admin Umum
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Inventory Kawasaki
    Route::get('/barangs', [BarangController::class, 'index']); // Lihat Barang
    Route::post('/barangs', [BarangController::class, 'store']);
    Route::put('/barangs/{id}', [BarangController::class, 'update']); // Update Barang (Admin check di controller)
});