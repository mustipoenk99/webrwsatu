<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel master peran pengguna (RBAC).
     * Peran utama: super_admin, pengurus, ketua_rt.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->comment('Nama tampilan peran (misal: Super Admin RW)');
            $table->string('slug', 50)->unique()->comment('Identifier unik peran untuk middleware RBAC');
            $table->string('description', 255)->nullable();
            $table->json('permissions')->nullable()->comment('Izin granular opsional berbasis JSON');
            $table->timestamps();
        });
    }

    /**
     * Rollback tabel roles.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
