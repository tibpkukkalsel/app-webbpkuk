<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Drop foreign key from produk_umkm to gis_wilayah
        if (Schema::hasTable('produk_umkm')) {
            Schema::table('produk_umkm', function (Blueprint $table) {
                $table->dropForeign('produk_umkm_id_wilayah_foreign');
            });
        }

        // 2. Drop GIS Diklat dependent tables in correct order
        Schema::dropIfExists('gis_target');
        Schema::dropIfExists('gis_realisasi');
        Schema::dropIfExists('gis_identifikasi_detail');
        Schema::dropIfExists('gis_identifikasi');
        Schema::dropIfExists('gis_jenis_diklat');

        // 3. Rename gis_wilayah to wilayah
        if (Schema::hasTable('gis_wilayah')) {
            Schema::rename('gis_wilayah', 'wilayah');
        }

        // 4. Re-link produk_umkm to wilayah
        if (Schema::hasTable('produk_umkm') && Schema::hasTable('wilayah')) {
            Schema::table('produk_umkm', function (Blueprint $table) {
                $table->foreign('id_wilayah')
                      ->references('id_wilayah')
                      ->on('wilayah')
                      ->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse needed as GIS Diklat is permanently removed
    }
};

