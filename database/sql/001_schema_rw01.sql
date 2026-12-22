-- ============================================================================
-- PORTAL RESMI RW 01 - SKEMA DATABASE UTAMA (MySQL 8.0+ / MariaDB 10.4+)
-- File    : database/sql/001_schema_rw01.sql
-- Engine  : InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- Catatan : Dijalankan berurutan dari tabel induk ke tabel anak agar
--           seluruh Foreign Key Constraint valid tanpa error dependensi.
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `db_portal_rw01`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_portal_rw01`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Hapus tabel jika sudah ada (urutan anak -> induk)
DROP TABLE IF EXISTS `usulans`;
DROP TABLE IF EXISTS `kamus_usulans`;
DROP TABLE IF EXISTS `settings`;
DROP TABLE IF EXISTS `pengaduan`;
DROP TABLE IF EXISTS `layanan_surat`;
DROP TABLE IF EXISTS `umkm`;
DROP TABLE IF EXISTS `kas_rw`;
DROP TABLE IF EXISTS `galeri`;
DROP TABLE IF EXISTS `berita`;
DROP TABLE IF EXISTS `pengurus`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `rt`;
DROP TABLE IF EXISTS `roles`;

SET FOREIGN_KEY_CHECKS = 1;

-- ----------------------------------------------------------------------------
-- 1. TABEL ROLES (Manajemen Hak Akses / RBAC)
--    Menyimpan peran: super_admin, pengurus, ketua_rt
-- ----------------------------------------------------------------------------
CREATE TABLE `roles` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL COMMENT 'Nama tampilan peran (contoh: Super Admin RW)',
  `slug` VARCHAR(50) NOT NULL COMMENT 'Identifier unik peran untuk middleware RBAC',
  `description` VARCHAR(255) NULL DEFAULT NULL,
  `permissions` JSON NULL DEFAULT NULL COMMENT 'Daftar izin granular opsional dalam format JSON',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_roles_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Master peran pengguna untuk kontrol akses berbasis peran (RBAC)';

-- ----------------------------------------------------------------------------
-- 2. TABEL RT (Data Rukun Tetangga & Statistik Agregat Kependudukan)
--    Menyimpan rekap jumlah KK & jiwa per RT untuk Live Counter Beranda
--    tanpa mengekspos data pribadi warga.
-- ----------------------------------------------------------------------------
CREATE TABLE `rt` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nomor_rt` VARCHAR(10) NOT NULL COMMENT 'Contoh: 01, 02, 03',
  `nama_rt` VARCHAR(60) NOT NULL COMMENT 'Contoh: RT 01 / RW 01',
  `ketua_rt_nama` VARCHAR(120) NULL DEFAULT NULL COMMENT 'Nama lengkap Ketua RT aktif',
  `ketua_rt_telepon` VARCHAR(20) NULL DEFAULT NULL COMMENT 'Nomor WA/HP Ketua RT',
  `alamat_sekretariat` TEXT NULL DEFAULT NULL,
  `jumlah_kk` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Total Kepala Keluarga di RT ini',
  `jumlah_jiwa` INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Total penduduk di RT ini',
  `jumlah_laki` INT UNSIGNED NOT NULL DEFAULT 0,
  `jumlah_perempuan` INT UNSIGNED NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rt_nomor` (`nomor_rt`),
  KEY `idx_rt_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Data wilayah RT dan statistik agregat KK/Jiwa di bawah RW 01';

