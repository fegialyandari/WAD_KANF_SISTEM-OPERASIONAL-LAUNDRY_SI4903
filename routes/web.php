<?php

use Illuminate\Support\Facades\Route;
<<<<<<< HEAD
=======
use App\Http\Controllers\AuthController;
>>>>>>> origin/Fegi_Modul_Bahan_Pembersih
use App\Http\Controllers\BahanPembersihController;
use App\Http\Controllers\SupplierController;

Route::get('/', function () {
<<<<<<< HEAD
    return redirect()->route('bahan.index');
});

Route::resource('bahan', BahanPembersihController::class)
    ->names('bahan');

Route::resource('supplier', SupplierController::class)
    ->names('supplier');
=======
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
    });
});
>>>>>>> origin/Fegi_Modul_Bahan_Pembersih
