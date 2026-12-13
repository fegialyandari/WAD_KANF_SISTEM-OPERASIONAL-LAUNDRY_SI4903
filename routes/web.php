<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanPembersihController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\MesinCuciController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PesananController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Pengguna yang sudah login boleh melihat data
Route::middleware('auth')->group(function () {
    Route::get('/bahan', [BahanPembersihController::class, 'index'])->name('bahan.index');
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/pelanggan', [PelangganController::class, 'index'])->name('pelanggan.index');
    Route::get('/mesincuci', [MesinCuciController::class, 'index'])->name('mesincuci.index');
    Route::get('/pesanan', [PesananController::class, 'index'])->name('pesanan.index');

    // Hanya admin yang boleh melakukan tambah, edit, dan hapus
    Route::middleware('role:admin')->group(function () {
        Route::post('/bahan', [BahanPembersihController::class, 'store'])->name('bahan.store');
        Route::get('/bahan/{id}/edit', [BahanPembersihController::class, 'edit'])->name('bahan.edit');
        Route::put('/bahan/{id}', [BahanPembersihController::class, 'update'])->name('bahan.update');
        Route::delete('/bahan/{id}', [BahanPembersihController::class, 'destroy'])->name('bahan.destroy');

        Route::post('/supplier', [SupplierController::class, 'store'])->name('supplier.store');
        Route::get('/supplier/{supplier}/edit', [SupplierController::class, 'edit'])->name('supplier.edit');
        Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])->name('supplier.update');
        Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])->name('supplier.destroy');

        Route::post('/pelanggan', [PelangganController::class, 'store'])->name('pelanggan.store');
        Route::get('/pelanggan/{id}/edit', [PelangganController::class, 'edit'])->name('pelanggan.edit');
        Route::put('/pelanggan/{id}', [PelangganController::class, 'update'])->name('pelanggan.update');
        Route::delete('/pelanggan/{id}', [PelangganController::class, 'destroy'])->name('pelanggan.destroy');

        Route::post('/mesincuci', [MesinCuciController::class, 'store'])->name('mesincuci.store');
        Route::get('/mesincuci/{id}/edit', [MesinCuciController::class, 'edit'])->name('mesincuci.edit');
        Route::put('/mesincuci/{id}', [MesinCuciController::class, 'update'])->name('mesincuci.update');
        Route::delete('/mesincuci/{id}', [MesinCuciController::class, 'destroy'])->name('mesincuci.destroy');

        Route::post('/pesanan', [PesananController::class, 'store'])->name('pesanan.store');
        Route::get('/pesanan/{id}/edit', [PesananController::class, 'edit'])->name('pesanan.edit');
        Route::put('/pesanan/{id}', [PesananController::class, 'update'])->name('pesanan.update');
        Route::delete('/pesanan/{id}', [PesananController::class, 'destroy'])->name('pesanan.destroy');
    });
<<<<<<< HEAD
});

Route::get('/api/pelanggan', function () {
    return \App\Models\Pelanggan::all();
=======

});

Route::get('/api/bahan-pembersih', function () {
    return \App\Models\BahanPembersih::all();
>>>>>>> ae60a86bc064d1e9402854f14a2429bb9a0930ad
});