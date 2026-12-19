<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel layanan_surat untuk pengajuan surat pengantar online
     * beserta alur verifikasi Ketua RT -> Pengurus RW dan tracking publik.
     */
    public function up(): void
    {
        Schema::create('layanan_surat', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tracking', 30)->unique()->comment('Kode pelacakan publik, misal SRT-20261219-A1B2');

            // RT asal domisili pemohon untuk membatasi verifikasi per Ketua RT
            $table->foreignId('rt_id')
                ->constrained('rt')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->enum('jenis_surat', [
                'pengantar_ktp',
                'pengantar_kk',
                'domisili',
                'sktm',
                'pengantar_nikah',
                'keterangan_usaha',
                'kelahiran',
                'kematian',
                'lainnya',
            ])->index();

            $table->string('nama_pemohon', 120);
            $table->string('nik_pemohon', 255)->comment('Menunjang penyimpanan terenkripsi Laravel Crypt');
            $table->string('tempat_lahir', 80)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('telepon_pemohon', 20);
            $table->text('alamat_pemohon');
            $table->text('keperluan');
            $table->string('dokumen_pendukung', 255)->nullable()->comment('Path file di private storage');
            $table->string('nomor_surat', 80)->nullable()->unique();
            $table->string('file_surat_hasil', 255)->nullable();

            $table->enum('status', [
                'pending_rt',
                'disetujui_rt',
                'diproses_rw',
                'selesai',
                'ditolak',
            ])->default('pending_rt')->index();

            $table->text('catatan_pemohon')->nullable();
            $table->text('catatan_verifikasi')->nullable();

            $table->foreignId('verified_rt_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->timestamp('verified_rt_at')->nullable();

            $table->foreignId('processed_rw_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['rt_id', 'status']);
        });
    }

    /**
     * Rollback tabel layanan_surat.
     */
    public function down(): void
    {
        Schema::dropIfExists('layanan_surat');
    }
};