-- ----------------------------------------------------------------------------
-- 3. TABEL USERS (Akun Pengguna Admin RW, Pengurus/Bendahara, & Ketua RT)
-- ----------------------------------------------------------------------------
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `role_id` BIGINT UNSIGNED NOT NULL,
  `rt_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Diisi khusus akun Ketua RT untuk isolasi verifikasi surat per RT',
  `name` VARCHAR(120) NOT NULL,
  `username` VARCHAR(50) NULL DEFAULT NULL,
  `email` VARCHAR(150) NOT NULL,
  `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL COMMENT 'Hash Bcrypt (min 60 karakter)',
  `phone` VARCHAR(20) NULL DEFAULT NULL,
  `nik` VARCHAR(255) NULL DEFAULT NULL COMMENT 'NIK warga (disarankan terenkripsi)',
  `alamat` TEXT NULL DEFAULT NULL,
  `avatar` VARCHAR(255) NULL DEFAULT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `last_login_at` TIMESTAMP NULL DEFAULT NULL,
  `remember_token` VARCHAR(100) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_username` (`username`),
  KEY `idx_users_role_id` (`role_id`),
  KEY `idx_users_rt_id` (`rt_id`),
  KEY `idx_users_active` (`is_active`),
  CONSTRAINT `fk_users_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_users_rt` FOREIGN KEY (`rt_id`) REFERENCES `rt` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Akun operator panel admin dengan RBAC multi-level';

-- Tabel pendukung otentikasi Laravel 11
CREATE TABLE `password_reset_tokens` (
  `email` VARCHAR(150) NOT NULL,
  `token` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` VARCHAR(191) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `ip_address` VARCHAR(45) NULL DEFAULT NULL,
  `user_agent` TEXT NULL DEFAULT NULL,
  `payload` LONGTEXT NOT NULL,
  `last_activity` INT NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_sessions_user_id` (`user_id`),
  KEY `idx_sessions_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- 4. TABEL PENGURUS (Struktur Organisasi RW 01 & Daftar Ketua RT)
-- ----------------------------------------------------------------------------
CREATE TABLE `pengurus` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rt_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Opsional: tautan ke tabel RT bila jabatan adalah Ketua RT',
  `nama` VARCHAR(120) NOT NULL,
  `jabatan` VARCHAR(100) NOT NULL COMMENT 'Contoh: Ketua RW 01, Sekretaris, Bendahara, Seksi Keamanan',
  `tingkatan` ENUM('rw', 'seksi', 'rt', 'mantan_ketua') NOT NULL DEFAULT 'rw' COMMENT 'Pengelompokan bagan struktur organisasi & mantan Ketua RW',
  `periode` VARCHAR(30) NOT NULL DEFAULT '2024 - 2029',
  `foto` VARCHAR(255) NULL DEFAULT NULL,
  `telepon` VARCHAR(20) NULL DEFAULT NULL,
  `email` VARCHAR(150) NULL DEFAULT NULL,
  `bio_singkat` TEXT NULL DEFAULT NULL,
  `urutan` SMALLINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Urutan tampil pada halaman Profil RW',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_pengurus_rt_id` (`rt_id`),
  KEY `idx_pengurus_tingkatan_urutan` (`tingkatan`, `urutan`),
  KEY `idx_pengurus_active` (`is_active`),
  CONSTRAINT `fk_pengurus_rt` FOREIGN KEY (`rt_id`) REFERENCES `rt` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Struktur kepengurusan RW 01 dan koordinator wilayah RT';

-- ----------------------------------------------------------------------------
-- 5. TABEL BERITA (Artikel Berita, Pengumuman, Kerja Bakti, Posyandu, Rapat)
-- ----------------------------------------------------------------------------
CREATE TABLE `berita` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Penulis / operator admin',
  `judul` VARCHAR(200) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `kategori` ENUM('berita', 'pengumuman', 'agenda', 'kerja_bakti', 'posyandu', 'rapat_warga') NOT NULL DEFAULT 'berita',
  `ringkasan` TEXT NULL DEFAULT NULL COMMENT 'Cuplikan singkat untuk kartu beranda & daftar berita',
  `konten` LONGTEXT NOT NULL,
  `gambar` VARCHAR(255) NULL DEFAULT NULL,
  `tanggal_kegiatan` DATETIME NULL DEFAULT NULL COMMENT 'Diisi jika kategori agenda/kerja_bakti/posyandu/rapat_warga',
  `lokasi_kegiatan` VARCHAR(160) NULL DEFAULT NULL,
  `is_pinned` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Prioritas tampil paling atas (pengumuman penting)',
  `status` ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
  `published_at` TIMESTAMP NULL DEFAULT NULL,
  `views_count` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_berita_slug` (`slug`),
  KEY `idx_berita_status_published` (`status`, `published_at`),
  KEY `idx_berita_kategori` (`kategori`),
  KEY `idx_berita_kegiatan` (`tanggal_kegiatan`),
  KEY `idx_berita_pinned` (`is_pinned`),
  CONSTRAINT `fk_berita_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Berita, pengumuman resmi, dan jadwal agenda kegiatan warga RW 01';

