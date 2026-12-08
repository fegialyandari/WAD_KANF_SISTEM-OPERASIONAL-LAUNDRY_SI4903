<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BahanPembersihController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\LayananController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

// Semua pengguna yang sudah login boleh melihat data
Route::middleware('auth')->group(function () {
    Route::get('/bahan', [BahanPembersihController::class, 'index'])->name('bahan.index');
    Route::get('/supplier', [SupplierController::class, 'index'])->name('supplier.index');
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');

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

        Route::post('/layanan', [LayananController::class, 'store'])->name('layanan.store');
        Route::get('/layanan/{layanan}/edit', [LayananController::class, 'edit'])->name('layanan.edit');
        Route::put('/layanan/{layanan}', [LayananController::class, 'update'])->name('layanan.update');
        Route::delete('/layanan/{layanan}', [LayananController::class, 'destroy'])->name('layanan.destroy');
    });
});
