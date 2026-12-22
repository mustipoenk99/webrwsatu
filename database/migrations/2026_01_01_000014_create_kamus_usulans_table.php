<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel master Kamus Usulan:
     * - jenis_usulan = 'musrenbang' (Lampiran IA)
     * - jenis_usulan = 'rtb' (Lampiran II - RT Berkelas)
     */
    public function up(): void
    {
        Schema::create('kamus_usulans', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_usulan', ['musrenbang', 'rtb'])->index();
            $table->string('lampiran', 20)->comment('Lampiran IA atau Lampiran II');
            $table->string('tema_no', 10)->nullable();
            $table->text('tema_kamus');
            $table->text('program_strategis_nasional')->nullable();
            $table->text('dasabakti')->nullable();
            $table->unsignedSmallInteger('no_urut');
            $table->string('kode_program', 40);
            $table->text('program');
            $table->string('kode_kegiatan', 40);
            $table->text('kegiatan');
            $table->string('kode_sub_kegiatan', 40);
            $table->text('sub_kegiatan');
            $table->text('uraian');
            $table->longText('definisi_ketentuan')->nullable();
            $table->string('satuan', 60);
            $table->decimal('harga_satuan', 15, 2);
            $table->string('perangkat_daerah', 180);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['jenis_usulan', 'no_urut']);
            $table->index(['jenis_usulan', 'perangkat_daerah']);
        });
    }

    /**
     * Rollback tabel kamus_usulans.
     */
    public function down(): void
    {
        Schema::dropIfExists('kamus_usulans');
    }
};