-- ----------------------------------------------------------------------------
-- 6. TABEL GALERI (Dokumentasi Foto Kegiatan RW 01)
-- ----------------------------------------------------------------------------
CREATE TABLE `galeri` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `judul` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `kategori` ENUM('gotong_royong', 'posyandu', 'rapat_warga', 'sosial', 'lingkungan', 'lainnya') NOT NULL DEFAULT 'lainnya',
  `deskripsi` TEXT NULL DEFAULT NULL,
  `file_path` VARCHAR(255) NOT NULL COMMENT 'Path gambar di storage/app/public/galeri',
  `tanggal_kegiatan` DATE NULL DEFAULT NULL,
  `lokasi` VARCHAR(150) NULL DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Ditampilkan pada preview galeri di Beranda',
  `is_published` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_galeri_slug` (`slug`),
  KEY `idx_galeri_published_featured` (`is_published`, `is_featured`),
  KEY `idx_galeri_kategori` (`kategori`),
  CONSTRAINT `fk_galeri_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Dokumentasi foto kegiatan masyarakat RW 01';

-- ----------------------------------------------------------------------------
-- 7. TABEL KAS_RW (Transparansi Pemasukan & Pengeluaran Kas RW)
--    Dirancang menjaga privasi warga (sumber bersifat kolektif/non-personal).
-- ----------------------------------------------------------------------------
CREATE TABLE `kas_rw` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL COMMENT 'Bendahara / Admin pencatat transaksi',
  `kode_transaksi` VARCHAR(40) NOT NULL COMMENT 'Contoh: KAS-202612-0001',
  `tanggal_transaksi` DATE NOT NULL,
  `jenis` ENUM('pemasukan', 'pengeluaran') NOT NULL,
  `kategori` VARCHAR(80) NOT NULL COMMENT 'Contoh: Iuran Kolektif RT, Bantuan, Kebersihan, Infrastruktur',
  `sumber_atau_tujuan` VARCHAR(160) NULL DEFAULT NULL COMMENT 'Label kolektif/lembaga tanpa data pribadi warga',
  `uraian` VARCHAR(255) NOT NULL,
  `nominal` DECIMAL(15, 2) UNSIGNED NOT NULL COMMENT 'Presisi akuntansi rupiah tanpa floating-point error',
  `bukti_transaksi` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Path kuitansi/nota untuk audit internal admin',
  `catatan` TEXT NULL DEFAULT NULL,
  `is_verified` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kas_kode` (`kode_transaksi`),
  KEY `idx_kas_tanggal_jenis` (`tanggal_transaksi`, `jenis`),
  KEY `idx_kas_kategori` (`kategori`),
  KEY `idx_kas_verified` (`is_verified`),
  CONSTRAINT `fk_kas_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Buku kas transparan RW 01 untuk grafik dan laporan PDF/Excel';

