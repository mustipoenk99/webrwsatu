<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\LayananSurat;
use App\Models\Pengaduan;
use App\Models\Umkm;
use App\Models\Usulan;
use App\Services\KasRwService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan Dashboard Analitik Admin sesuai peran pengguna.
     * Ketua RT hanya melihat statistik & antrean surat untuk wilayah RT-nya.
     */
    public function index(KasRwService $kasRwService): View
    {
        $user = Auth::user()->loadMissing(['role', 'rt']);

        // Hitung antrean surat sesuai hak akses wilayah
        $suratQuery = LayananSurat::query()->visibleForUser($user);
        $suratPendingCount = (clone $suratQuery)
            ->whereIn('status', $user->isKetuaRt() ? ['pending_rt'] : ['pending_rt', 'disetujui_rt', 'diproses_rw'])
            ->count();

        $suratSelesaiCount = (clone $suratQuery)->where('status', 'selesai')->count();

        // Laporan warga baru
        $aduanQuery = Pengaduan::query()
            ->when($user->isKetuaRt() && $user->rt_id, fn ($q) => $q->where('rt_id', $user->rt_id));
        $aduanBaruCount = (clone $aduanQuery)->where('status', 'baru')->count();

        // Statistik konten & kas
        $totalBeritaPublished = Berita::query()->published()->count();
        $totalUmkmAktif = Umkm::query()->active()->count();
        $totalUsulanMusrenbang = Usulan::query()->visibleForUser($user)->where('jenis_usulan', 'musrenbang')->count();
        $totalUsulanRtb = Usulan::query()->visibleForUser($user)->where('jenis_usulan', 'rtb')->count();
        $ringkasanKas = $kasRwService->getRingkasanSaldo();
        $grafikKas = $kasRwService->getGrafikBulanan(6);

        // 5 pengajuan surat terbaru untuk tindak lanjut cepat
        $suratTerbaru = LayananSurat::query()
            ->with('rt:id,nomor_rt,nama_rt')
            ->visibleForUser($user)
            ->latest()
            ->limit(5)
            ->get();

        // 5 pengaduan terbaru
        $aduanTerbaru = (clone $aduanQuery)
            ->with('rt:id,nomor_rt,nama_rt')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'user',
            'suratPendingCount',
            'suratSelesaiCount',
            'aduanBaruCount',
            'totalBeritaPublished',
            'totalUmkmAktif',
            'totalUsulanMusrenbang',
            'totalUsulanRtb',
            'ringkasanKas',
            'grafikKas',
            'suratTerbaru',
            'aduanTerbaru'
        ));
    }
}
