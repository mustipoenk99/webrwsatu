<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel kas_rw untuk transparansi keuangan RW 01.
     * Menggunakan DECIMAL(15,2) untuk ketepatan nominal rupiah dan tanpa data pribadi warga.
     */
    public function up(): void
    {
        Schema::create('kas_rw', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('kode_transaksi', 40)->unique()->comment('Contoh: KAS-202612-0001');
            $table->date('tanggal_transaksi');
            $table->enum('jenis', ['pemasukan', 'pengeluaran']);
            $table->string('kategori', 80)->index();
            $table->string('sumber_atau_tujuan', 160)
                ->nullable()
                ->comment('Label kolektif/instansi tanpa menyebut identitas pribadi warga');
            $table->string('uraian', 255);
            $table->decimal('nominal', 15, 2);
            $table->string('bukti_transaksi', 255)->nullable();
            $table->text('catatan')->nullable();
            $table->boolean('is_verified')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['tanggal_transaksi', 'jenis']);
        });
    }

    /**
     * Rollback tabel kas_rw.
     */
    public function down(): void
    {
        Schema::dropIfExists('kas_rw');
    }
};
