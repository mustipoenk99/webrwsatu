<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel settings untuk konfigurasi dinamis identitas RW,
     * sambutan Ketua RW, batas wilayah, embed Google Maps, dan kontak resmi.
     */
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('group', 50)->default('umum')->index();
            $table->string('key', 100)->unique();
            $table->string('label', 120);
            $table->longText('value')->nullable();
            $table->enum('type', [
                'text',
                'textarea',
                'richtext',
                'image',
                'url',
                'email',
                'phone',
                'json',
            ])->default('text');
            $table->boolean('is_public')->default(true)->index();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->timestamps();
        });
    }

    /**
     * Rollback tabel settings.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