-- ----------------------------------------------------------------------------
-- 8. TABEL UMKM (Direktori Potensi Ekonomi & Usaha Warga RW 01)
-- ----------------------------------------------------------------------------
CREATE TABLE `umkm` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `rt_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `nama_usaha` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(191) NOT NULL,
  `nama_pemilik` VARCHAR(120) NOT NULL,
  `kategori` ENUM('kuliner', 'jasa', 'fashion', 'kerajinan', 'sembako', 'lainnya') NOT NULL DEFAULT 'lainnya',
  `deskripsi` TEXT NOT NULL,
  `produk_unggulan` VARCHAR(255) NULL DEFAULT NULL,
  `kisaran_harga` VARCHAR(80) NULL DEFAULT NULL,
  `foto` VARCHAR(255) NULL DEFAULT NULL,
  `alamat` VARCHAR(255) NOT NULL,
  `jam_operasional` VARCHAR(120) NULL DEFAULT NULL COMMENT 'Contoh: Senin - Sabtu, 08:00 - 20:00 WIB',
  `whatsapp` VARCHAR(20) NOT NULL COMMENT 'Format internasional tanpa +, misal 6281234567890 untuk tautan wa.me',
  `instagram` VARCHAR(100) NULL DEFAULT NULL,
  `is_featured` TINYINT(1) NOT NULL DEFAULT 0,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_umkm_slug` (`slug`),
  KEY `idx_umkm_rt_id` (`rt_id`),
  KEY `idx_umkm_kategori_active` (`kategori`, `is_active`),
  KEY `idx_umkm_active` (`is_active`),
  CONSTRAINT `fk_umkm_rt` FOREIGN KEY (`rt_id`) REFERENCES `rt` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_umkm_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Direktori produk dan jasa UMKM milik warga RW 01';

-- ----------------------------------------------------------------------------
-- 9. TABEL LAYANAN_SURAT (Pengajuan Surat Pengantar Online & Tracking Status)
-- ----------------------------------------------------------------------------
CREATE TABLE `layanan_surat` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL COMMENT 'Akun warga pendaftar pemohon surat',
  `kode_tracking` VARCHAR(30) NOT NULL COMMENT 'Kode unik pelacakan publik, misal: SRT-20261219-A1B2',
  `rt_id` BIGINT UNSIGNED NOT NULL COMMENT 'RT domisili pemohon untuk otorisasi Ketua RT',
  `jenis_surat` ENUM(
    'pengantar_ktp',
    'pengantar_kk',
    'domisili',
    'sktm',
    'pengantar_nikah',
    'keterangan_usaha',
    'kelahiran',
    'kematian',
    'lainnya'
  ) NOT NULL,
  `nama_pemohon` VARCHAR(120) NOT NULL,
  `nik_pemohon` VARCHAR(255) NOT NULL COMMENT 'Disarankan terenkripsi via Crypt::encryptString (atau 16 digit tervalidasi)',
  `tempat_lahir` VARCHAR(80) NULL DEFAULT NULL,
  `tanggal_lahir` DATE NULL DEFAULT NULL,
  `jenis_kelamin` ENUM('L', 'P') NULL DEFAULT NULL,
  `telepon_pemohon` VARCHAR(20) NOT NULL COMMENT 'Nomor WA aktif untuk notifikasi status',
  `alamat_pemohon` TEXT NOT NULL,
  `keperluan` TEXT NOT NULL,
  `data_tambahan` JSON NULL DEFAULT NULL COMMENT 'Rincian spesifik Surat Pengantar / Keterangan / Kematian',
  `dokumen_pendukung` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Disimpan di private storage (KTP/KK), tidak diakses publik',
  `nomor_surat` VARCHAR(80) NULL DEFAULT NULL COMMENT 'Nomor resmi surat setelah diproses RW',
  `file_surat_hasil` VARCHAR(255) NULL DEFAULT NULL COMMENT 'PDF surat pengantar yang sudah diterbitkan',
  `status` ENUM('pending_rt', 'disetujui_rt', 'diproses_rw', 'selesai', 'ditolak') NOT NULL DEFAULT 'pending_rt',
  `catatan_pemohon` TEXT NULL DEFAULT NULL,
  `catatan_verifikasi` TEXT NULL DEFAULT NULL COMMENT 'Keterangan verifikasi atau alasan penolakan untuk tracking warga',
  `verified_rt_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `verified_rt_at` TIMESTAMP NULL DEFAULT NULL,
  `processed_rw_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `completed_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_surat_kode_tracking` (`kode_tracking`),
  UNIQUE KEY `uq_surat_nomor_surat` (`nomor_surat`),
  KEY `idx_surat_rt_status` (`rt_id`, `status`),
  KEY `idx_surat_status` (`status`),
  KEY `idx_surat_jenis` (`jenis_surat`),
  CONSTRAINT `fk_surat_rt` FOREIGN KEY (`rt_id`) REFERENCES `rt` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_surat_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_surat_verified_rt_by` FOREIGN KEY (`verified_rt_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_surat_processed_rw_by` FOREIGN KEY (`processed_rw_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Pengajuan surat pengantar online berjenjang (RT -> RW) dengan tracking kode';

