<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gis_wilayah', function (Blueprint $table) {
            if (Schema::hasColumn('gis_wilayah', 'geojson')) {
                $table->dropColumn('geojson');
            }
            if (Schema::hasColumn('gis_wilayah', 'latitude')) {
                $table->dropColumn('latitude');
            }
            if (Schema::hasColumn('gis_wilayah', 'longitude')) {
                $table->dropColumn('longitude');
            }
        });
    }

    public function down(): void
    {
        Schema::table('gis_wilayah', function (Blueprint $table) {
            $table->longText('geojson')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
        });
    }
};
