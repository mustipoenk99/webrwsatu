<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\Galeri;
use App\Models\KamusUsulan;
use App\Models\KasRw;
use App\Models\LayananSurat;
use App\Models\Pengaduan;
use App\Models\Pengurus;
use App\Models\Rt;
use App\Models\Umkm;
use App\Models\User;
use App\Models\Usulan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Crypt;

class DemoContentSeeder extends Seeder
{
    /**
     * Seed contoh konten awal agar Beranda dan Panel Admin langsung siap diuji.
     */
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@rw01.id')->firstOrFail();
        $bendahara = User::query()->where('email', 'bendahara@rw01.id')->first() ?? $admin;
        $rt01 = Rt::query()->where('nomor_rt', '01')->firstOrFail();
        $rt02 = Rt::query()->where('nomor_rt', '02')->firstOrFail();
        $rt03 = Rt::query()->where('nomor_rt', '03')->first() ?? $rt01;

        // 1. Struktur Pengurus RW 01
        $pengurusList = [
            ['nama' => 'H. Ahmad Subagyo, S.Sos.', 'jabatan' => 'Ketua RW 01', 'tingkatan' => 'rw', 'urutan' => 1, 'rt_id' => null],
            ['nama' => 'Drs. Bambang Hermawan', 'jabatan' => 'Wakil Ketua RW 01', 'tingkatan' => 'rw', 'urutan' => 2, 'rt_id' => null],
            ['nama' => 'Ratna Dewi Lestari, S.E.', 'jabatan' => 'Sekretaris RW', 'tingkatan' => 'rw', 'urutan' => 3, 'rt_id' => null],
            ['nama' => 'Rina Marlina', 'jabatan' => 'Bendahara RW', 'tingkatan' => 'rw', 'urutan' => 4, 'rt_id' => null],
            ['nama' => 'H. Suryadi', 'jabatan' => 'Seksi Keamanan & Ketertiban', 'tingkatan' => 'seksi', 'urutan' => 5, 'rt_id' => null],
            ['nama' => 'dr. Nita Kurniasih', 'jabatan' => 'Seksi Kesehatan & Posyandu', 'tingkatan' => 'seksi', 'urutan' => 6, 'rt_id' => null],
            ['nama' => 'Budi Santoso', 'jabatan' => 'Ketua RT 01', 'tingkatan' => 'rt', 'urutan' => 7, 'rt_id' => $rt01->id],
            ['nama' => 'Hendra Wijaya', 'jabatan' => 'Ketua RT 02', 'tingkatan' => 'rt', 'urutan' => 8, 'rt_id' => $rt02->id],
        ];

        foreach ($pengurusList as $p) {
            Pengurus::query()->updateOrCreate(
                ['nama' => $p['nama'], 'jabatan' => $p['jabatan']],
                array_merge($p, ['periode' => '2024 - 2029', 'is_active' => true])
            );
        }

        // 1b. Mantan Ketua RW 01 yang Pernah Menjabat (untuk Slider Jejak Pengabdian)
        $mantanKetuaList = [
            [
                'nama' => 'H. Sutrisno Hadi, S.H.',
                'jabatan' => 'Ketua RW 01',
                'tingkatan' => 'mantan_ketua',
                'periode' => '2019 - 2024',
                'foto' => 'assets/images/mantan-ketua-1.svg',
                'bio_singkat' => 'Penggagas digitalisasi data warga, peremajaan Balai RW 01, dan program kampung tangguh.',
                'urutan' => 1,
            ],
            [
                'nama' => 'Ir. Hendro Pranoto',
                'jabatan' => 'Ketua RW 01',
                'tingkatan' => 'mantan_ketua',
                'periode' => '2014 - 2019',
                'foto' => 'assets/images/mantan-ketua-2.svg',
                'bio_singkat' => 'Pelopor perbaikan drainase terpadu, taman biopori, dan penerangan jalan lingkungan.',
                'urutan' => 2,
            ],
            [
                'nama' => 'Drs. M. Yusuf Arifin',
                'jabatan' => 'Ketua RW 01',
                'tingkatan' => 'mantan_ketua',
                'periode' => '2009 - 2014',
                'foto' => 'assets/images/mantan-ketua-3.svg',
                'bio_singkat' => 'Inisiator pembentukan kader Posyandu Melati serta koperasi simpan pinjam warga.',
                'urutan' => 3,
            ],
            [
                'nama' => 'H. Soekarno Wijaya (Alm.)',
                'jabatan' => 'Ketua RW 01',
                'tingkatan' => 'mantan_ketua',
                'periode' => '2004 - 2009',
                'foto' => 'assets/images/mantan-ketua-4.svg',
                'bio_singkat' => 'Perintis pembangunan balai warga dan sistem ronda siskamling terpadu di RW 01.',
                'urutan' => 4,
            ],
        ];

