# Tahap 1 — Arsitektur Sistem, Struktur Folder, dan Skema Database Portal RW 01

## 1. Pilihan Tech Stack & Justifikasi Arsitektur

| Lapisan | Teknologi Terpilih | Alasan Pemilihan |
| :--- | :--- | :--- |
| **Backend Framework** | **Laravel 11 (PHP 8.3)** | Mendukung PHP 8.3 secara native, proteksi CSRF otomatis, *FormRequest* untuk validasi ketat, Bcrypt hashing bawaan (`Hash::make`), Middleware + Policy untuk RBAC multi-level, Eloquent ORM untuk relasi antar tabel & agregasi kas/statistik, serta ekosistem ekspor PDF (`barryvdh/laravel-dompdf`) dan Excel (`maatwebsite/excel`). |
| **Frontend & UI** | **Blade + Bootstrap 5.3 + Bootstrap Icons** | Pendekatan *mobile-first* yang cepat, ringan, konsisten di desktop maupun ponsel, serta mudah dikustomisasi dengan CSS Custom Properties (`#0F766E` Hijau Zamrud, `#1E3A8A` Biru Navy, `#F8FAFC` Putih Bersih) dan tipografi *Plus Jakarta Sans* / *Inter*. |
| **Database** | **MySQL 8.0 / MariaDB 10.6+ (InnoDB)** | Mendukung relasi *foreign key* yang ketat, tipe data `DECIMAL(15,2)` untuk presisi akuntansi Kas RW, serta pengindeksan optimal untuk pencarian berita, tracking surat, dan laporan keuangan bulanan/tahunan. |
| **Visualisasi Grafik** | **Chart.js (via CDN / Vite)** | Ringan dan responsif untuk menampilkan grafik ringkasan Pemasukan vs Pengeluaran Kas RW per bulan di halaman Transparansi Keuangan dan Dashboard Admin. |
| **Keamanan Data** | **RBAC + Private Storage + Enkripsi NIK** | Berkas KTP/KK pengajuan surat disimpan di disk non-publik (`storage/app/private/surat`) dan hanya bisa diunduh oleh Admin RW / Ketua RT yang berwenang. NIK pemohon dapat dienkripsi melalui Laravel Crypt cast dan disamarkan saat ditampilkan di halaman tracking publik. |

---

## 2. Identitas Desain (Design System Tokens)

```css
:root {
  --rw-primary: #0F766E;       /* Hijau Zamrud — identitas lingkungan asri & terpercaya */
  --rw-primary-hover: #0D5E57;
  --rw-primary-soft: #CCFBF1;
  --rw-secondary: #1E3A8A;     /* Biru Navy — aksen profesional & tata kelola resmi */
  --rw-bg-body: #F8FAFC;       /* Putih bersih keabu-abuan (Slate 50) */
  --rw-surface: #FFFFFF;       /* Kartu / panel konten */
  --rw-text-main: #0F172A;     /* Slate 900 */
  --rw-text-muted: #475569;    /* Slate 600 */
  --rw-border: #E2E8F0;        /* Slate 200 */
  --rw-font-sans: 'Plus Jakarta Sans', 'Inter', system-ui, sans-serif;
}
```

---

## 3. Matriks Kontrol Akses Berbasis Peran (RBAC)

| Modul / Fitur | Publik (Warga) | Ketua RT (`ketua_rt`) | Pengurus / Bendahara (`pengurus`) | Super Admin (`super_admin`) |
| :--- | :---: | :---: | :---: | :---: |
| Beranda, Profil, Berita, Galeri, UMKM, Kontak | Baca | Baca | Baca | Baca |
| Transparansi Keuangan (Ringkasan & PDF) | Baca & Unduh | Baca & Unduh | Baca & Unduh | Baca & Unduh |
| Ajukan Surat & Lacak Status (`kode_tracking`) | Ya | Ya | Ya | Ya |
| Kirim Pengaduan / Aspirasi Warga | Ya | Ya | Ya | Ya |
| Dashboard Analitik Admin | - | Terbatas (RT sendiri) | Ya | Penuh |
| Verifikasi / Setujui Pengajuan Surat | - | **Hanya RT masing-masing** | Proses lanjut RW | Penuh (RT & RW) |
| CRUD Berita, Agenda & Galeri | - | - | Ya | Ya |
| CRUD Kas RW & Ekspor Laporan Keuangan | - | - | Ya | Ya |
| CRUD UMKM, Pengurus & Tindak Lanjut Aduan | - | Lihat aduan RT | Ya | Ya |
| Manajemen User, Data RT & Settings Website | - | - | - | **Eksklusif** |

---

## 4. Rancangan Struktur Folder Proyek (Laravel 11 Modular)

