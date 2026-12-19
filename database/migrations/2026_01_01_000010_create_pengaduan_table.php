<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pengaduan untuk aspirasi dan laporan kondisi lingkungan warga.
     */
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_tiket', 30)->unique()->comment('Kode tiket pelacakan warga, misal ADU-20261219-X8Y9');

            $table->foreignId('rt_id')
                ->nullable()
                ->constrained('rt')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('nama_pelapor', 120);
            $table->string('telepon_pelapor', 20)->nullable();
            $table->string('email_pelapor', 150)->nullable();
            $table->enum('kategori', [
                'infrastruktur',
                'kebersihan',
                'keamanan',
                'sosial',
                'pelayanan',
                'aspirasi',
                'lainnya',
            ])->default('lainnya')->index();
            $table->string('judul', 180);
            $table->text('isi_laporan');
            $table->string('lokasi_kejadian', 200)->nullable();
            $table->string('foto_bukti', 255)->nullable();
            $table->boolean('is_anonim')->default(false);
            $table->enum('status', [
                'baru',
                'ditinjau',
                'diproses',
                'selesai',
                'ditolak',
            ])->default('baru')->index();
            $table->text('tanggapan_pengurus')->nullable();

            $table->foreignId('handled_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
            $table->timestamp('handled_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Rollback tabel pengaduan.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};
