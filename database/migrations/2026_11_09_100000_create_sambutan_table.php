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
        if (!Schema::hasTable('sambutan')) {
            Schema::create('sambutan', function (Blueprint $table) {
                $table->id('id_sambutan');
                $table->string('kategori', 50)->default('kepala_balai'); // 'kepala_dinas', 'kepala_balai'
                $table->string('judul', 255);
                $table->string('nama_pejabat', 255);
                $table->string('jabatan', 255);
                $table->string('nip', 50)->nullable();
                $table->string('foto', 255)->nullable();
                $table->text('kutipan')->nullable();
                $table->longText('isi');
                $table->integer('urutan')->default(1);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sambutan');
    }
};

