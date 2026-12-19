<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel RT (Rukun Tetangga) dan statistik agregat KK/Jiwa.
     * Digunakan untuk Live Counter Beranda serta pembatasan akses Ketua RT.
     */
    public function up(): void
    {
        Schema::create('rt', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_rt', 10)->unique()->comment('Contoh: 01, 02, 03');
            $table->string('nama_rt', 60)->comment('Contoh: RT 01 / RW 01');
            $table->string('ketua_rt_nama', 120)->nullable();
            $table->string('ketua_rt_telepon', 20)->nullable();
            $table->text('alamat_sekretariat')->nullable();
            $table->unsignedInteger('jumlah_kk')->default(0)->comment('Agregat KK untuk statistik publik');
            $table->unsignedInteger('jumlah_jiwa')->default(0)->comment('Agregat jiwa untuk statistik publik');
            $table->unsignedInteger('jumlah_laki')->default(0);
            $table->unsignedInteger('jumlah_perempuan')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    /**
     * Rollback tabel rt.
     */
    public function down(): void
    {
        Schema::dropIfExists('rt');
    }
};
