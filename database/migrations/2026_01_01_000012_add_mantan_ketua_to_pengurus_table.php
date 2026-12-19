<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Menambahkan opsi tingkatan 'mantan_ketua' pada tabel pengurus di MySQL/MariaDB
     * tanpa perlu me-reset database yang sudah berjalan.
     */
    public function up(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(
                "ALTER TABLE `pengurus` MODIFY COLUMN `tingkatan` ENUM('rw', 'seksi', 'rt', 'mantan_ketua') NOT NULL DEFAULT 'rw' COMMENT 'Pengelompokan bagan struktur organisasi & mantan Ketua RW'"
            );
        }
    }

    /**
     * Rollback enum tingkatan (hanya jika tidak ada baris mantan_ketua).
     */
    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::table('pengurus')->where('tingkatan', 'mantan_ketua')->delete();
            DB::statement(
                "ALTER TABLE `pengurus` MODIFY COLUMN `tingkatan` ENUM('rw', 'seksi', 'rt') NOT NULL DEFAULT 'rw' COMMENT 'Pengelompokan bagan struktur organisasi'"
            );
        }
    }
};
