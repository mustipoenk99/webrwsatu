<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel galeri untuk dokumentasi foto kegiatan warga RW 01.
     */
    public function up(): void
    {
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('judul', 150);
            $table->string('slug', 191)->unique();
            $table->enum('kategori', [
                'gotong_royong',
                'posyandu',
                'rapat_warga',
                'sosial',
                'lingkungan',
                'lainnya',
            ])->default('lainnya')->index();
            $table->text('deskripsi')->nullable();
            $table->string('file_path', 255);
            $table->date('tanggal_kegiatan')->nullable();
            $table->string('lokasi', 150)->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'is_featured']);
        });
    }

    /**
     * Rollback tabel galeri.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
