<?php

namespace Tests\Feature;

use App\Models\KamusUsulan;
use App\Models\Rt;
use App\Models\User;
use App\Models\Usulan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class UsulanMusrenbangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_kamus_usulan_lampiran_ia_dan_lampiran_ii_terseed_lengkap(): void
    {
        $this->assertSame(
            218,
            KamusUsulan::query()->where('jenis_usulan', 'musrenbang')->where('lampiran', 'Lampiran IA')->count()
        );
        $this->assertSame(
            40,
            KamusUsulan::query()->where('jenis_usulan', 'rtb')->where('lampiran', 'Lampiran II')->count()
        );

        $rtbPaving = KamusUsulan::query()
            ->where('jenis_usulan', 'rtb')
            ->where('uraian', 'Paving 3 Dimensi K300')
            ->first();

        $this->assertNotNull($rtbPaving);
        $this->assertEquals(489300.00, (float) $rtbPaving->harga_satuan);
        $this->assertSame('m²', $rtbPaving->satuan);
    }

    public function test_halaman_publik_usulan_dan_warga_terdaftar_bisa_mengajukan_usulan(): void
    {
        Storage::fake('public');

        $this->get(route('public.usulan'))
            ->assertOk()
            ->assertSee('Entri Usulan Musrenbang', false)
            ->assertSee('MUS-202612-0001')
            ->assertSee('#RTB_Paving 3 Dimensi K300');

        // Pengunjung tamu diarahkan ke login jika mencoba submit
        $kamusMusren = KamusUsulan::query()->where('jenis_usulan', 'musrenbang')->firstOrFail();
        $rt01 = Rt::query()->where('nomor_rt', '01')->firstOrFail();

        $this->post(route('public.usulan.store'), [
            'jenis_usulan' => 'musrenbang',
            'rt_id' => $rt01->id,
            'kamus_usulan_id' => $kamusMusren->id,
            'volume' => 10,
            'permasalahan' => 'Drainase tersumbat saat hujan deras.',
            'prioritas' => 1,
            'kelompok_sasaran' => 'Warga RT 01',
            'alamat_lokasi' => 'Jl. Melati RT 01',
        ])->assertRedirect(route('login'));

        // Warga terdaftar login & mengajukan usulan RTB dalam sisa pagu RT 01 (sisa Rp 1.070.000)
        $warga = User::query()->where('email', 'warga@rw01.id')->firstOrFail();
        $this->actingAs($warga)
            ->get(route('public.usulan'))
            ->assertOk()
            ->assertSee('Form Usulan Kegiatan', false)
            ->assertSee('Batas Pagu');

        $kamusRtbBiopori = KamusUsulan::query()
            ->where('jenis_usulan', 'rtb')
            ->where('uraian', 'Pembuatan Biopori Paralon')
            ->firstOrFail(); // Harga Rp 430.500

        $response = $this->actingAs($warga)->post(route('public.usulan.store'), [
            'jenis_usulan' => 'rtb',
            'rt_id' => 999, // harus dikunci server-side ke rt_id warga (RT 01)
            'kamus_usulan_id' => $kamusRtbBiopori->id,
            'volume' => 2, // 2 x 430.500 = 861.000 -> total RT 01 = 49.791.000 (<= 50 jt)
            'permasalahan' => 'Saluran resapan gang permukiman masih kurang saat musim hujan.',
            'prioritas' => 3,
            'kelompok_sasaran' => 'Warga Gang Melati RT 01',
            'alamat_lokasi' => 'Jl. LA Sucipto Gg. Melati RT 01 RW 01',
            'keterangan' => 'Siap swadaya kerja bakti.',
            'lampiran_foto' => UploadedFile::fake()->image('lokasi_biopori.jpg', 400, 300),
        ]);

        $response->assertRedirect(route('public.usulan', ['jenis_usulan' => 'rtb']));

        $saved = Usulan::query()->latest('id')->firstOrFail();
        $this->assertSame($warga->rt_id, $saved->rt_id);
        $this->assertSame('rtb', $saved->jenis_usulan);
        $this->assertEquals(round(430500 * 2, 2), (float) $saved->subtotal_biaya);
        $this->assertNotNull($saved->lampiran_foto);
        Storage::disk('public')->assertExists($saved->lampiran_foto);

        // Pengajuan RTB berikutnya di RT 01 yang membuat total > 50 juta harus ditolak
        $this->actingAs($warga)->post(route('public.usulan.store'), [
            'jenis_usulan' => 'rtb',
            'rt_id' => $rt01->id,
            'kamus_usulan_id' => $kamusRtbBiopori->id,
            'volume' => 1, // +430.500 => 50.221.500 > 50.000.000
            'permasalahan' => 'Tambahan titik biopori di ujung gang.',
            'prioritas' => 4,
            'kelompok_sasaran' => 'Warga RT 01',
            'alamat_lokasi' => 'Gang Melati RT 01',
        ])->assertSessionHasErrors('volume');
    }

    public function test_admin_dan_ketua_rt_isolasi_wilayah_serta_status_rw(): void
    {
        $ketuaRt01 = User::query()->where('email', 'rt01@rw01.id')->firstOrFail();
        $admin = User::query()->where('email', 'admin@rw01.id')->firstOrFail();
        $rt02 = Rt::query()->where('nomor_rt', '02')->firstOrFail();
        $usulanRt02 = Usulan::query()->where('rt_id', $rt02->id)->firstOrFail();

        // Ketua RT 01 melihat usulan RT 01 namun tidak melihat usulan RT 02
        $this->actingAs($ketuaRt01)
            ->get(route('admin.usulan.index'))
            ->assertOk()
            ->assertSee('MUS-202612-0001')
            ->assertDontSee('MUS-202612-0002');

        // Ketua RT 01 dilarang mengedit atau menghapus usulan RT 02
        $this->actingAs($ketuaRt01)
            ->get(route('admin.usulan.edit', $usulanRt02))
            ->assertForbidden();

        // Ketua RT 01 juga tidak bisa menyetujui status RW
        $this->actingAs($ketuaRt01)
            ->patch(route('admin.usulan.update_status', $usulanRt02), ['status' => 'prioritas_musrenbang'])
            ->assertForbidden();

        // Admin RW membuka form create, edit, referensi kamus & menyetujui prioritas usulan
        $this->actingAs($admin)
            ->get(route('admin.usulan.create', ['jenis_usulan' => 'musrenbang']))
            ->assertOk()
            ->assertSee('Form Usulan Kegiatan', false);

        $this->actingAs($admin)
            ->get(route('admin.usulan.edit', $usulanRt02))
            ->assertOk()
            ->assertSee($usulanRt02->uraian_usulan);

        $this->actingAs($admin)
            ->get(route('admin.usulan.kamus', ['jenis_usulan' => 'musrenbang']))
            ->assertOk()
            ->assertSee('Lampiran IA: Kamus Musrenbang (218 Item)');

        $this->actingAs($admin)
            ->patch(route('admin.usulan.update_status', $usulanRt02), ['status' => 'prioritas_musrenbang'])
            ->assertRedirect();

        $this->assertSame('prioritas_musrenbang', $usulanRt02->fresh()->status);
    }

    public function test_export_excel_form_2_3_musrenbang_dan_form_1_3_rtb_sesuai_template(): void
    {
        $admin = User::query()->where('email', 'admin@rw01.id')->firstOrFail();
        $rt01 = Rt::query()->where('nomor_rt', '01')->firstOrFail();

        // 1. Test Export Excel Form 2.3 (Musrenbang RW)
        $resMusren = $this->actingAs($admin)
            ->get(route('admin.usulan.export.excel', ['jenis_usulan' => 'musrenbang']));

        $resMusren->assertOk();
        $fileMusren = $resMusren->getFile()->getPathname();
        $wbMusren = IOFactory::load($fileMusren);
        $sheetMusren = $wbMusren->getSheet(0);

        $this->assertSame('Form 2.3', $sheetMusren->getTitle());
        $this->assertSame('Form 2.3 (Lampiran Berita Acara Rembug RW)', $sheetMusren->getCell('A1')->getValue());
        $this->assertSame("REKAPITULASI DAFTAR USULAN\nMUSRENBANG", $sheetMusren->getCell('A2')->getValue());
        $this->assertSame('RW : 01', $sheetMusren->getCell('A3')->getValue());
        $this->assertSame('Kelurahan : Pandanwangi', $sheetMusren->getCell('A4')->getValue());
        $this->assertSame('=D11*F11', $sheetMusren->getCell('G11')->getValue());
        $this->assertSame('Total Biaya', $sheetMusren->getCell('A13')->getValue());
        $this->assertSame('=SUM(G11:G12)', $sheetMusren->getCell('G13')->getValue());
        $this->assertSame('Ketua RW 01', $sheetMusren->getCell('B16')->getValue());
        $this->assertSame('Lurah Pandanwangi', $sheetMusren->getCell('B23')->getValue());

        // 2. Test Export Excel Form 1.3 (RT Berkelas / RTB untuk RT 01)
        $resRtb = $this->actingAs($admin)
            ->get(route('admin.usulan.export.excel', ['jenis_usulan' => 'rtb', 'rt_id' => $rt01->id]));

        $resRtb->assertOk();
        $fileRtb = $resRtb->getFile()->getPathname();
        $wbRtb = IOFactory::load($fileRtb);
        $sheetRtb = $wbRtb->getSheet(0);

        $this->assertSame('Form 1.3', $sheetRtb->getTitle());
        $this->assertSame('Form 1.3 (Lampiran Berita Acara Rembug RT)', $sheetRtb->getCell('A1')->getValue());
        $this->assertSame('RT : 01', $sheetRtb->getCell('A3')->getValue());
        $this->assertSame('RW : 01', $sheetRtb->getCell('C3')->getValue());
        $this->assertStringStartsWith('RT001 RW001_', (string) $sheetRtb->getCell('B11')->getValue());
        $this->assertStringStartsWith('#RTB_', (string) $sheetRtb->getCell('C11')->getValue());
        $this->assertSame('=D11*F11', $sheetRtb->getCell('G11')->getValue());
        $this->assertSame('#,##0.00', $sheetRtb->getStyle('G11')->getNumberFormat()->getFormatCode());
        $this->assertSame('Total Biaya', $sheetRtb->getCell('A12')->getValue());
        $this->assertSame('=SUM(G11:G11)', $sheetRtb->getCell('G12')->getValue());
        $this->assertSame('Ketua RT 01', $sheetRtb->getCell('B15')->getValue());
        $this->assertSame('Ketua RW 01', $sheetRtb->getCell('B22')->getValue());

        // 3. Pastikan ekspor publik juga bekerja
        $this->get(route('public.usulan.export.excel', ['jenis_usulan' => 'musrenbang']))
            ->assertOk();
    }

    public function test_validasi_batas_pagu_nominal_rtb_50jt_dan_musrenbang_63jt(): void
    {
        $admin = User::query()->where('email', 'admin@rw01.id')->firstOrFail();
        $rt01 = Rt::query()->where('nomor_rt', '01')->firstOrFail();
        $rt03 = Rt::query()->where('nomor_rt', '03')->firstOrFail();

        // Total Musrenbang seeded: 44.580.000 + 13.632.000 = 58.212.000 (sisa Rp 4.788.000)
        $kamusMusrenSumur = KamusUsulan::query()
            ->where('jenis_usulan', 'musrenbang')
            ->where('uraian', 'like', '%Pengecekan kualitas air sumur%')
            ->firstOrFail(); // Harga Rp 790.000

        // 1. Tambah Musrenbang > sisa pagu RW (10 x 790.000 = 7.900.000 -> total 66.112.000 > 63 jt) ditolak
        $this->actingAs($admin)->post(route('admin.usulan.store'), [
            'jenis_usulan' => 'musrenbang',
            'rt_id' => $rt03->id,
            'kamus_usulan_id' => $kamusMusrenSumur->id,
            'volume' => 10,
            'permasalahan' => 'Warga membutuhkan uji laboratorium kualitas air sumur.',
            'prioritas' => 3,
            'kelompok_sasaran' => 'Warga RT 03 RW 01',
            'alamat_lokasi' => 'Jl. Kenanga RT 03 RW 01',
        ])->assertSessionHasErrors('volume');

        // 2. Tambah Musrenbang sesuai sisa pagu RW (5 x 790.000 = 3.950.000 -> total 62.162.000 <= 63 jt) berhasil
        $this->actingAs($admin)->post(route('admin.usulan.store'), [
            'jenis_usulan' => 'musrenbang',
            'rt_id' => $rt03->id,
            'kamus_usulan_id' => $kamusMusrenSumur->id,
            'volume' => 5,
            'permasalahan' => 'Warga membutuhkan uji laboratorium kualitas air sumur.',
            'prioritas' => 3,
            'kelompok_sasaran' => 'Warga RT 03 RW 01',
            'alamat_lokasi' => 'Jl. Kenanga RT 03 RW 01',
        ])->assertRedirect(route('admin.usulan.index', ['jenis_usulan' => 'musrenbang']));

        $this->assertEquals(62162000.00, Usulan::usedBudget('musrenbang'));

        // 3. Edit usulan existing tidak boleh mendobelkan nominal lamanya
        $musren01 = Usulan::query()->where('kode_usulan', 'MUS-202612-0001')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.usulan.update', $musren01), [
            'jenis_usulan' => 'musrenbang',
            'rt_id' => $rt01->id,
            'kamus_usulan_id' => $musren01->kamus_usulan_id,
            'volume' => 101, // +445.800 => total 62.607.800 <= 63 jt
            'permasalahan' => $musren01->permasalahan,
            'prioritas' => 1,
            'kelompok_sasaran' => $musren01->kelompok_sasaran,
            'alamat_lokasi' => $musren01->alamat_lokasi,
        ])->assertRedirect(route('admin.usulan.index', ['jenis_usulan' => 'musrenbang']));

        // 4. Status 'ditolak' membebaskan pagu, dan tidak boleh diaktifkan kembali jika melampaui pagu baru
        $musren02 = Usulan::query()->where('kode_usulan', 'MUS-202612-0002')->firstOrFail();
        $this->actingAs($admin)
            ->patch(route('admin.usulan.update_status', $musren02), ['status' => 'ditolak'])
            ->assertRedirect();

        // Sekarang sisa RW menjadi 63.000.000 - (45.025.800 + 3.950.000) = 14.024.200
        // Tambahkan usulan baru sebesar 10 x 790.000 = 7.900.000 (berhasil, sisa menjadi 6.124.200)
        $this->actingAs($admin)->post(route('admin.usulan.store'), [
            'jenis_usulan' => 'musrenbang',
            'rt_id' => $rt03->id,
            'kamus_usulan_id' => $kamusMusrenSumur->id,
            'volume' => 10,
            'permasalahan' => 'Pengujian air sumur tahap kedua.',
            'prioritas' => 4,
            'kelompok_sasaran' => 'Warga RT 03 RW 01',
            'alamat_lokasi' => 'Jl. Kenanga Timur RT 03 RW 01',
        ])->assertRedirect();

        // Mengaktifkan kembali MUS-202612-0002 (Rp 13.632.000 > sisa Rp 6.124.200) harus dicegah
        $this->actingAs($admin)
            ->patch(route('admin.usulan.update_status', $musren02), ['status' => 'disetujui_rw'])
            ->assertSessionHas('error');
        $this->assertSame('ditolak', $musren02->fresh()->status);

        // 5. Pagu RTB dihitung terpisah per RT (maks. Rp 50 jt tiap RT)
        $kamusRtbPaving = KamusUsulan::query()
            ->where('jenis_usulan', 'rtb')
            ->where('uraian', 'Paving 3 Dimensi K300')
            ->firstOrFail(); // Harga Rp 489.300

        // RT 03 memiliki pagu penuh Rp 50 jt tersendiri
        $this->actingAs($admin)->post(route('admin.usulan.store'), [
            'jenis_usulan' => 'rtb',
            'rt_id' => $rt03->id,
            'kamus_usulan_id' => $kamusRtbPaving->id,
            'volume' => 100, // Rp 48.930.000 <= 50 jt
            'permasalahan' => 'Paving lingkungan RT 03 perlu peremajaan.',
            'prioritas' => 1,
            'kelompok_sasaran' => 'Warga RT 03 RW 01',
            'alamat_lokasi' => 'Jl. Kenanga No. 5 RT 03 RW 01',
        ])->assertRedirect(route('admin.usulan.index', ['jenis_usulan' => 'rtb']));

        // Tambah Rp 4.893.000 lagi pada RT 03 (> Rp 50 jt) harus ditolak
        $this->actingAs($admin)->post(route('admin.usulan.store'), [
            'jenis_usulan' => 'rtb',
            'rt_id' => $rt03->id,
            'kamus_usulan_id' => $kamusRtbPaving->id,
            'volume' => 10,
            'permasalahan' => 'Tambahan paving gang buntu RT 03.',
            'prioritas' => 2,
            'kelompok_sasaran' => 'Warga RT 03 RW 01',
            'alamat_lokasi' => 'Gg. Buntu RT 03 RW 01',
        ])->assertSessionHasErrors('volume');
    }
}
