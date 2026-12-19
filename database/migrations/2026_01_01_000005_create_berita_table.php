<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel berita untuk artikel, pengumuman, agenda kerja bakti,
     * jadwal posyandu, dan rapat warga.
     */
    public function up(): void
    {
        Schema::create('berita', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('judul', 200);
            $table->string('slug', 191)->unique();
            $table->enum('kategori', [
                'berita',
                'pengumuman',
                'agenda',
                'kerja_bakti',
                'posyandu',
                'rapat_warga',
            ])->default('berita')->index();
            $table->text('ringkasan')->nullable();
            $table->longText('konten');
            $table->string('gambar', 255)->nullable();
            $table->dateTime('tanggal_kegiatan')->nullable()->index();
            $table->string('lokasi_kegiatan', 160)->nullable();
            $table->boolean('is_pinned')->default(false)->index();
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'published_at']);
        });
    }

    /**
     * Rollback tabel berita.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita');
    }
};
