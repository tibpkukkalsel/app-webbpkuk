<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('identitas')) {
            return;
        }

        $hasProvinsi = DB::table('identitas')
            ->whereIn('nama', ['Logo Provinsi', 'Logo Pemprov'])
            ->exists();

        if (!$hasProvinsi) {
            $primary = DB::table('identitas')
                ->where('nama', 'Logo Website Primary')
                ->first();

            DB::table('identitas')->insert([
                'nama'       => 'Logo Provinsi',
                'keterangan' => $primary ? $primary->keterangan : 'logo_provinsi.png',
                'link'       => '/',
                'jenis'      => 'Identitas',
                'status'     => 'file',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('identitas')) {
            DB::table('identitas')->where('nama', 'Logo Provinsi')->delete();
        }
    }
};
