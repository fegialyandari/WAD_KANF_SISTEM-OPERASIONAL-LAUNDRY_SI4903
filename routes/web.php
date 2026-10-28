<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanPembersihController;
use App\Http\Controllers\SupplierController;

Route::get('/', function () {
    return redirect()->route('bahan.index');
});

Route::resource('bahan', BahanPembersihController::class)
    ->names('bahan');

Route::resource('supplier', SupplierController::class)
    ->names('supplier');