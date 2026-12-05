<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('foto', function (Blueprint $table) {
            $table->id('id_foto');
            $table->string('judul');
            $table->string('slug')->unique();
            $table->text('ringkasan')->nullable();
            $table->unsignedBigInteger('id_kategori')->index();
            $table->tinyInteger('status')->default(0)->index();
            $table->integer('view_count')->default(0);
            $table->unsignedBigInteger('id_user')->index();
            $table->timestamps();
        });

        Schema::create('foto_item', function (Blueprint $table) {
            $table->id('id_foto_item');
            $table->unsignedBigInteger('id_foto');
            $table->string('gambar');
            $table->text('keterangan')->nullable();
            $table->integer('urutan')->default(0);
            $table->unsignedInteger('ukuran_file')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->timestamps();

            $table->foreign('id_foto')
                ->references('id_foto')
                ->on('foto')
                ->onDelete('cascade');
        });

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permission = Permission::firstOrCreate([
            'name' => 'foto.konfig',
            'guard_name' => 'web',
        ]);

        $superadmin = Role::where('name', 'Superadmin')->where('guard_name', 'web')->first();
        if ($superadmin && !$superadmin->hasPermissionTo($permission)) {
            $superadmin->givePermissionTo($permission);
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('foto_item');
        Schema::dropIfExists('foto');
    }
};