-- ----------------------------------------------------------------------------
-- 10. TABEL PENGADUAN (Aspirasi & Laporan Lingkungan Warga)
-- ----------------------------------------------------------------------------
CREATE TABLE `pengaduan` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_tiket` VARCHAR(30) NOT NULL COMMENT 'Kode tiket pelacakan aduan, misal: ADU-20261219-X8Y9',
  `rt_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `nama_pelapor` VARCHAR(120) NOT NULL,
  `telepon_pelapor` VARCHAR(20) NULL DEFAULT NULL,
  `email_pelapor` VARCHAR(150) NULL DEFAULT NULL,
  `kategori` ENUM('infrastruktur', 'kebersihan', 'keamanan', 'sosial', 'pelayanan', 'aspirasi', 'lainnya') NOT NULL DEFAULT 'lainnya',
  `judul` VARCHAR(180) NOT NULL,
  `isi_laporan` TEXT NOT NULL,
  `lokasi_kejadian` VARCHAR(200) NULL DEFAULT NULL,
  `foto_bukti` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Foto kondisi lapangan',
  `is_anonim` TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Jika 1, identitas pelapor dirahasiakan pada tampilan publik/rekap',
  `status` ENUM('baru', 'ditinjau', 'diproses', 'selesai', 'ditolak') NOT NULL DEFAULT 'baru',
  `tanggapan_pengurus` TEXT NULL DEFAULT NULL,
  `handled_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `handled_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pengaduan_kode_tiket` (`kode_tiket`),
  KEY `idx_pengaduan_rt_id` (`rt_id`),
  KEY `idx_pengaduan_status` (`status`),
  KEY `idx_pengaduan_kategori` (`kategori`),
  CONSTRAINT `fk_pengaduan_rt` FOREIGN KEY (`rt_id`) REFERENCES `rt` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_pengaduan_handled_by` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Pengaduan masalah lingkungan dan aspirasi warga RW 01';