        foreach ($mantanKetuaList as $m) {
            Pengurus::query()->updateOrCreate(
                ['nama' => $m['nama'], 'tingkatan' => 'mantan_ketua'],
                array_merge($m, ['rt_id' => null, 'is_active' => true])
            );
        }

        // 2. Berita & Agenda Terbaru
        $beritaList = [
            [
                'judul' => 'Peluncuran Layanan Surat Pengantar Online RW 01',
                'slug' => 'peluncuran-layanan-surat-pengantar-online-rw-01',
                'kategori' => 'pengumuman',
                'ringkasan' => 'Kini warga RW 01 dapat mengajukan surat pengantar KTP, KK, dan domisili secara online dan memantau statusnya real-time.',
                'konten' => "Pengurus RW 01 resmi meluncurkan portal layanan administrasi warga berbasis web.\n\nMelalui fitur Layanan Surat Online, warga cukup mengisi formulir pengajuan, mengunggah dokumen pendukung, dan mencatat kode tracking untuk memantau proses verifikasi Ketua RT hingga penerbitan surat oleh Pengurus RW.",
                'tanggal_kegiatan' => null,
                'lokasi_kegiatan' => 'Sekretariat RW 01',
                'is_pinned' => true,
                'status' => 'published',
                'published_at' => now()->subDays(1),
            ],
            [
                'judul' => 'Kerja Bakti Serentak & Pembersihan Saluran Drainase',
                'slug' => 'kerja-bakti-serentak-pembersihan-saluran-drainase',
                'kategori' => 'kerja_bakti',
                'ringkasan' => 'Mengajak seluruh warga RT 01–RT 05 bergotong royong membersihkan saluran air menjelang puncak musim hujan.',
                'konten' => "Dalam rangka menjaga kebersihan lingkungan serta mencegah genangan air, seluruh warga RW 01 diundang mengikuti kerja bakti bersama.\n\nMohon membawa peralatan kebersihan masing-masing. Konsumsi pagi disediakan secara swadaya di Balai Warga RW 01.",
                'tanggal_kegiatan' => now()->addDays(3)->setTime(7, 0),
                'lokasi_kegiatan' => 'Area Jalan Melati & Balai Warga RW 01',
                'is_pinned' => false,
                'status' => 'published',
                'published_at' => now()->subDays(2),
            ],
            [
                'judul' => 'Jadwal Posyandu Balita, Imunisasi, dan Cek Kesehatan Lansia',
                'slug' => 'jadwal-posyandu-balita-dan-cek-kesehatan-lansia',
                'kategori' => 'posyandu',
                'ringkasan' => 'Pelayanan penimbangan balita, pemberian PMT, serta pemeriksaan tensi dan gula darah bagi warga lansia.',
                'konten' => "Kader Posyandu Melati RW 01 akan menyelenggarakan pemeriksaan kesehatan rutin bulanan.\n\nHarap membawa buku KIA/KMS bagi orang tua balita. Layanan pemeriksaan tekanan darah dan konsultasi gizi lansia juga tersedia gratis.",
                'tanggal_kegiatan' => now()->addDays(6)->setTime(8, 30),
                'lokasi_kegiatan' => 'Posyandu Melati, Balai Warga RW 01',
                'is_pinned' => false,
                'status' => 'published',
                'published_at' => now()->subDays(4),
            ],
            [
                'judul' => 'Rapat Koordinasi Keamanan Lingkungan & Siskamling Terpadu',
                'slug' => 'rapat-koordinasi-keamanan-lingkungan-siskamling',
                'kategori' => 'rapat_warga',
                'ringkasan' => 'Pembahasan jadwal ronda terpadu, penambahan titik CCTV lingkungan, dan peremajaan penerangan jalan gang.',
                'konten' => "Pengurus RW 01 bersama seluruh Ketua RT dan koordinator keamanan akan melaksanakan rapat evaluasi siskamling.\n\nWarga dapat menyampaikan usulan titik rawan maupun saran terkait penerangan jalan lingkungan.",
                'tanggal_kegiatan' => now()->addDays(9)->setTime(19, 30),
                'lokasi_kegiatan' => 'Aula Balai Warga RW 01',
                'is_pinned' => false,
                'status' => 'published',
                'published_at' => now()->subDays(6),
            ],
        ];

