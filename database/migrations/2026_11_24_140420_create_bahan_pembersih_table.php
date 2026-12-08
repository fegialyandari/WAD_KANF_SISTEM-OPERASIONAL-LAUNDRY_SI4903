<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bahan_pembersih', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_bahan', 200);
            $table->string('jenis_bahan', 50);
            $table->integer('stok');
            $table->string('satuan_stok', 20);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bahan_pembersih');
    }
};