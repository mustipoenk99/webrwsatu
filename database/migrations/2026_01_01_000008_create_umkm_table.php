<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel umkm untuk direktori produk dan jasa milik warga RW 01.
     */
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rt_id')
                ->nullable()
                ->constrained('rt')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('nama_usaha', 150);
            $table->string('slug', 191)->unique();
            $table->string('nama_pemilik', 120);
            $table->enum('kategori', [
                'kuliner',
                'jasa',
                'fashion',
                'kerajinan',
                'sembako',
                'lainnya',
            ])->default('lainnya');
            $table->text('deskripsi');
            $table->string('produk_unggulan', 255)->nullable();
            $table->string('kisaran_harga', 80)->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('alamat', 255);
            $table->string('jam_operasional', 120)->nullable();
            $table->string('whatsapp', 20)->comment('Format 628xxx untuk tautan langsung wa.me');
            $table->string('instagram', 100)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['kategori', 'is_active']);
        });
    }

    /**
     * Rollback tabel umkm.
     */
    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
