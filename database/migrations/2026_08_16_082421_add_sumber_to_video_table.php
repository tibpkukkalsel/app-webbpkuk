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
        if (!Schema::hasColumn('video', 'sumber')) {
            Schema::table('video', function (Blueprint $table) {
                $table->string('sumber', 20)->default('youtube')->after('slug');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('video', function (Blueprint $table) {
            $table->dropColumn('sumber');
        });
    }
};
