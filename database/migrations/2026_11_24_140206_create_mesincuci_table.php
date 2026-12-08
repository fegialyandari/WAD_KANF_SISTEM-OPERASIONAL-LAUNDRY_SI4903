<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mesincuci', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nama_mc001', 100);
            $table->integer('kapasitas_kg');

            $table->enum('status_operasional', [
                'Aktif',
                'Maintenance'
            ])->nullable()->default('Aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mesincuci');
    }
};