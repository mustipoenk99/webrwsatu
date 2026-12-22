<?php

namespace App\Http\Controllers\Public;

use App\Exports\UsulanExcelExporter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UsulanRequest;
use App\Models\Berita;
use App\Models\KamusUsulan;
use App\Models\KasRw;
use App\Models\LayananSurat;
use App\Models\Pengaduan;
use App\Models\Pengurus;
use App\Models\Rt;
use App\Models\Umkm;
use App\Models\Usulan;
use App\Services\KasRwService;
use App\Services\KodeGeneratorService;
use App\Services\SettingService;
use App\Traits\HandlesPublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortalController extends Controller
{
    use HandlesPublicUpload;
    /**
     * Halaman Profil RW 01: Sejarah, Visi Misi, Bagan Struktur Organisasi, Daftar RT, & Peta Lokasi.
     */
    public function profil(): View
    {
        $allPengurus = Pengurus::query()->active()->get();
        $pengurusIntiRw = $allPengurus->where('tingkatan', 'rw')->values();

        // Pisahkan posisi puncak (Ketua RW), Wakil Ketua RW, dan jajaran harian (Sekretaris/Bendahara)
        $ketuaRw = $pengurusIntiRw->first(function (Pengurus $p) {
            $jab = strtolower($p->jabatan);
            return str_contains($jab, 'ketua') && !str_contains($jab, 'wakil');
        }) ?? $pengurusIntiRw->first();

        $wakilKetuaRw = $pengurusIntiRw->first(function (Pengurus $p) use ($ketuaRw) {
            return $p->id !== $ketuaRw?->id && str_contains(strtolower($p->jabatan), 'wakil');
        });

        $pengurusHarian = $pengurusIntiRw->filter(
            fn (Pengurus $p) => $p->id !== $ketuaRw?->id && $p->id !== $wakilKetuaRw?->id
        )->values();

        $seksiRw = $allPengurus->where('tingkatan', 'seksi')->values();
        $pengurusRtMap = $allPengurus->where('tingkatan', 'rt')->whereNotNull('rt_id')->keyBy('rt_id');
        $mantanKetuaRw = $allPengurus->where('tingkatan', 'mantan_ketua')->values();
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        $bagan = [
            'ketua' => $ketuaRw,
            'wakil' => $wakilKetuaRw,
            'inti' => $pengurusHarian,
            'seksi' => $seksiRw,
            'pengurusRtMap' => $pengurusRtMap,
            'periode' => $ketuaRw?->periode ?? '2024 - 2029',
        ];

        return view('public.profil', compact('bagan', 'mantanKetuaRw', 'daftarRt'));
    }

    /**
     * Daftar Berita & Agenda dengan filter kategori dan pencarian kata kunci.
     */
    public function berita(Request $request): View
    {
        $kategori = $request->string('kategori')->toString();
        $q = trim($request->string('q')->toString());

        $berita = Berita::query()
            ->with('author:id,name')
            ->published()
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('judul', 'like', "%{$q}%")
                        ->orWhere('ringkasan', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->paginate(9)
            ->withQueryString();

        return view('public.berita.index', compact('berita', 'kategori', 'q'));
    }

    /**
     * Detail artikel Berita / Agenda.
     */
    public function beritaShow(string $slug): View
    {
        $artikel = Berita::query()
            ->with('author:id,name')
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $artikel->increment('views_count');

        $beritaLain = Berita::query()
            ->published()
            ->where('id', '!=', $artikel->id)
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        return view('public.berita.show', compact('artikel', 'beritaLain'));
    }

    /**
     * Transparansi Keuangan Kas RW (Grafik + Ringkasan Tabel tanpa data pribadi warga).
     */
    public function keuangan(Request $request, KasRwService $kasRwService): View
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = $request->integer('bulan');
        $ringkasan = $kasRwService->getRingkasanSaldo();
        $grafik = $kasRwService->getGrafikBulanan(6);

        $transaksi = KasRw::query()
            ->verified()
            ->whereYear('tanggal_transaksi', $tahun)
            ->when($bulan >= 1 && $bulan <= 12, fn ($q) => $q->whereMonth('tanggal_transaksi', $bulan))
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('public.keuangan', compact('ringkasan', 'grafik', 'transaksi', 'tahun', 'bulan'));
    }

    /**
     * Unduh laporan ringkas Transparansi Kas RW format PDF (tanpa data pribadi warga).
     */
    public function keuanganPdf(Request $request, KasRwService $kasRwService): mixed
    {
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = $request->integer('bulan');
        $ringkasan = $kasRwService->getRingkasanSaldo();

        $rows = KasRw::query()
            ->verified()
            ->whereYear('tanggal_transaksi', $tahun)
            ->when($bulan >= 1 && $bulan <= 12, fn ($q) => $q->whereMonth('tanggal_transaksi', $bulan))
            ->orderBy('tanggal_transaksi')
            ->get();

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.kas_rw_pdf', [
                'rows' => $rows,
                'ringkasan' => $ringkasan,
                'tahun' => $tahun,
                'generatedAt' => now(),
            ])->setPaper('a4', 'portrait');

            return $pdf->download("transparansi-kas-rw01-{$tahun}.pdf");
        }

        return view('exports.kas_rw_pdf', [
            'rows' => $rows,
            'ringkasan' => $ringkasan,
            'tahun' => $tahun,
            'generatedAt' => now(),
            'browserPrint' => true,
        ]);
    }

    /**
     * Direktori Potensi & UMKM Warga RW 01.
     */
    public function umkm(Request $request): View
    {
        $kategori = $request->string('kategori')->toString();
        $q = trim($request->string('q')->toString());

        $umkm = Umkm::query()
            ->with('rt:id,nomor_rt,nama_rt')
            ->active()
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('nama_usaha', 'like', "%{$q}%")
                        ->orWhere('produk_unggulan', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('public.umkm', compact('umkm', 'kategori', 'q'));
    }

    /**
     * Halaman Layanan Surat Online, Tracking Status, dan Pengaduan Warga.
     */
    public function layanan(Request $request): View
    {
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();
        $trackingCode = trim($request->string('kode_tracking')->toString());
        $tiketCode = trim($request->string('kode_tiket')->toString());
        $hasilTracking = null;
        $hasilTiket = null;
        $suratSaya = collect();

        if ($trackingCode !== '') {
            $hasilTracking = LayananSurat::query()
                ->with('rt:id,nomor_rt,nama_rt')
                ->where('kode_tracking', $trackingCode)
                ->first();
        }

        if ($tiketCode !== '') {
            $hasilTiket = Pengaduan::query()
                ->with('rt:id,nomor_rt,nama_rt')
                ->where('kode_tiket', $tiketCode)
                ->first();
        }

        if (Auth::check()) {
            $suratSaya = LayananSurat::query()
                ->with('rt:id,nomor_rt,nama_rt')
                ->where('user_id', Auth::id())
                ->latest()
                ->get();
        }

        return view('public.layanan', compact(
            'daftarRt',
            'trackingCode',
            'hasilTracking',
            'tiketCode',
            'hasilTiket',
            'suratSaya'
        ));
    }

    /**
     * Simpan pengajuan surat baru (khusus warga yang sudah mendaftar & login).
     */
    public function storeSurat(Request $request, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $validated = $request->validate([
            'rt_id' => ['required', 'exists:rt,id'],
            'jenis_surat' => ['required', 'in:' . implode(',', array_keys(LayananSurat::JENIS_LABELS))],
            'nama_pemohon' => ['required', 'string', 'max:120'],
            'nik_pemohon' => ['required', 'digits:16'],
            'tempat_lahir' => ['nullable', 'string', 'max:80'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'jenis_kelamin' => ['nullable', 'in:L,P'],
            'telepon_pemohon' => ['required', 'string', 'max:20'],
            'alamat_pemohon' => ['required', 'string', 'max:500'],
            'pekerjaan' => ['required', 'string', 'max:80'],
            'status_pernikahan' => ['required', 'in:' . implode(',', LayananSurat::STATUS_PERNIKAHAN_OPTIONS)],
            'pendidikan' => ['required', 'in:' . implode(',', LayananSurat::PENDIDIKAN_OPTIONS)],
            'keperluan' => ['required', 'string', 'max:1000'],
            'dokumen_pendukung' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'catatan_pemohon' => ['nullable', 'string', 'max:500'],
            // Rincian opsional Surat Pengantar & Surat Keterangan
            'agama' => ['nullable', 'string', 'max:40'],
            'nama_usaha' => ['nullable', 'string', 'max:150'],
            'rincian_keterangan' => ['nullable', 'string', 'max:300'],
            // Rincian khusus Surat Keterangan Kematian
            'nama_almarhum' => ['required_if:jenis_surat,kematian', 'nullable', 'string', 'max:120'],
            'nik_almarhum' => ['nullable', 'digits:16'],
            'jenis_kelamin_almarhum' => ['nullable', 'in:L,P'],
            'usia_almarhum' => ['nullable', 'integer', 'min:0', 'max:150'],
            'tanggal_meninggal' => ['required_if:jenis_surat,kematian', 'nullable', 'string', 'max:80'],
            'waktu_meninggal' => ['nullable', 'string', 'max:20'],
            'tempat_meninggal' => ['required_if:jenis_surat,kematian', 'nullable', 'string', 'max:160'],
            'sebab_kematian' => ['nullable', 'string', 'max:160'],
            'hubungan_pelapor' => ['nullable', 'string', 'max:60'],
        ], [
            'pekerjaan.required' => 'Pekerjaan pemohon wajib diisi.',
            'status_pernikahan.required' => 'Status pernikahan wajib dipilih.',
            'pendidikan.required' => 'Pendidikan terakhir wajib dipilih.',
            'nama_almarhum.required_if' => 'Nama lengkap almarhum/almarhumah wajib diisi untuk Surat Kematian.',
            'tanggal_meninggal.required_if' => 'Hari/tanggal meninggal wajib diisi untuk Surat Kematian.',
            'tempat_meninggal.required_if' => 'Tempat meninggal wajib diisi untuk Surat Kematian.',
        ]);

        // Simpan dokumen sensitif (KTP/KK) di disk private 'local' (root: storage/app/private)
        $dokumenPath = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $dokumenPath = $request->file('dokumen_pendukung')->store('surat', 'local');
        }

        $dataTambahan = array_filter([
            'pekerjaan' => $validated['pekerjaan'],
            'status_pernikahan' => $validated['status_pernikahan'],
            'pendidikan' => $validated['pendidikan'],
            'agama' => $validated['agama'] ?? null,
            'nama_usaha' => $validated['nama_usaha'] ?? null,
            'rincian_keterangan' => $validated['rincian_keterangan'] ?? null,
            'nama_almarhum' => $validated['nama_almarhum'] ?? null,
            'nik_almarhum' => $validated['nik_almarhum'] ?? null,
            'jenis_kelamin_almarhum' => $validated['jenis_kelamin_almarhum'] ?? null,
            'usia_almarhum' => $validated['usia_almarhum'] ?? null,
            'tanggal_meninggal' => $validated['tanggal_meninggal'] ?? null,
            'waktu_meninggal' => $validated['waktu_meninggal'] ?? null,
            'tempat_meninggal' => $validated['tempat_meninggal'] ?? null,
            'sebab_kematian' => $validated['sebab_kematian'] ?? null,
            'hubungan_pelapor' => $validated['hubungan_pelapor'] ?? null,
        ], static fn ($v) => $v !== null && $v !== '');

        $kodeTracking = $kodeGen->kodeTrackingSurat();

        LayananSurat::create([
            'user_id' => Auth::id(),
            'kode_tracking' => $kodeTracking,
            'rt_id' => $validated['rt_id'],
            'jenis_surat' => $validated['jenis_surat'],
            'nama_pemohon' => $validated['nama_pemohon'],
            'nik_pemohon' => Crypt::encryptString($validated['nik_pemohon']),
            'tempat_lahir' => $validated['tempat_lahir'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
            'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
            'telepon_pemohon' => $validated['telepon_pemohon'],
            'alamat_pemohon' => $validated['alamat_pemohon'],
            'keperluan' => $validated['keperluan'],
            'data_tambahan' => $dataTambahan ?: null,
            'dokumen_pendukung' => $dokumenPath,
            'catatan_pemohon' => $validated['catatan_pemohon'] ?? null,
            'status' => 'pending_rt',
        ]);

        return redirect()
            ->route('public.layanan', ['kode_tracking' => $kodeTracking])
            ->with('success_surat', "Pengajuan surat berhasil dikirim! Simpan Kode Tracking Anda: {$kodeTracking}");
    }

    /**
     * Cetak surat resmi (PDF / pratinjau) oleh warga pemilik surat setelah status selesai.
     */
    public function cetakSurat(Request $request, LayananSurat $surat, SettingService $settingService): mixed
    {
        $this->authorize('printOwn', $surat);
        $surat->load(['rt', 'verifiedRtBy', 'processedRwBy']);
        $settings = $settingService->allPublic();

        if ($request->boolean('preview') || !class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            return view('exports.cetak_surat', [
                'surat' => $surat,
                'settings' => $settings,
                'browserPrint' => true,
            ]);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.cetak_surat', [
            'surat' => $surat,
            'settings' => $settings,
            'browserPrint' => false,
        ])->setPaper('a4', 'portrait');

        return $pdf->download("surat-{$surat->kode_tracking}.pdf");
    }

    /**
     * Simpan laporan pengaduan / aspirasi warga.
     */
    public function storePengaduan(Request $request, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $validated = $request->validate([
            'rt_id' => ['nullable', 'exists:rt,id'],
            'nama_pelapor' => ['required', 'string', 'max:120'],
            'telepon_pelapor' => ['nullable', 'string', 'max:20'],
            'kategori' => ['required', 'in:' . implode(',', array_keys(Pengaduan::KATEGORI_LABELS))],
            'judul' => ['required', 'string', 'max:180'],
            'isi_laporan' => ['required', 'string', 'max:2000'],
            'lokasi_kejadian' => ['nullable', 'string', 'max:200'],
            'foto_bukti' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_anonim' => ['nullable', 'boolean'],
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_bukti')) {
            $fotoPath = $request->file('foto_bukti')->store('pengaduan', 'public');
        }

        $kodeTiket = $kodeGen->kodeTiketPengaduan();

        Pengaduan::create([
            'kode_tiket' => $kodeTiket,
            'rt_id' => $validated['rt_id'] ?? null,
            'nama_pelapor' => $validated['nama_pelapor'],
            'telepon_pelapor' => $validated['telepon_pelapor'] ?? null,
            'kategori' => $validated['kategori'],
            'judul' => $validated['judul'],
            'isi_laporan' => $validated['isi_laporan'],
            'lokasi_kejadian' => $validated['lokasi_kejadian'] ?? null,
            'foto_bukti' => $fotoPath,
            'is_anonim' => $request->boolean('is_anonim'),
            'status' => 'baru',
        ]);

        return redirect()
            ->route('public.layanan')
            ->with('success_aduan', "Laporan/aspirasi Anda telah diterima dengan Kode Tiket: {$kodeTiket}");
    }

    /**
     * Halaman Kontak Sekretariat RW 01.
     */
    public function kontak(): View
    {
        return view('public.kontak');
    }

    /**
     * Halaman Usulan Musrenbang (Lampiran IA) & RT Berkelas (Lampiran II).
     * Pengajuan usulan dibuka untuk warga/operator terdaftar, sedangkan rekapitulasi & ekspor Excel dapat dipantau terbuka.
     */
    public function usulan(Request $request): View
    {
        $jenis = in_array($request->string('jenis_usulan')->toString(), ['musrenbang', 'rtb'], true)
            ? $request->string('jenis_usulan')->toString()
            : '';
        $rtFilter = $request->integer('rt_id');

        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        $usulans = Usulan::query()
            ->with(['rt:id,nomor_rt,nama_rt', 'kamus:id,no_urut,lampiran,kode_program,sub_kegiatan', 'pengusul:id,name'])
            ->when($jenis !== '', fn ($q) => $q->where('jenis_usulan', $jenis))
            ->when($rtFilter > 0, fn ($q) => $q->where('rt_id', $rtFilter))
            ->orderBy('prioritas')
            ->latest('id')
            ->paginate(12)
            ->withQueryString();

        $stats = [
            'count_musrenbang' => Usulan::query()->where('jenis_usulan', 'musrenbang')->count(),
            'biaya_musrenbang' => (float) Usulan::query()->where('jenis_usulan', 'musrenbang')->sum('subtotal_biaya'),
            'count_rtb' => Usulan::query()->where('jenis_usulan', 'rtb')->count(),
            'biaya_rtb' => (float) Usulan::query()->where('jenis_usulan', 'rtb')->sum('subtotal_biaya'),
            'kamus_musrenbang' => KamusUsulan::query()->active()->where('jenis_usulan', 'musrenbang')->count(),
            'kamus_rtb' => KamusUsulan::query()->active()->where('jenis_usulan', 'rtb')->count(),
        ];

        $user = Auth::user()?->loadMissing(['role', 'rt']);
        $kamusItems = $user ? KamusUsulan::payloadForForm() : [];
        $paguSummary = Usulan::paguSummaryPayload(2028);

        return view('public.usulan', compact(
            'daftarRt',
            'usulans',
            'jenis',
            'rtFilter',
            'stats',
            'user',
            'kamusItems',
            'paguSummary'
        ));
    }

    /**
     * Simpan pengajuan usulan Musrenbang / RTB dari warga atau pengurus yang sudah masuk.
     */
    public function storeUsulan(UsulanRequest $request, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $kamus = $request->resolvedKamus();
        $lampiranPath = $this->replacePublicFile($request->file('lampiran_foto'), null, 'usulan');
        $kodeUsulan = $kodeGen->kodeUsulan($kamus->jenis_usulan);

        Usulan::create(array_merge(
            Usulan::attributesFromKamus($kamus, $request->validated(), $lampiranPath),
            [
                'kode_usulan' => $kodeUsulan,
                'user_id' => Auth::id(),
                'status' => 'diajukan',
            ]
        ));

        return redirect()
            ->route('public.usulan', ['jenis_usulan' => $kamus->jenis_usulan])
            ->with('success_usulan', "Usulan {$kodeUsulan} berhasil diajukan dan masuk daftar rekapitulasi RW 01!");
    }

    /**
     * Unduh Rekapitulasi Usulan ke Excel (Form 2.3 Musrenbang atau Form 1.3 RT Berkelas).
     */
    public function exportUsulanExcel(
        Request $request,
        UsulanExcelExporter $exporter,
        SettingService $settingService
    ): BinaryFileResponse {
        $jenis = $request->string('jenis_usulan')->toString() === 'rtb' ? 'rtb' : 'musrenbang';
        $rtFilterId = $request->integer('rt_id');

        $usulans = Usulan::query()
            ->with(['rt', 'kamus'])
            ->where('jenis_usulan', $jenis)
            ->when($rtFilterId > 0, fn ($q) => $q->where('rt_id', $rtFilterId))
            ->orderBy('prioritas')
            ->orderBy('id')
            ->get();

        $filterRt = $rtFilterId > 0 ? Rt::query()->find($rtFilterId) : null;

        return $exporter->download($jenis, $usulans, $settingService->allPublic(), $filterRt);
    }
}