```text
webrwsatu/
├── app/
│   ├── Enums/                          # Enum status surat, kategori berita, jenis kas, kategori pengaduan
│   │   ├── JenisKas.php
│   │   ├── KategoriBerita.php
│   │   ├── StatusPengaduan.php
│   │   └── StatusSurat.php
│   ├── Exports/                        # Class ekspor Excel (Maatwebsite/Excel)
│   │   ├── KasRwExport.php
│   │   └── RekapSuratExport.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   └── LoginController.php
│   │   │   ├── Public/                 # Controller halaman publik (Frontend)
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── ProfilController.php
│   │   │   │   ├── BeritaController.php
│   │   │   │   ├── KeuanganController.php
│   │   │   │   ├── UmkmController.php
│   │   │   │   ├── LayananSuratController.php
│   │   │   │   ├── PengaduanController.php
│   │   │   │   └── KontakController.php
│   │   │   └── Admin/                  # Controller panel admin (Backend)
│   │   │       ├── DashboardController.php
│   │   │       ├── BeritaController.php
│   │   │       ├── GaleriController.php
│   │   │       ├── PengurusController.php
│   │   │       ├── RtController.php
│   │   │       ├── KasRwController.php
│   │   │       ├── UmkmController.php
│   │   │       ├── LayananSuratController.php
│   │   │       ├── PengaduanController.php
│   │   │       ├── UserController.php
│   │   │       └── SettingController.php
│   │   ├── Middleware/
│   │   │   └── CheckRole.php           # Middleware RBAC berdasarkan slug role
│   │   └── Requests/                   # FormRequest validasi input ketat + upload file
│   │       ├── Public/
│   │       │   ├── StorePengajuanSuratRequest.php
│   │       │   └── StorePengaduanRequest.php
│   │       └── Admin/
│   │           ├── BeritaRequest.php
│   │           ├── KasRwRequest.php
│   │           ├── VerifikasiSuratRequest.php
│   │           └── SettingRequest.php
│   ├── Models/                         # Eloquent Models & Relasi
│   │   ├── Role.php
│   │   ├── Rt.php
│   │   ├── User.php
│   │   ├── Pengurus.php
│   │   ├── Berita.php
│   │   ├── Galeri.php
│   │   ├── KasRw.php
│   │   ├── Umkm.php
│   │   ├── LayananSurat.php
│   │   ├── Pengaduan.php
│   │   └── Setting.php
│   ├── Policies/                       # Otorisasi granular (misal Ketua RT hanya RT sendiri)
│   │   └── LayananSuratPolicy.php
│   └── Services/                       # Business logic terpisah dari Controller
│       ├── KasRwService.php            # Hitung saldo berjalan & grafik bulanan
│       ├── KodeGeneratorService.php    # Generator kode tracking surat, tiket aduan, & transaksi kas
│       └── SettingService.php          # Cache pengaturan identitas RW
├── bootstrap/
├── config/
├── database/
│   ├── migrations/                     # 11 file migrasi terurut berdasarkan dependensi FK
│   ├── seeders/                        # Tahap 2: RoleSeeder, RtSeeder, UserSeeder, SettingSeeder, dll.
│   └── sql/
│       └── 001_schema_rw01.sql         # DDL SQL murni siap impor ke phpMyAdmin / MySQL CLI
├── docs/
│   └── 01_arsitektur_dan_erd.md        # Dokumentasi Tahap 1
├── public/
│   ├── assets/
│   │   ├── css/rw01-theme.css
│   │   ├── js/rw01-app.js
│   │   └── images/
│   └── storage -> ../storage/app/public
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php           # Master Layout Publik (Navbar, Header, Footer)
│       │   └── admin.blade.php         # Master Layout Panel Admin (Sidebar, Topbar)
│       ├── components/                 # Komponen UI modular (card berita, stat counter, badge status)
│       ├── public/                     # View halaman publik (home, profil, berita, keuangan, umkm, layanan, kontak)
│       ├── admin/                      # View panel admin (auth, dashboard, crud modules)
│       └── exports/                    # Template Blade untuk ekspor PDF (kas & rekap surat)
├── routes/
│   ├── web.php                         # Rute halaman publik
│   └── admin.php                       # Rute terproteksi auth + RBAC prefix /admin
└── storage/
    └── app/
        ├── public/                     # Gambar berita, galeri, foto pengurus, logo, UMKM
        └── private/                    # Dokumen sensitif pengajuan surat (KTP/KK warga)
```

---

