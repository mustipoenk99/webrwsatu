-- ============================================================================
-- PORTAL RESMI RW 01 - DATA AWAL (SEED SQL TAHAP 2)
-- File    : database/sql/002_seed_rw01.sql
-- Catatan : Password seluruh akun contoh adalah "PasswordRW01!"
--           Hash Bcrypt di bawah dibuat dengan PHP 8.3 password_hash().
-- ============================================================================

USE `db_portal_rw01`;

-- 1. SEED ROLES
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `permissions`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin (Admin RW)', 'super_admin', 'Akses penuh ke seluruh modul portal, manajemen user/RT, dan pengaturan website.', '["dashboard.view","berita.*","galeri.*","pengurus.*","rt.*","kas_rw.*","umkm.*","layanan_surat.*","pengaduan.*","users.*","settings.*"]', NOW(), NOW()),
(2, 'Pengurus / Bendahara', 'pengurus', 'Mengelola berita/agenda, galeri, UMKM, tindak lanjut aduan, kas RW, dan proses surat tingkat RW.', '["dashboard.view","berita.*","galeri.*","kas_rw.*","umkm.*","layanan_surat.process_rw","pengaduan.*"]', NOW(), NOW()),
(3, 'Ketua RT', 'ketua_rt', 'Memverifikasi dan menyetujui pengajuan surat pengantar warga di wilayah RT masing-masing.', '["dashboard.view","layanan_surat.verify_rt","pengaduan.view_rt"]', NOW(), NOW()),
(4, 'Warga RW 01', 'warga', 'Warga terdaftar yang dapat mengentri pengajuan surat online, memantau status, dan mencetak surat selesai.', '["layanan_surat.create_own","layanan_surat.print_own"]', NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `description` = VALUES(`description`), `permissions` = VALUES(`permissions`);

-- 2. SEED DAFTAR RT (RT 01 - RT 05)
INSERT INTO `rt` (`id`, `nomor_rt`, `nama_rt`, `ketua_rt_nama`, `ketua_rt_telepon`, `alamat_sekretariat`, `jumlah_kk`, `jumlah_jiwa`, `jumlah_laki`, `jumlah_perempuan`, `is_active`, `created_at`, `updated_at`) VALUES
(1, '01', 'RT 01 / RW 01', 'Budi Santoso', '6281211110001', 'Jl. Melati No. 12, Blok A', 68, 234, 115, 119, 1, NOW(), NOW()),
(2, '02', 'RT 02 / RW 01', 'Hendra Wijaya', '6281211110002', 'Jl. Melati No. 28, Blok B', 74, 256, 130, 126, 1, NOW(), NOW()),
(3, '03', 'RT 03 / RW 01', 'Siti Aminah', '6281211110003', 'Jl. Kenanga No. 05, Blok C', 62, 210, 102, 108, 1, NOW(), NOW()),
(4, '04', 'RT 04 / RW 01', 'Agus Priyanto', '6281211110004', 'Jl. Mawar No. 19, Blok D', 81, 289, 146, 143, 1, NOW(), NOW()),
(5, '05', 'RT 05 / RW 01', 'Dedi Kurniawan', '6281211110005', 'Jl. Anggrek No. 07, Blok E', 59, 198, 97, 101, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `ketua_rt_nama` = VALUES(`ketua_rt_nama`), `jumlah_kk` = VALUES(`jumlah_kk`), `jumlah_jiwa` = VALUES(`jumlah_jiwa`);

-- 3. SEED AKUN ADMIN CONTOH (Password: PasswordRW01!)
INSERT INTO `users` (`id`, `role_id`, `rt_id`, `name`, `username`, `email`, `email_verified_at`, `password`, `phone`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, NULL, 'Admin Sekretariat RW 01', 'adminrw01', 'admin@rw01.id', NOW(), '$2y$10$QCks6pQhQULih0Kr5.X9qOERj9yBQIzu2kjmbvMHD4O3CkQ/4oYc.', '6281234567890', 1, NOW(), NOW()),
(2, 2, NULL, 'Rina Marlina (Bendahara RW)', 'bendahararw01', 'bendahara@rw01.id', NOW(), '$2y$10$QCks6pQhQULih0Kr5.X9qOERj9yBQIzu2kjmbvMHD4O3CkQ/4oYc.', '6281234567891', 1, NOW(), NOW()),
(3, 3, 1, 'Budi Santoso (Ketua RT 01)', 'ketuart01', 'rt01@rw01.id', NOW(), '$2y$10$QCks6pQhQULih0Kr5.X9qOERj9yBQIzu2kjmbvMHD4O3CkQ/4oYc.', '6281211110001', 1, NOW(), NOW()),
(4, 3, 2, 'Hendra Wijaya (Ketua RT 02)', 'ketuart02', 'rt02@rw01.id', NOW(), '$2y$10$QCks6pQhQULih0Kr5.X9qOERj9yBQIzu2kjmbvMHD4O3CkQ/4oYc.', '6281211110002', 1, NOW(), NOW()),
(5, 4, 1, 'Andi Pratama (Warga RT 01)', 'wargart01', 'warga@rw01.id', NOW(), '$2y$10$QCks6pQhQULih0Kr5.X9qOERj9yBQIzu2kjmbvMHD4O3CkQ/4oYc.', '6285210001001', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`), `role_id` = VALUES(`role_id`), `rt_id` = VALUES(`rt_id`);

-- 4. SEED SETTINGS WEBSITE
INSERT INTO `settings` (`group`, `key`, `label`, `value`, `type`, `is_public`, `updated_by`, `created_at`, `updated_at`) VALUES
('identitas', 'site_name', 'Nama Platform', 'Portal Resmi RW 01', 'text', 1, 1, NOW(), NOW()),
('identitas', 'wilayah_label', 'Kelurahan / Kota', 'Kelurahan Pandanwangi', 'text', 1, 1, NOW(), NOW()),
('identitas', 'tagline', 'Slogan / Tagline RW', 'Transparan, Guyub, Asri, dan Melayani Warga Sepenuh Hati', 'text', 1, 1, NOW(), NOW()),
('identitas', 'hero_title', 'Judul Utama Hero Beranda', 'Membangun Lingkungan RW 01 yang Aman, Asri, dan Transparan', 'text', 1, 1, NOW(), NOW()),
('identitas', 'hero_subtitle', 'Subjudul Hero Beranda', 'Akses layanan administrasi surat pengantar, laporan keuangan kas RW, potensi UMKM warga, serta informasi kegiatan lingkungan secara cepat dan mudah.', 'textarea', 1, 1, NOW(), NOW()),
('sambutan', 'ketua_rw_nama', 'Nama Ketua RW 01', 'H. Ahmad Subagyo, S.Sos.', 'text', 1, 1, NOW(), NOW()),
('sambutan', 'ketua_rw_jabatan', 'Keterangan Periode Jabatan', 'Ketua RW 01 Periode 2024 - 2029', 'text', 1, 1, NOW(), NOW()),
('sambutan', 'ketua_rw_slides', 'Slide Foto Ketua RW 01', '[{"path":"assets/images/ketua-rw-placeholder.svg","caption":"Potret Resmi Ketua RW 01"},{"path":"assets/images/ketua-rw-slide-2.svg","caption":"Meninjau Kerja Bakti & Lingkungan Asri"},{"path":"assets/images/ketua-rw-slide-3.svg","caption":"Musyawarah & Pelayanan Warga RW 01"}]', 'json', 1, 1, NOW(), NOW()),
('sambutan', 'sambutan_judul', 'Salam Pembuka Sambutan', 'Assalamu’alaikum Warahmatullahi Wabarakatuh & Salam Sejahtera', 'text', 1, 1, NOW(), NOW()),
('sambutan', 'sambutan_teks', 'Isi Sambutan Ketua RW', 'Selamat datang di Portal Informasi Resmi RW 01. Kehadiran platform digital ini merupakan wujud komitmen kami dalam menghadirkan pelayanan administrasi yang lebih cepat, pengelolaan kas RW yang transparan, serta wadah promosi bagi UMKM warga.', 'textarea', 1, 1, NOW(), NOW()),
('profil_wilayah', 'google_maps_embed', 'URL Embed / Koordinat Google Maps', 'https://www.google.com/maps?q=-7.9468995,112.6485981&hl=id&z=16&output=embed', 'url', 1, 1, NOW(), NOW()),
('profil_wilayah', 'google_maps_url', 'Tautan Buka Lokasi Google Maps', 'https://www.google.com/maps/@-7.9468995,112.6485981,15.75z/data=!4m3!11m2!2s0fKEJVYwTIq_N8hWG-mvJw!3e3?entry=ttu&g_ep=EgoyMDI2MTIxNi4wIKXMDSoASAFQAw%3D%3D', 'url', 1, 1, NOW(), NOW()),
('kontak', 'alamat_sekretariat', 'Alamat Sekretariat RW 01', 'Balai RW 01, Kel. Pandanwangi', 'textarea', 1, 1, NOW(), NOW()),
('kontak', 'jam_operasional', 'Jam Operasional Layanan', 'Senin – Sabtu, 08.00 – 16.00 WIB (Pelayanan Online 24 Jam)', 'text', 1, 1, NOW(), NOW()),
('kontak', 'whatsapp_layanan', 'Nomor WhatsApp Layanan', '6281234567890', 'phone', 1, 1, NOW(), NOW()),
('kontak', 'email_resmi', 'Email Resmi RW 01', 'sekretariat@rw01pandanwangi.or.id', 'email', 1, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE `value` = VALUES(`value`), `updated_at` = NOW();
