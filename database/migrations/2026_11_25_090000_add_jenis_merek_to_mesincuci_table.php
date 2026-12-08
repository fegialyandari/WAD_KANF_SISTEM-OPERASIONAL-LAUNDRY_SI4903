<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mesincuci', function (Blueprint $table) {
            if (!Schema::hasColumn('mesincuci', 'jenis')) {
                $table->string('jenis', 20)->default('Mesin Cuci')->after('nama_mc001');
            }

            if (!Schema::hasColumn('mesincuci', 'merek')) {
                $table->string('merek', 100)->nullable()->after('jenis');
            }
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('mesincuci', 'merek')) {
            Schema::table('mesincuci', function (Blueprint $table) {
                $table->dropColumn('merek');
            });
        }

        if (Schema::hasColumn('mesincuci', 'jenis')) {
            Schema::table('mesincuci', function (Blueprint $table) {
                $table->dropColumn('jenis');
            });
        }
    }
};