        foreach ($beritaList as $b) {
            Berita::query()->updateOrCreate(
                ['slug' => $b['slug']],
                array_merge($b, ['user_id' => $admin->id])
            );
        }

        // 3. Galeri Kegiatan
        $galeriList = [
            [
                'judul' => 'Gotong Royong Pembuatan Taman Biopori',
                'slug' => 'gotong-royong-pembuatan-taman-biopori',
                'kategori' => 'gotong_royong',
                'deskripsi' => 'Warga RT 01 hingga RT 05 menanam lubang resapan biopori untuk mengurangi genangan hujan.',
                'file_path' => 'assets/images/kegiatan-slide-1.svg',
                'tanggal_kegiatan' => now()->subDays(12)->toDateString(),
                'lokasi' => 'Taman Warga RW 01',
                'is_featured' => true,
            ],
            [
                'judul' => 'Pelayanan Posyandu Melati & PMT Balita',
                'slug' => 'pelayanan-posyandu-melati-pmt-balita',
                'kategori' => 'posyandu',
                'deskripsi' => 'Pemeriksaan tumbuh kembang balita bersama kader Posyandu dan Puskesmas setempat.',
                'file_path' => 'assets/images/kegiatan-slide-2.svg',
                'tanggal_kegiatan' => now()->subDays(20)->toDateString(),
                'lokasi' => 'Balai RW 01, Kel. Pandanwangi',
                'is_featured' => true,
            ],
            [
                'judul' => 'Musyawarah Perencanaan Pembangunan Lingkungan',
                'slug' => 'musyawarah-perencanaan-pembangunan-lingkungan',
                'kategori' => 'rapat_warga',
                'deskripsi' => 'Musyawarah pengurus RW, para Ketua RT, dan tokoh masyarakat membahas program kerja tahunan.',
                'file_path' => 'assets/images/kegiatan-slide-3.svg',
                'tanggal_kegiatan' => now()->subDays(30)->toDateString(),
                'lokasi' => 'Aula Balai RW 01',
                'is_featured' => true,
            ],
            [
                'judul' => 'Bazar UMKM & Peringatan Hari Kemerdekaan',
                'slug' => 'bazar-umkm-peringatan-hari-kemerdekaan',
                'kategori' => 'sosial',
                'deskripsi' => 'Pameran produk kuliner dan kerajinan warga RW 01 yang diikuti 20 pelaku usaha lokal.',
                'file_path' => 'assets/images/kegiatan-slide-4.svg',
                'tanggal_kegiatan' => now()->subDays(45)->toDateString(),
                'lokasi' => 'Lapangan Serbaguna RW 01',
                'is_featured' => true,
            ],
        ];

        foreach ($galeriList as $g) {
            Galeri::query()->updateOrCreate(
                ['slug' => $g['slug']],
                array_merge($g, ['user_id' => $admin->id, 'is_published' => true])
            );
        }

