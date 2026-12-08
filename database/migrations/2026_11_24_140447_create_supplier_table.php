<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supplier', function (Blueprint $table) {
            $table->id();
            $table->string('nama_supplier', 100);
            $table->string('alamat', 255);
            $table->string('no_telp', 20);
            $table->string('nama_produk', 100);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};