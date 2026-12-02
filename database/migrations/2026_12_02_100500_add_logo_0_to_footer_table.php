<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('footer') && !DB::table('footer')->where('nama', 'Logo 0')->exists()) {
            DB::table('footer')->insert([
                'nama' => 'Logo 0',
                'keterangan' => '',
                'link' => '',
                'jenis' => 'Logo',
                'status' => 'file',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('footer')) {
            DB::table('footer')->where('nama', 'Logo 0')->delete();
        }
    }
};