        // 4. Transaksi Kas RW (Menjaga privasi tanpa menyebut nama personal)
        $kasList = [
            [
                'kode_transaksi' => 'KAS-202610-0001',
                'tanggal_transaksi' => now()->subMonths(2)->startOfMonth()->addDays(4)->toDateString(),
                'jenis' => 'pemasukan',
                'kategori' => 'Iuran Kolektif RT',
                'sumber_atau_tujuan' => 'Setoran Iuran Kebersihan Kolektif RT 01–05',
                'uraian' => 'Penerimaan iuran kebersihan & keamanan bulanan wilayah RW 01',
                'nominal' => 4500000,
            ],
            [
                'kode_transaksi' => 'KAS-202610-0002',
                'tanggal_transaksi' => now()->subMonths(2)->startOfMonth()->addDays(12)->toDateString(),
                'jenis' => 'pengeluaran',
                'kategori' => 'Operasional Kebersihan',
                'sumber_atau_tujuan' => 'Vendor Pengangkutan & Petugas Kebersihan',
                'uraian' => 'Honorarium petugas kebersihan dan pengadaan kantong sampah lingkungan',
                'nominal' => 1850000,
            ],
            [
                'kode_transaksi' => 'KAS-202611-0001',
                'tanggal_transaksi' => now()->subMonth()->startOfMonth()->addDays(5)->toDateString(),
                'jenis' => 'pemasukan',
                'kategori' => 'Iuran Kolektif RT',
                'sumber_atau_tujuan' => 'Setoran Iuran Kebersihan Kolektif RT 01–05',
                'uraian' => 'Penerimaan kas bulanan RW 01 periode bulan lalu',
                'nominal' => 4650000,
            ],
            [
                'kode_transaksi' => 'KAS-202611-0002',
                'tanggal_transaksi' => now()->subMonth()->startOfMonth()->addDays(18)->toDateString(),
                'jenis' => 'pengeluaran',
                'kategori' => 'Perbaikan Fasilitas',
                'sumber_atau_tujuan' => 'Toko Listrik & Bahan Bangunan Setempat',
                'uraian' => 'Penggantian 6 titik lampu PJU LED dan perbaikan tutup gorong-gorong',
                'nominal' => 2100000,
            ],
            [
                'kode_transaksi' => 'KAS-202612-0001',
                'tanggal_transaksi' => now()->startOfMonth()->addDays(3)->toDateString(),
                'jenis' => 'pemasukan',
                'kategori' => 'Bantuan & Swadaya',
                'sumber_atau_tujuan' => 'Dana Operasional Kelurahan & Swadaya Kolektif',
                'uraian' => 'Dukungan kegiatan Posyandu dan operasional balai warga',
                'nominal' => 3200000,
            ],
            [
                'kode_transaksi' => 'KAS-202612-0002',
                'tanggal_transaksi' => now()->startOfMonth()->addDays(10)->toDateString(),
                'jenis' => 'pengeluaran',
                'kategori' => 'Kegiatan Sosial',
                'sumber_atau_tujuan' => 'Posyandu Melati RW 01',
                'uraian' => 'Pengadaan PMT balita dan logistik kerja bakti warga',
                'nominal' => 1150000,
            ],
        ];

        foreach ($kasList as $k) {
            KasRw::query()->updateOrCreate(
                ['kode_transaksi' => $k['kode_transaksi']],
                array_merge($k, ['user_id' => $bendahara->id, 'is_verified' => true])
            );
        }

        // 5. Potensi UMKM Warga
        $umkmList = [
            [
                'rt_id' => $rt01->id,
                'nama_usaha' => 'Dapur Kue Bu Sari',
                'slug' => 'dapur-kue-bu-sari',
                'nama_pemilik' => 'Ibu Sari Wahyuni',
                'kategori' => 'kuliner',
                'deskripsi' => 'Menyediakan aneka kue basah tradisional, snack box rapat, dan nasi tumpeng rumahan tanpa pengawet.',
                'produk_unggulan' => 'Risoles Mayo, Kue Lumpur, Snack Box',
                'kisaran_harga' => 'Rp3.000 – Rp25.000',
                'alamat' => 'Jl. Melati No. 14, RT 01',
                'jam_operasional' => 'Setiap hari, 06.00 – 17.00 WIB',
                'whatsapp' => '6281311112201',
                'is_featured' => true,
            ],
            [
                'rt_id' => $rt02->id,
                'nama_usaha' => 'Bengkel & Servis AC Jaya Mandiri',
                'slug' => 'bengkel-servis-ac-jaya-mandiri',
                'nama_pemilik' => 'Pak Joko Prasetyo',
                'kategori' => 'jasa',
                'deskripsi' => 'Jasa cuci AC, isi freon, perbaikan kelistrikan rumah tangga, dan panggilan cepat area RW 01.',
                'produk_unggulan' => 'Cuci AC Split, Perbaikan Instalasi',
                'kisaran_harga' => 'Mulai Rp75.000',
                'alamat' => 'Jl. Melati Blok B No. 08, RT 02',
                'jam_operasional' => 'Senin – Sabtu, 08.00 – 18.00 WIB',
                'whatsapp' => '6281311112202',
                'is_featured' => true,
            ],
            [
                'rt_id' => $rt03->id,
                'nama_usaha' => 'Warung Sembako Berkah RT 03',
                'slug' => 'warung-sembako-berkah-rt-03',
                'nama_pemilik' => 'Ibu Aminah',
                'kategori' => 'sembako',
                'deskripsi' => 'Kebutuhan pokok harian, gas elpiji 3kg/12kg, air galon isi ulang, serta layanan antar wilayah RW 01.',
                'produk_unggulan' => 'Beras Pandan Wangi, Gas LPG, Galon Antar',
                'kisaran_harga' => 'Harga Terjangkau Warga',
                'alamat' => 'Jl. Kenanga No. 02, RT 03',
                'jam_operasional' => 'Setiap hari, 06.30 – 21.00 WIB',
                'whatsapp' => '6281311112203',
                'is_featured' => true,
            ],
        ];