## 5. Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    ROLES ||--o{ USERS : "memiliki"
    RT ||--o{ USERS : "menaungi ketua_rt"
    RT ||--o{ PENGURUS : "terdaftar di"
    RT ||--o{ UMKM : "berlokasi di"
    RT ||--o{ LAYANAN_SURAT : "asal domisili"
    RT ||--o{ PENGADUAN : "lokasi laporan"

    USERS ||--o{ BERITA : "menulis"
    USERS ||--o{ GALERI : "mengunggah"
    USERS ||--o{ KAS_RW : "mencatat"
    USERS ||--o{ UMKM : "mendaftarkan"
    USERS ||--o{ LAYANAN_SURAT : "memverifikasi"
    USERS ||--o{ PENGADUAN : "menindaklanjuti"
    USERS ||--o{ SETTINGS : "memperbarui"

    ROLES {
        bigint id PK
        varchar name
        varchar slug UK
        varchar description
        json permissions
    }

    RT {
        bigint id PK
        varchar nomor_rt UK
        varchar nama_rt
        varchar ketua_rt_nama
        varchar ketua_rt_telepon
        int jumlah_kk
        int jumlah_jiwa
        boolean is_active
    }

    USERS {
        bigint id PK
        bigint role_id FK
        bigint rt_id FK
        varchar name
        varchar username UK
        varchar email UK
        varchar password
        boolean is_active
    }

    PENGURUS {
        bigint id PK
        bigint rt_id FK
        varchar nama
        varchar jabatan
        enum tingkatan
        varchar periode
        varchar foto
        smallint urutan
        boolean is_active
    }

    BERITA {
        bigint id PK
        bigint user_id FK
        varchar judul
        varchar slug UK
        enum kategori
        text ringkasan
        longtext konten
        datetime tanggal_kegiatan
        enum status
        timestamp published_at
    }

    GALERI {
        bigint id PK
        bigint user_id FK
        varchar judul
        varchar slug UK
        enum kategori
        varchar file_path
        date tanggal_kegiatan
        boolean is_featured
        boolean is_published
    }

    KAS_RW {
        bigint id PK
        bigint user_id FK
        varchar kode_transaksi UK
        date tanggal_transaksi
        enum jenis
        varchar kategori
        varchar sumber_atau_tujuan
        varchar uraian
        decimal nominal
    }

    UMKM {
        bigint id PK
        bigint rt_id FK
        bigint user_id FK
        varchar nama_usaha
        varchar slug UK
        varchar nama_pemilik
        enum kategori
        varchar jam_operasional
        varchar whatsapp
        boolean is_active
    }

    LAYANAN_SURAT {
        bigint id PK
        varchar kode_tracking UK
        bigint rt_id FK
        enum jenis_surat
        varchar nama_pemohon
        varchar nik_pemohon
        varchar dokumen_pendukung
        varchar nomor_surat UK
        enum status
        bigint verified_rt_by FK
        bigint processed_rw_by FK
    }

    PENGADUAN {
        bigint id PK
        varchar kode_tiket UK
        bigint rt_id FK
        varchar nama_pelapor
        enum kategori
        varchar judul
        text isi_laporan
        varchar foto_bukti
        enum status
        bigint handled_by FK
    }

    SETTINGS {
        bigint id PK
        varchar group
        varchar key UK
        varchar label
        longtext value
        enum type
        boolean is_public
        bigint updated_by FK
    }
```

---

## 6. Catatan Desain Penting pada Skema Database

1. **Privasi Transparansi Keuangan & Statistik Warga:**
   - Tabel `rt` menyimpan agregat `jumlah_kk` dan `jumlah_jiwa` per RT agar *Live Counter* di Beranda ditarik langsung dari database tanpa mengekspos data kependudukan personal (NIK/KK individu).
   - Tabel `kas_rw` memakai `DECIMAL(15,2) UNSIGNED` agar perhitungan saldo bebas dari kesalahan pembulatan *floating point*, serta kolom `sumber_atau_tujuan` bersifat deskriptif kolektif/institusional (tanpa nama pribadi penyumbang bila sensitif).
2. **Alur Verifikasi Surat Berjenjang (`layanan_surat`):**
   - `status` berjenjang: `pending_rt` -> `disetujui_rt` -> `diproses_rw` -> `selesai` (atau `ditolak`).
   - Kolom `rt_id` menjadi kunci isolasi agar **Ketua RT** hanya dapat melihat dan memverifikasi pengajuan dari warga di `rt_id` yang sama dengan `users.rt_id` miliknya.
   - `nik_pemohon` bertipe `VARCHAR(255)` sehingga mendukung penyimpanan terenkripsi (`Crypt::encryptString`) di Laravel, sementara publik melacak progres hanya via `kode_tracking`.
3. **Soft Deletes pada Data Operasional:**
   - Tabel `berita`, `kas_rw`, `umkm`, `layanan_surat`, dan `pengaduan` dilengkapi `deleted_at` untuk mencegah hilangnya riwayat audit apabila terjadi penghapusan tidak sengaja oleh operator.