-- ----------------------------------------------------------------------------
-- 11. TABEL SETTINGS (Konfigurasi Identitas Website, Sambutan, Peta & Kontak)
-- ----------------------------------------------------------------------------
CREATE TABLE `settings` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `group` VARCHAR(50) NOT NULL DEFAULT 'umum' COMMENT 'Kelompok form admin: identitas, sambutan, profil_wilayah, kontak, sosial_media',
  `key` VARCHAR(100) NOT NULL,
  `label` VARCHAR(120) NOT NULL,
  `value` LONGTEXT NULL DEFAULT NULL,
  `type` ENUM('text', 'textarea', 'richtext', 'image', 'url', 'email', 'phone', 'json') NOT NULL DEFAULT 'text',
  `is_public` TINYINT(1) NOT NULL DEFAULT 1 COMMENT 'Menentukan apakah aman dibagikan ke view publik',
  `updated_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_settings_key` (`key`),
  KEY `idx_settings_group` (`group`),
  KEY `idx_settings_public` (`is_public`),
  CONSTRAINT `fk_settings_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Pengaturan dinamis identitas portal, teks sambutan, batas wilayah, maps, dan kontak';

-- ----------------------------------------------------------------------------
-- 12. TABEL KAMUS_USULANS (Master Kamus Usulan Lampiran IA & Lampiran II)
-- ----------------------------------------------------------------------------
CREATE TABLE `kamus_usulans` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenis_usulan` ENUM('musrenbang', 'rtb') NOT NULL,
  `lampiran` VARCHAR(20) NOT NULL,
  `tema_no` VARCHAR(10) NULL DEFAULT NULL,
  `tema_kamus` TEXT NOT NULL,
  `program_strategis_nasional` TEXT NULL DEFAULT NULL,
  `dasabakti` TEXT NULL DEFAULT NULL,
  `no_urut` SMALLINT UNSIGNED NOT NULL,
  `kode_program` VARCHAR(40) NOT NULL,
  `program` TEXT NOT NULL,
  `kode_kegiatan` VARCHAR(40) NOT NULL,
  `kegiatan` TEXT NOT NULL,
  `kode_sub_kegiatan` VARCHAR(40) NOT NULL,
  `sub_kegiatan` TEXT NOT NULL,
  `uraian` TEXT NOT NULL,
  `definisi_ketentuan` LONGTEXT NULL DEFAULT NULL,
  `satuan` VARCHAR(60) NOT NULL,
  `harga_satuan` DECIMAL(15, 2) NOT NULL,
  `perangkat_daerah` VARCHAR(180) NOT NULL,
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kamus_jenis_no` (`jenis_usulan`, `no_urut`),
  KEY `idx_kamus_jenis_pd` (`jenis_usulan`, `perangkat_daerah`),
  KEY `idx_kamus_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Kamus usulan Musrenbang (Lampiran IA) dan RT Berkelas (Lampiran II)';

-- ----------------------------------------------------------------------------
-- 13. TABEL USULANS (Entrian Usulan Musrenbang Form 2.3 & RT Berkelas Form 1.3)
-- ----------------------------------------------------------------------------
CREATE TABLE `usulans` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_usulan` VARCHAR(35) NOT NULL,
  `user_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `rt_id` BIGINT UNSIGNED NULL DEFAULT NULL,
  `kamus_usulan_id` BIGINT UNSIGNED NOT NULL,
  `jenis_usulan` ENUM('musrenbang', 'rtb') NOT NULL,
  `tahun_usulan` SMALLINT UNSIGNED NOT NULL DEFAULT 2028,
  `prioritas` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `perangkat_daerah` VARCHAR(180) NOT NULL,
  `uraian_usulan` TEXT NOT NULL,
  `satuan` VARCHAR(60) NOT NULL,
  `harga_satuan` DECIMAL(15, 2) NOT NULL,
  `volume` DECIMAL(12, 2) NOT NULL,
  `subtotal_biaya` DECIMAL(18, 2) NOT NULL,
  `permasalahan` TEXT NOT NULL,
  `kelompok_sasaran` VARCHAR(180) NOT NULL,
  `alamat_lokasi` VARCHAR(255) NOT NULL,
  `keterangan` TEXT NULL DEFAULT NULL,
  `lampiran_foto` VARCHAR(255) NULL DEFAULT NULL,
  `status` ENUM('diajukan', 'disetujui_rw', 'prioritas_musrenbang', 'ditolak') NOT NULL DEFAULT 'diajukan',
  `catatan_admin` TEXT NULL DEFAULT NULL,
  `verified_by` BIGINT UNSIGNED NULL DEFAULT NULL,
  `verified_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_usulans_kode` (`kode_usulan`),
  KEY `idx_usulans_jenis_rt_status` (`jenis_usulan`, `rt_id`, `status`),
  KEY `idx_usulans_jenis_prioritas` (`jenis_usulan`, `prioritas`),
  CONSTRAINT `fk_usulans_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_usulans_rt` FOREIGN KEY (`rt_id`) REFERENCES `rt` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_usulans_kamus` FOREIGN KEY (`kamus_usulan_id`) REFERENCES `kamus_usulans` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_usulans_verifier` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
  COMMENT='Usulan kegiatan Musrenbang dan RT Berkelas RW 01';