        foreach ($umkmList as $u) {
            Umkm::query()->updateOrCreate(
                ['slug' => $u['slug']],
                array_merge($u, ['user_id' => $admin->id, 'is_active' => true])
            );
        }

        // 6. Contoh Pengajuan Layanan Surat (Multi-RT untuk pengujian verifikasi Ketua RT & cetak surat)
        $warga01 = User::query()->where('email', 'warga@rw01.id')->first();
        $suratList = [
            [
                'user_id' => $warga01?->id,
                'kode_tracking' => 'SRT-20261219-RT01',
                'rt_id' => $rt01->id,
                'jenis_surat' => 'domisili',
                'nama_pemohon' => 'Andi Pratama',
                'nik_pemohon' => Crypt::encryptString('3275011205940001'),
                'tempat_lahir' => 'Bekasi',
                'tanggal_lahir' => '1994-05-12',
                'jenis_kelamin' => 'L',
                'telepon_pemohon' => '6285210001001',
                'alamat_pemohon' => 'Jl. Melati No. 15, RT 01 / RW 01',
                'keperluan' => 'Persyaratan administrasi pindah domisili perbankan dan tempat kerja.',
                'status' => 'pending_rt',
                'catatan_pemohon' => 'Mohon diproses untuk keperluan Senin depan.',
            ],
            [
                'user_id' => null,
                'kode_tracking' => 'SRT-20261219-RT02',
                'rt_id' => $rt02->id,
                'jenis_surat' => 'pengantar_ktp',
                'nama_pemohon' => 'Siti Nurhaliza',
                'nik_pemohon' => Crypt::encryptString('3275015408980002'),
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1998-08-14',
                'jenis_kelamin' => 'P',
                'telepon_pemohon' => '6285210001002',
                'alamat_pemohon' => 'Jl. Melati Blok B No. 21, RT 02 / RW 01',
                'keperluan' => 'Pengurusan KTP-el baru karena perubahan status alamat.',
                'status' => 'pending_rt',
                'catatan_pemohon' => null,
            ],
            [
                'user_id' => $warga01?->id,
                'kode_tracking' => 'SRT-20261215-SL01',
                'rt_id' => $rt01->id,
                'jenis_surat' => 'keterangan_usaha',
                'nama_pemohon' => 'Sari Wahyuni',
                'nik_pemohon' => Crypt::encryptString('3275016103850003'),
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1985-03-21',
                'jenis_kelamin' => 'P',
                'telepon_pemohon' => '6281311112201',
                'alamat_pemohon' => 'Jl. Melati No. 14, RT 01 / RW 01',
                'keperluan' => 'Pengajuan sertifikasi halal dan permodalan UMKM Dapur Kue Bu Sari.',
                'data_tambahan' => ['nama_usaha' => 'Dapur Kue Bu Sari'],
                'nomor_surat' => '012/SKU/RW01/XII/2026',
                'status' => 'disetujui_rt',
                'catatan_verifikasi' => 'Telah diverifikasi Ketua RT 01, usaha aktif dan berdomisili tetap.',
                'verified_rt_at' => now()->subDays(2),
            ],
            [
                'user_id' => $warga01?->id,
                'kode_tracking' => 'SRT-20261210-SL02',
                'rt_id' => $rt01->id,
                'jenis_surat' => 'pengantar_kk',
                'nama_pemohon' => 'Andi Pratama',
                'nik_pemohon' => Crypt::encryptString('3275011205940001'),
                'tempat_lahir' => 'Malang',
                'tanggal_lahir' => '1994-05-12',
                'jenis_kelamin' => 'L',
                'telepon_pemohon' => '6285210001001',
                'alamat_pemohon' => 'Jl. Melati No. 15, RT 01 / RW 01, Kel. Pandanwangi',
                'keperluan' => 'Pembaruan data Kartu Keluarga di Kelurahan Pandanwangi.',
                'data_tambahan' => [
                    'pekerjaan' => 'Karyawan Swasta',
                    'status_pernikahan' => 'Kawin',
                    'pendidikan' => 'D4 / S1',
                    'agama' => 'Islam',
                ],
                'nomor_surat' => '008/KK/RW01/XII/2026',
                'status' => 'selesai',
                'catatan_verifikasi' => 'Surat pengantar selesai disahkan RW 01.',
                'verified_rt_at' => now()->subDays(4),
                'completed_at' => now()->subDays(3),
            ],
        ];

