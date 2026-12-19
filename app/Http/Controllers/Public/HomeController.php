<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Galeri;
use App\Models\Pengurus;
use App\Models\Rt;
use App\Models\Umkm;
use App\Services\KasRwService;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman Beranda Portal Resmi RW 01 dengan seluruh data dinamis dari database.
     */
    public function index(KasRwService $kasRwService): View
    {
        // 1. Statistik Live Counter langsung dari tabel rt dan umkm (tanpa data personal warga)
        $statistik = [
            'jumlah_rt' => Rt::query()->active()->count(),
            'total_kk' => (int) Rt::query()->active()->sum('jumlah_kk'),
            'total_jiwa' => (int) Rt::query()->active()->sum('jumlah_jiwa'),
            'jumlah_umkm' => Umkm::query()->active()->count(),
        ];

        // 2. 4 Pengumuman & Berita terbaru (prioritas artikel yang disematkan / is_pinned)
        $beritaTerbaru = Berita::query()
            ->with('author:id,name')
            ->published()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        // 3. Jadwal Agenda Terdekat (Kerja Bakti, Posyandu, Rapat Warga)
        $agendaTerdekat = Berita::query()
            ->published()
            ->whereNotNull('tanggal_kegiatan')
            ->where('tanggal_kegiatan', '>=', now()->startOfDay())
            ->orderBy('tanggal_kegiatan')
            ->limit(3)
            ->get();

        // 4. Preview Galeri Kegiatan (maksimal 6 foto)
        $galeriPreview = Galeri::query()
            ->published()
            ->orderByDesc('is_featured')
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->limit(6)
            ->get();

        // 5. Ringkasan Saldo Kas RW terkini untuk blok transparansi cepat
        $ringkasanKas = $kasRwService->getRingkasanSaldo();

        // 6. Highlight UMKM Warga
        $umkmUnggulan = Umkm::query()
            ->with('rt:id,nomor_rt,nama_rt')
            ->active()
            ->orderByDesc('is_featured')
            ->latest()
            ->limit(3)
            ->get();

        // 7. Mantan Ketua RW yang pernah menjabat (untuk slider Jejak Pengabdian)
        $mantanKetuaRw = Pengurus::query()
            ->active()
            ->where('tingkatan', 'mantan_ketua')
            ->get();

        return view('public.home', compact(
            'statistik',
            'beritaTerbaru',
            'agendaTerdekat',
            'galeriPreview',
            'ringkasanKas',
            'umkmUnggulan',
            'mantanKetuaRw'
        ));
    }
}
