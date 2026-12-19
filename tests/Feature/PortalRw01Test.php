<?php

namespace Tests\Feature;

use App\Models\Berita;
use App\Models\KasRw;
use App\Models\LayananSurat;
use App\Models\Pengaduan;
use App\Models\Rt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalRw01Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_semua_halaman_publik_dapat_diakses_dengan_data_dinamis(): void
    {
        $homeResponse = $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('id="kegiatanHeaderSlider"', false)
            ->assertSee('Gotong Royong Pembuatan Taman Biopori')
            ->assertSee('Sambutan Ketua RW 01')
            ->assertSee('Mantan Ketua RW 01 yang Pernah Menjabat')
            ->assertSee('H. Sutrisno Hadi, S.H.')
            ->assertSee('Masa Bakti 2019 - 2024')
            ->assertSee('id="ketuaRwCarousel"', false)
            ->assertSee('Potret Resmi Ketua RW 01')
            ->assertSee('Meninjau Kerja Bakti & Lingkungan Asri')
            ->assertSee('Pengumuman & Berita Terbaru')
            ->assertSee('Galeri Kegiatan RW 01')
            ->assertSee('344'); // Total KK hasil seeder RT 01-05

        // Pastikan urutan layout: Header -> Frame Slider Kegiatan -> Menu Navigasi
        $html = $homeResponse->getContent();
        $this->assertTrue(
            strpos($html, '<header') < strpos($html, 'id="kegiatanHeaderSlider"')
            && strpos($html, 'id="kegiatanHeaderSlider"') < strpos($html, '<nav')
        );

        $this->get(route('public.profil'))
            ->assertOk()
            ->assertSee('id="bagan-struktur"', false)
            ->assertSee('Bagan Struktur KeRWan RW 01')
            ->assertSee('H. Ahmad Subagyo, S.Sos.')
            ->assertSee('Drs. Bambang Hermawan')
            ->assertSee('Ratna Dewi Lestari, S.E.')
            ->assertSee('Rina Marlina')
            ->assertSee('H. Suryadi')
            ->assertSee('Mantan Ketua RW 01 yang Pernah Menjabat')
            ->assertSee('H. Sutrisno Hadi, S.H.')
            ->assertSee('RT 01 / RW 01')
            ->assertSee('-7.9468995,112.6485981')
            ->assertSee('Buka di Google Maps');

        $this->get(route('public.berita.index'))
            ->assertOk()
            ->assertSee('Peluncuran Layanan Surat Pengantar Online RW 01');

        $this->get(route('public.berita.show', 'peluncuran-layanan-surat-pengantar-online-rw-01'))
            ->assertOk()
            ->assertSee('Sekretariat RW 01');

        $this->get(route('public.keuangan'))
            ->assertOk()
            ->assertSee('Transparansi Kas RW 01');

        $this->get(route('public.keuangan.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->get(route('public.umkm'))
            ->assertOk()
            ->assertSee('Dapur Kue Bu Sari');

        $this->get(route('public.layanan', ['kode_tracking' => 'SRT-20261219-RT01']))
            ->assertOk()
            ->assertSee('Andi Pratama')
            ->assertSee('Menunggu Verifikasi Ketua RT');

        $this->get(route('public.layanan', ['kode_tiket' => 'ADU-20261218-LP01']))
            ->assertOk()
            ->assertSee('Lampu Penerangan Gang Blok B Padam');

        $this->get(route('public.kontak'))
            ->assertOk()
            ->assertSee('sekretariat@rw01pandanwangi.or.id')
            ->assertSee('Balai RW 01, Kel. Pandanwangi')
            ->assertSee('-7.9468995,112.6485981');
    }

    public function test_warga_harus_registrasi_sebelum_entri_surat_dan_dapat_mencetak_surat(): void
    {
        Storage::fake('local');
        $rt01 = Rt::query()->where('nomor_rt', '01')->firstOrFail();

        // Tamu belum login melihat imbauan daftar dan ditolak jika langsung POST surat
        $this->get(route('public.layanan'))
            ->assertOk()
            ->assertSee('Wajib Daftar / Masuk Akun Warga Terlebih Dahulu');

        $this->post(route('public.layanan.surat.store'), [
            'rt_id' => $rt01->id,
            'jenis_surat' => 'domisili',
        ])->assertRedirect(route('login'));

        // Warga mendaftar akun terlebih dahulu
        $this->get(route('register'))->assertOk()->assertSee('Registrasi Akun Warga RW 01');

        $this->post(route('register.attempt'), [
            'name' => 'Wahyu Hidayat',
            'rt_id' => $rt01->id,
            'nik' => '3275011122334455',
            'phone' => '6281299998888',
            'alamat' => 'Jl. Melati No. 99, RT 01, Kel. Pandanwangi',
            'email' => 'wahyu.warga@rw01.id',
            'password' => 'PasswordWarga123',
            'password_confirmation' => 'PasswordWarga123',
        ])->assertRedirect(route('public.layanan'));

        $wargaUser = User::query()->where('email', 'wahyu.warga@rw01.id')->firstOrFail();
        $this->assertTrue($wargaUser->isWarga());
        $this->assertSame('3275011122334455', $wargaUser->nik_plain);

        // Warga tidak boleh membuka Panel Admin
        $this->actingAs($wargaUser)->get(route('admin.dashboard'))->assertForbidden();

        // Validasi wajib mengisi alamat, pekerjaan, status pernikahan, dan pendidikan
        $this->actingAs($wargaUser)->post(route('public.layanan.surat.store'), [
            'rt_id' => $rt01->id,
            'jenis_surat' => 'domisili',
            'nama_pemohon' => 'Wahyu Hidayat',
            'nik_pemohon' => '3275011122334455',
            'telepon_pemohon' => '6281299998888',
            'alamat_pemohon' => 'Jl. Melati No. 99, RT 01',
            'keperluan' => 'Persyaratan kerja',
        ])->assertSessionHasErrors(['pekerjaan', 'status_pernikahan', 'pendidikan']);

        // Warga terdaftar mengentri Surat Keterangan Kematian
        $response = $this->actingAs($wargaUser)->post(route('public.layanan.surat.store'), [
            'rt_id' => $rt01->id,
            'jenis_surat' => 'kematian',
            'nama_pemohon' => 'Wahyu Hidayat',
            'nik_pemohon' => '3275011122334455',
            'telepon_pemohon' => '6281299998888',
            'alamat_pemohon' => 'Jl. Melati No. 99, RT 01',
            'pekerjaan' => 'Wiraswasta',
            'status_pernikahan' => 'Kawin',
            'pendidikan' => 'D4 / S1',
            'keperluan' => 'Pengurusan akta kematian di Disdukcapil',
            'nama_almarhum' => 'H. Slamat Riyadi',
            'nik_almarhum' => '3275010101400009',
            'jenis_kelamin_almarhum' => 'L',
            'usia_almarhum' => 84,
            'tanggal_meninggal' => 'Sabtu, 19 Desember 2026',
            'waktu_meninggal' => '05.15',
            'tempat_meninggal' => 'RSUD Kota Malang',
            'sebab_kematian' => 'Sakit usia lanjut',
            'hubungan_pelapor' => 'Anak Kandung',
            'dokumen_pendukung' => UploadedFile::fake()->create('ktp.pdf', 120, 'application/pdf'),
        ]);

        $response->assertRedirect();
        $suratKematian = LayananSurat::query()->where('jenis_surat', 'kematian')->firstOrFail();

        $this->assertSame($wargaUser->id, $suratKematian->user_id);
        $this->assertNotSame('3275011122334455', $suratKematian->nik_pemohon);
        $this->assertSame('3275011122334455', Crypt::decryptString($suratKematian->nik_pemohon));
        $this->assertSame('Wiraswasta', $suratKematian->data_tambahan['pekerjaan']);
        $this->assertSame('Kawin', $suratKematian->data_tambahan['status_pernikahan']);
        $this->assertSame('D4 / S1', $suratKematian->data_tambahan['pendidikan']);
        $this->assertSame('H. Slamat Riyadi', $suratKematian->data_tambahan['nama_almarhum']);
        Storage::disk('local')->assertExists($suratKematian->dokumen_pendukung);

        // Sebelum status 'selesai', warga belum bisa mencetak surat
        $this->actingAs($wargaUser)->get(route('public.layanan.surat.cetak', $suratKematian))->assertForbidden();

        // Admin RW mengesahkan surat sehingga status menjadi 'selesai'
        $suratKematian->update([
            'status' => 'selesai',
            'nomor_surat' => '055/SKM/RW01/XII/2026',
            'completed_at' => now(),
        ]);

        // Setelah selesai, warga dapat melihat pratinjau cetak & mengunduh PDF Surat Keterangan Kematian
        $this->actingAs($wargaUser)
            ->get(route('public.layanan.surat.cetak', ['surat' => $suratKematian, 'preview' => 1]))
            ->assertOk()
            ->assertSee('SURAT KETERANGAN KEMATIAN')
            ->assertSee('055/SKM/RW01/XII/2026')
            ->assertSee('H. Slamat Riyadi')
            ->assertSee('Wiraswasta')
            ->assertSee('D4 / S1');

        $this->actingAs($wargaUser)
            ->get(route('public.layanan.surat.cetak', $suratKematian))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_warga_dapat_mengirim_pengaduan_dengan_foto_bukti(): void
    {
        Storage::fake('public');
        $rt01 = Rt::query()->where('nomor_rt', '01')->firstOrFail();

        $this->post(route('public.layanan.aduan.store'), [
            'rt_id' => $rt01->id,
            'nama_pelapor' => 'Dewi Kartika',
            'telepon_pelapor' => '6281377776666',
            'kategori' => 'kebersihan',
            'judul' => 'Bak Sampah Umum Penuh',
            'isi_laporan' => 'Mohon pengangkutan sampah di ujung gang segera dijadwalkan.',
            'lokasi_kejadian' => 'Ujung Gang Melati RT 01',
            'foto_bukti' => UploadedFile::fake()->image('sampah.jpg'),
        ])->assertRedirect(route('public.layanan'));

        $aduan = Pengaduan::query()->where('judul', 'Bak Sampah Umum Penuh')->firstOrFail();
        Storage::disk('public')->assertExists($aduan->foto_bukti);
    }

    public function test_tamu_diarahkan_ke_login_dan_rbac_ketua_rt_terisolasi_per_wilayah(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $ketuaRt01 = User::query()->where('email', 'rt01@rw01.id')->firstOrFail();
        $suratRt01 = LayananSurat::query()->where('kode_tracking', 'SRT-20261219-RT01')->firstOrFail();
        $suratRt02 = LayananSurat::query()->where('kode_tracking', 'SRT-20261219-RT02')->firstOrFail();

        // Ketua RT 01 bisa melihat surat RT 01, dilarang melihat surat RT 02 dan modul admin RW
        $this->actingAs($ketuaRt01)
            ->get(route('admin.surat.index'))
            ->assertOk()
            ->assertSee('SRT-20261219-RT01')
            ->assertDontSee('SRT-20261219-RT02');

        $this->actingAs($ketuaRt01)
            ->get(route('admin.surat.show', $suratRt02))
            ->assertForbidden();

        $this->actingAs($ketuaRt01)
            ->get(route('admin.berita.index'))
            ->assertForbidden();

        $this->actingAs($ketuaRt01)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        // Ketua RT 01 menyetujui pengajuan surat warganya
        $this->actingAs($ketuaRt01)
            ->patch(route('admin.surat.verify_rt', $suratRt01), [
                'stage' => 'rt',
                'aksi' => 'setujui',
                'catatan_verifikasi' => 'Valid warga RT 01.',
            ])
            ->assertRedirect(route('admin.surat.show', $suratRt01));

        $this->assertSame('disetujui_rt', $suratRt01->fresh()->status);
    }

    public function test_pengurus_dapat_kelola_berita_kas_rw_dan_proses_surat_tingkat_rw(): void
    {
        Storage::fake('public');
        $bendahara = User::query()->where('email', 'bendahara@rw01.id')->firstOrFail();
        $suratRt01 = LayananSurat::query()->where('kode_tracking', 'SRT-20261219-RT01')->firstOrFail();
        $suratRt01->update(['status' => 'disetujui_rt']);

        // Login via form login
        $this->post(route('login.attempt'), [
            'login' => 'bendahara@rw01.id',
            'password' => 'PasswordRW01!',
        ])->assertRedirect(route('admin.dashboard'));

        // Bendahara/Pengurus dilarang membuka manajemen user (khusus Super Admin)
        $this->actingAs($bendahara)->get(route('admin.users.index'))->assertForbidden();

        // Tambah Berita baru
        $this->actingAs($bendahara)->post(route('admin.berita.store'), [
            'judul' => 'Jadwal Fogging DBD Lingkungan RW 01',
            'kategori' => 'agenda',
            'ringkasan' => 'Pelaksanaan fogging serentak hari Minggu.',
            'konten' => 'Seluruh warga dimohon menutup makanan saat petugas melakukan fogging.',
            'status' => 'published',
            'is_pinned' => '1',
            'gambar' => UploadedFile::fake()->image('fogging.jpg'),
        ])->assertRedirect(route('admin.berita.index'));

        $this->assertDatabaseHas('berita', ['judul' => 'Jadwal Fogging DBD Lingkungan RW 01']);

        // Catat transaksi Kas RW & ekspor PDF/CSV
        $this->actingAs($bendahara)->post(route('admin.kas.store'), [
            'tanggal_transaksi' => now()->toDateString(),
            'jenis' => 'pemasukan',
            'kategori' => 'Swadaya Warga',
            'sumber_atau_tujuan' => 'Kolektif Warga RT 01-05',
            'uraian' => 'Dana swadaya kegiatan fogging lingkungan',
            'nominal' => 750000,
            'is_verified' => '1',
        ])->assertRedirect(route('admin.kas.index'));

        $this->assertDatabaseHas('kas_rw', ['uraian' => 'Dana swadaya kegiatan fogging lingkungan']);

        $this->actingAs($bendahara)
            ->get(route('admin.kas.export.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($bendahara)
            ->get(route('admin.kas.export.excel'))
            ->assertOk();

        // Proses surat tingkat RW menjadi selesai
        $this->actingAs($bendahara)->patch(route('admin.surat.process_rw', $suratRt01), [
            'stage' => 'rw',
            'status' => 'selesai',
            'nomor_surat' => '099/DOM/RW01/XII/2026',
            'catatan_verifikasi' => 'Surat selesai, silakan ambil di sekretariat RW 01.',
        ])->assertRedirect(route('admin.surat.show', $suratRt01));

        $this->assertSame('selesai', $suratRt01->fresh()->status);
        $this->assertSame('099/DOM/RW01/XII/2026', $suratRt01->fresh()->nomor_surat);
    }

    public function test_super_admin_dapat_mengakses_seluruh_modul_dan_ekspor_rekap_surat(): void
    {
        $superAdmin = User::query()->where('email', 'admin@rw01.id')->firstOrFail();

        $this->actingAs($superAdmin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.rt.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.settings.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.pengurus.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.galeri.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.umkm.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.pengaduan.index'))->assertOk();

        $this->actingAs($superAdmin)
            ->get(route('admin.surat.export.pdf'))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($superAdmin)
            ->get(route('admin.surat.export.excel'))
            ->assertOk();

        // Admin dapat mencetak Surat Pengantar & Surat Keterangan dari panel admin
        $suratPengantar = LayananSurat::query()->where('kode_tracking', 'SRT-20261210-SL02')->firstOrFail();
        $suratKeterangan = LayananSurat::query()->where('kode_tracking', 'SRT-20261215-SL01')->firstOrFail();

        $this->actingAs($superAdmin)
            ->get(route('admin.surat.cetak', ['surat' => $suratPengantar, 'preview' => 1]))
            ->assertOk()
            ->assertSee('SURAT PENGANTAR KARTU KELUARGA (KK)');

        $this->actingAs($superAdmin)
            ->get(route('admin.surat.cetak', ['surat' => $suratKeterangan, 'preview' => 1]))
            ->assertOk()
            ->assertSee('SURAT KETERANGAN USAHA')
            ->assertSee('Dapur Kue Bu Sari');

        $this->actingAs($superAdmin)
            ->get(route('admin.surat.cetak', $suratPengantar))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->actingAs($superAdmin)
            ->put(route('admin.settings.update'), [
                'values' => [
                    'site_name' => 'Portal Resmi RW 01 Harapan Jaya',
                    'whatsapp_layanan' => '6281234567890',
                ],
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->get(route('public.home'))->assertSee('Portal Resmi RW 01 Harapan Jaya');

        // Upload multiple slide foto Ketua RW
        Storage::fake('public');
        $this->actingAs($superAdmin)
            ->put(route('admin.settings.update'), [
                'ketua_rw_slide_captions' => [
                    0 => 'Sambutan Ketua RW Terbaru',
                    1 => 'Gotong Royong Pandanwangi',
                ],
                'ketua_rw_delete_slides' => ['assets/images/ketua-rw-slide-3.svg'],
                'ketua_rw_new_slides' => [
                    UploadedFile::fake()->image('ketua-lapangan.jpg'),
                    UploadedFile::fake()->image('ketua-rapat.png'),
                ],
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee('Sambutan Ketua RW Terbaru')
            ->assertSee('Gotong Royong Pandanwangi')
            ->assertDontSee('Musyawarah & Pelayanan Warga RW 01');

        // Tambah Mantan Ketua RW baru melalui CRUD Pengurus
        $this->actingAs($superAdmin)
            ->post(route('admin.pengurus.store'), [
                'nama' => 'H. Darmawan Putra',
                'jabatan' => 'Ketua RW 01',
                'tingkatan' => 'mantan_ketua',
                'periode' => '1999 - 2004',
                'bio_singkat' => 'Pembina awal kerukunan warga Pandanwangi.',
                'urutan' => 5,
                'is_active' => '1',
                'foto' => UploadedFile::fake()->image('mantan-ketua.jpg'),
            ])
            ->assertRedirect(route('admin.pengurus.index'));

        $this->get(route('public.home'))->assertOk()->assertSee('H. Darmawan Putra')->assertSee('Masa Bakti 1999 - 2004');
        $this->get(route('public.profil'))->assertOk()->assertSee('H. Darmawan Putra');
    }
}