        foreach ($suratList as $s) {
            LayananSurat::query()->updateOrCreate(
                ['kode_tracking' => $s['kode_tracking']],
                $s
            );
        }

        // 7. Contoh Pengaduan Lingkungan
        Pengaduan::query()->updateOrCreate(
            ['kode_tiket' => 'ADU-20261218-LP01'],
            [
                'rt_id' => $rt02->id,
                'nama_pelapor' => 'Warga Blok B',
                'telepon_pelapor' => '6285600001122',
                'kategori' => 'infrastruktur',
                'judul' => 'Lampu Penerangan Gang Blok B Padam',
                'isi_laporan' => 'Lampu PJU di pertigaan Gang Melati Blok B sudah 2 malam padam sehingga area cukup gelap saat malam hari.',
                'lokasi_kejadian' => 'Pertigaan Gang Melati Blok B, RT 02',
                'is_anonim' => false,
                'status' => 'baru',
            ]
        );

        // 8. Contoh Usulan Musrenbang (Form 2.3) & RT Berkelas (Form 1.3)
        $kamusMusrenPaving = KamusUsulan::query()
            ->where('jenis_usulan', 'musrenbang')
            ->where('uraian', 'like', '%Pavingisasi K300%')
            ->first()
            ?? KamusUsulan::query()->where('jenis_usulan', 'musrenbang')->first();

        $kamusMusrenDrainase = KamusUsulan::query()
            ->where('jenis_usulan', 'musrenbang')
            ->where('uraian', 'like', '%Box Culvert Monolit 40 x 40%')
            ->first()
            ?? $kamusMusrenPaving;

        $kamusRtbPaving = KamusUsulan::query()
            ->where('jenis_usulan', 'rtb')
            ->where('uraian', 'like', '%Paving 3 Dimensi K300%')
            ->first()
            ?? KamusUsulan::query()->where('jenis_usulan', 'rtb')->first();

        $kamusRtbBiopori = KamusUsulan::query()
            ->where('jenis_usulan', 'rtb')
            ->where('uraian', 'like', '%Biopori%')
            ->first()
            ?? $kamusRtbPaving;

