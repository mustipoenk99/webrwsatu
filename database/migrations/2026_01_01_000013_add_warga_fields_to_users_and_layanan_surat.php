<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom profil warga (nik, alamat) di tabel users
     * serta relasi pemohon (user_id) dan rincian khusus surat (data_tambahan)
     * di tabel layanan_surat.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nik')) {
                $table->string('nik', 255)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->text('alamat')->nullable()->after('nik');
            }
        });

        Schema::table('layanan_surat', function (Blueprint $table) {
            if (!Schema::hasColumn('layanan_surat', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->after('id')
                    ->constrained('users')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();
            }
            if (!Schema::hasColumn('layanan_surat', 'data_tambahan')) {
                $table->json('data_tambahan')->nullable()->after('keperluan');
            }
        });
    }

    /**
     * Rollback kolom tambahan warga dan surat.
     */
    public function down(): void
    {
        Schema::table('layanan_surat', function (Blueprint $table) {
            if (Schema::hasColumn('layanan_surat', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('layanan_surat', 'data_tambahan')) {
                $table->dropColumn('data_tambahan');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            $cols = array_filter(['nik', 'alamat'], fn ($c) => Schema::hasColumn('users', $c));
            if ($cols !== []) {
                $table->dropColumn($cols);
            }
        });
    }
};
