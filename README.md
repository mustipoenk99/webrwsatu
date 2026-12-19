# Portal Resmi RW 01 — Website Profil, Layanan Warga & Transparansi Keuangan

Platform web *mobile-first* berbasis **Laravel 13 (PHP 8.3)**, **Bootstrap 5.3**, **Barryvdh DomPDF**, dan **MySQL/MariaDB** untuk tata kelola digital RW 01 yang transparan, aman, dan ramah warga.

## Status Kesiapan
- Dependensi Laravel (`vendor/` & `barryvdh/laravel-dompdf`) sudah terpasang.
- File konfigurasi `.env` terhubung ke database MySQL `db_portal_rw01`.
- Seluruh 11 tabel domain beserta data awal (`RoleSeeder`, `RtSeeder`, `UserSeeder`, `SettingSeeder`, `DemoContentSeeder`) sudah dimigrasikan ke `db_portal_rw01`.
- Tautan `public/storage -> storage/app/public` dan `.htaccess` root XAMPP sudah aktif.

## Cara Menjalankan di Komputer Lokal (XAMPP)

1. **Via Apache XAMPP (Pastikan Apache & MySQL aktif di XAMPP Control Panel):**
   - Portal Publik: `http://localhost/webrwsatu` atau `http://localhost/webrwsatu/public`
   - Login Panel Admin: `http://localhost/webrwsatu/login`
2. **Atau via Artisan Development Server:**
   ```powershell
   php artisan serve
   ```
   Lalu buka `http://127.0.0.1:8000` (dan `http://127.0.0.1:8000/login` untuk Panel Admin).

## Akun Contoh (Data Seeder)
Password default seluruh akun contoh: `PasswordRW01!` *(wajib diganti di lingkungan produksi)*.

| Peran | Email | Wilayah |
| :--- | :--- | :--- |
| Super Admin RW | `admin@rw01.id` | Seluruh RW 01 |
| Pengurus / Bendahara | `bendahara@rw01.id` | Seluruh RW 01 |
| Ketua RT 01 | `rt01@rw01.id` | RT 01 / RW 01 |
| Ketua RT 02 | `rt02@rw01.id` | RT 02 / RW 01 |

## Fitur Utama

### Halaman Publik (Frontend)
1. **Beranda (`/`):** *Hero Section* dengan CTA cepat, *Live Counter* statistik (Jumlah RT, Total KK, Total Jiwa, UMKM aktif) langsung dari database, Sambutan Ketua RW, 4 Pengumuman/Berita terbaru, Agenda Mendatang, Galeri Kegiatan (dengan lightbox), dan Highlight UMKM.
2. **Profil RW (`/profil-rw`):** Sejarah, Visi & Misi, Struktur Pengurus RW 01, daftar Ketua RT, batas wilayah, dan embed Google Maps.
3. **Berita & Agenda (`/berita`):** Daftar artikel, jadwal kerja bakti, posyandu, dan rapat warga dengan filter kategori & pencarian.
4. **Transparansi Keuangan (`/transparansi-keuangan`):** Grafik arus kas 6 bulan (`Chart.js`), ringkasan pemasukan/pengeluaran, filter bulan/tahun, dan unduhan laporan PDF (`/transparansi-keuangan/pdf`) tanpa membuka data pribadi warga.
5. **Potensi & UMKM Warga (`/umkm-warga`):** Direktori usaha warga beserta kategori, jam operasional, dan tautan WhatsApp langsung.
6. **Layanan & Pengaduan (`/layanan-pengaduan`):** Pengajuan surat pengantar online (dengan enkripsi NIK & unggahan KTP/KK ke *private storage*), pelacakan status via `kode_tracking`, serta pelaporan aspirasi/pengaduan via `kode_tiket`.
7. **Kontak (`/kontak`):** Alamat sekretariat, jam operasional, WhatsApp layanan, email resmi, media sosial, dan peta lokasi.

### Panel Admin Multi-Level (`/login` -> `/admin/dashboard`)
- **Super Admin (`super_admin`):** Akses penuh seluruh modul termasuk manajemen RT, manajemen user/role, dan pengaturan identitas website.
- **Pengurus / Bendahara (`pengurus`):** Mengelola berita/agenda, galeri, UMKM, pengurus, kas RW (termasuk ekspor Excel CSV & PDF), pengaduan, serta memproses surat tingkat RW.
- **Ketua RT (`ketua_rt`):** Dashboard & daftar pengajuan surat terisolasi per `rt_id` untuk verifikasi/persetujuan surat pengantar warga di RT masing-masing.

## Pengujian Otomatis
```powershell
php artisan test
```