        if ($kamusMusrenPaving && $kamusRtbPaving) {
            $ketuaRt01 = User::query()->where('email', 'rt01@rw01.id')->first() ?? $admin;
            $ketuaRt02 = User::query()->where('email', 'rt02@rw01.id')->first() ?? $admin;

            $usulanSamples = [
                [
                    'kode_usulan' => 'MUS-202612-0001',
                    'user_id' => $ketuaRt01->id,
                    'rt_id' => $rt01->id,
                    'kamus_usulan_id' => $kamusMusrenPaving->id,
                    'jenis_usulan' => 'musrenbang',
                    'tahun_usulan' => 2028,
                    'prioritas' => 1,
                    'perangkat_daerah' => $kamusMusrenPaving->perangkat_daerah,
                    'uraian_usulan' => $kamusMusrenPaving->uraian,
                    'satuan' => $kamusMusrenPaving->satuan,
                    'harga_satuan' => $kamusMusrenPaving->harga_satuan,
                    'volume' => 100,
                    'subtotal_biaya' => round((float) $kamusMusrenPaving->harga_satuan * 100, 2),
                    'permasalahan' => 'P1 paving rusak dan bergelombang saat musim hujan di akses jalan utama warga.',
                    'kelompok_sasaran' => 'Warga RW 01 (RT 01)',
                    'alamat_lokasi' => 'Jl. LA Sucipto Gg. Melati No. 20, RT 01 / RW 01',
                    'keterangan' => 'Usulan prioritas hasil Rembug RW 01 Pandanwangi.',
                    'status' => 'disetujui_rw',
                    'verified_by' => $admin->id,
                    'verified_at' => now()->subDays(1),
                ],
                [
                    'kode_usulan' => 'MUS-202612-0002',
                    'user_id' => $ketuaRt02->id,
                    'rt_id' => $rt02->id,
                    'kamus_usulan_id' => $kamusMusrenDrainase->id,
                    'jenis_usulan' => 'musrenbang',
                    'tahun_usulan' => 2028,
                    'prioritas' => 2,
                    'perangkat_daerah' => $kamusMusrenDrainase->perangkat_daerah,
                    'uraian_usulan' => $kamusMusrenDrainase->uraian,
                    'satuan' => $kamusMusrenDrainase->satuan,
                    'harga_satuan' => $kamusMusrenDrainase->harga_satuan,
                    'volume' => 4,
                    'subtotal_biaya' => round((float) $kamusMusrenDrainase->harga_satuan * 4, 2),
                    'permasalahan' => 'Saluran drainase eksisting menyempit sehingga air meluap ketika hujan deras.',
                    'kelompok_sasaran' => 'Warga RT 02 / RW 01 (85 KK)',
                    'alamat_lokasi' => 'Jl. Melati Blok B, RT 02 / RW 01, Kel. Pandanwangi',
                    'keterangan' => 'Mendukung program penanganan genangan Kelurahan Pandanwangi.',
                    'status' => 'diajukan',
                    'verified_by' => null,
                    'verified_at' => null,
                ],
                [
                    'kode_usulan' => 'RTB-202612-0001',
                    'user_id' => $ketuaRt01->id,
                    'rt_id' => $rt01->id,
                    'kamus_usulan_id' => $kamusRtbPaving->id,
                    'jenis_usulan' => 'rtb',
                    'tahun_usulan' => 2028,
                    'prioritas' => 1,
                    'perangkat_daerah' => $kamusRtbPaving->perangkat_daerah,
                    'uraian_usulan' => $kamusRtbPaving->uraian,
                    'satuan' => $kamusRtbPaving->satuan,
                    'harga_satuan' => $kamusRtbPaving->harga_satuan,
                    'volume' => 100,
                    'subtotal_biaya' => round((float) $kamusRtbPaving->harga_satuan * 100, 2),
                    'permasalahan' => 'P1 paving gang permukiman rusak parah dan licin.',
                    'kelompok_sasaran' => 'Warga RT 01 RW 01',
                    'alamat_lokasi' => 'Jl. LA Sucipto 35, RT 01 / RW 01, Kel. Pandanwangi',
                    'keterangan' => 'Usulan RT Berkelas prioritas pertama RT 01.',
                    'status' => 'disetujui_rw',
                    'verified_by' => $admin->id,
                    'verified_at' => now()->subDays(1),
                ],
                [
                    'kode_usulan' => 'RTB-202612-0002',
                    'user_id' => $ketuaRt02->id,
                    'rt_id' => $rt02->id,
                    'kamus_usulan_id' => $kamusRtbBiopori->id,
                    'jenis_usulan' => 'rtb',
                    'tahun_usulan' => 2028,
                    'prioritas' => 2,
                    'perangkat_daerah' => $kamusRtbBiopori->perangkat_daerah,
                    'uraian_usulan' => $kamusRtbBiopori->uraian,
                    'satuan' => $kamusRtbBiopori->satuan,
                    'harga_satuan' => $kamusRtbBiopori->harga_satuan,
                    'volume' => 25,
                    'subtotal_biaya' => round((float) $kamusRtbBiopori->harga_satuan * 25, 2),
                    'permasalahan' => 'Minimnya titik resapan air di lingkungan gang RT 02.',
                    'kelompok_sasaran' => 'Warga RT 02 RW 01',
                    'alamat_lokasi' => 'Sepanjang Gang Kenanga, RT 02 / RW 01',
                    'keterangan' => 'Mendukung gerakan 500 biopori Kelurahan Pandanwangi.',
                    'status' => 'diajukan',
                    'verified_by' => null,
                    'verified_at' => null,
                ],
            ];

            foreach ($usulanSamples as $u) {
                Usulan::query()->updateOrCreate(
                    ['kode_usulan' => $u['kode_usulan']],
                    $u
                );
            }
        }
    }
}
