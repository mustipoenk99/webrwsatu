<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel usulans untuk menyimpan entrian usulan Musrenbang (Form 2.3)
     * dan RT Berkelas / RTB (Form 1.3).
     */
    public function up(): void
    {
        Schema::create('usulans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_usulan', 35)->unique();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('rt_id')
                ->nullable()
                ->constrained('rt')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('kamus_usulan_id')
                ->constrained('kamus_usulans')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->enum('jenis_usulan', ['musrenbang', 'rtb'])->index();
            $table->unsignedSmallInteger('tahun_usulan')->default(2028);
            $table->unsignedSmallInteger('prioritas')->default(1);
            $table->string('perangkat_daerah', 180);
            $table->text('uraian_usulan');
            $table->string('satuan', 60);
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('volume', 12, 2);
            $table->decimal('subtotal_biaya', 18, 2);
            $table->text('permasalahan');
            $table->string('kelompok_sasaran', 180);
            $table->string('alamat_lokasi', 255);
            $table->text('keterangan')->nullable();
            $table->string('lampiran_foto', 255)->nullable();

            $table->enum('status', [
                'diajukan',
                'disetujui_rw',
                'prioritas_musrenbang',
                'ditolak',
            ])->default('diajukan')->index();

            $table->text('catatan_admin')->nullable();
            $table->foreignId('verified_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->timestamp('verified_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['jenis_usulan', 'rt_id', 'status']);
            $table->index(['jenis_usulan', 'prioritas']);
        });
    }

    /**
     * Rollback tabel usulans.
     */
    public function down(): void
    {
        Schema::dropIfExists('usulans');
    }
};
