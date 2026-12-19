<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel pengurus untuk menampilkan struktur organisasi RW 01 & Ketua RT.
     */
    public function up(): void
    {
        Schema::create('pengurus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rt_id')
                ->nullable()
                ->constrained('rt')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->string('nama', 120);
            $table->string('jabatan', 100);
            $table->enum('tingkatan', ['rw', 'seksi', 'rt', 'mantan_ketua'])->default('rw');
            $table->string('periode', 30)->default('2024 - 2029');
            $table->string('foto', 255)->nullable();
            $table->string('telepon', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('bio_singkat')->nullable();
            $table->unsignedSmallInteger('urutan')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['tingkatan', 'urutan']);
        });
    }

    /**
     * Rollback tabel pengurus.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengurus');
    }
};
