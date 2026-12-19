<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\VerifikasiSuratRequest;
use App\Models\LayananSurat;
use App\Models\Rt;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LayananSuratController extends Controller
{
    /**
     * Tampilkan daftar pengajuan surat warga.
     * Ketua RT otomatis hanya melihat pengajuan dari warga di RT masing-masing.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', LayananSurat::class);

        $user = Auth::user()->loadMissing(['role', 'rt']);
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis_surat')->toString();
        $rtFilter = $request->integer('rt_id');
        $q = trim($request->string('q')->toString());

        $suratList = $this->filteredQuery($request)
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        return view('admin.surat.index', compact(
            'user',
            'suratList',
            'daftarRt',
            'status',
            'jenis',
            'rtFilter',
            'q'
        ));
    }

    /**
     * Tampilkan detail permohonan surat beserta kontrol verifikasi RT / proses RW.
     */
    public function show(LayananSurat $surat): View
    {
        $this->authorize('view', $surat);
        $surat->load(['rt', 'verifiedRtBy', 'processedRwBy']);

        return view('admin.surat.show', compact('surat'));
    }

    /**
     * Verifikasi atau tolak pengajuan surat oleh Ketua RT (atau Super Admin).
     */
    public function verifyRt(VerifikasiSuratRequest $request, LayananSurat $surat): RedirectResponse
    {
        $this->authorize('verifyRt', $surat);

        $aksi = $request->input('aksi');
        $newStatus = $aksi === 'setujui' ? 'disetujui_rt' : 'ditolak';

        $surat->update([
            'status' => $newStatus,
            'catatan_verifikasi' => $request->input('catatan_verifikasi')
                ?: ($aksi === 'setujui' ? 'Diverifikasi dan disetujui oleh Ketua RT.' : null),
            'verified_rt_by' => Auth::id(),
            'verified_rt_at' => now(),
        ]);

        return redirect()
            ->route('admin.surat.show', $surat)
            ->with('success', $aksi === 'setujui'
                ? 'Pengajuan surat disetujui di tingkat RT dan diteruskan ke Pengurus RW.'
                : 'Pengajuan surat telah ditolak.');
    }

    /**
     * Proses penerbitan nomor surat & penyelesaian oleh Pengurus RW / Super Admin.
     */
    public function processRw(VerifikasiSuratRequest $request, LayananSurat $surat): RedirectResponse
    {
        $this->authorize('processRw', $surat);

        $validated = $request->validated();
        $updateData = [
            'status' => $validated['status'],
            'nomor_surat' => $validated['nomor_surat'] ?? $surat->nomor_surat,
            'catatan_verifikasi' => $validated['catatan_verifikasi'] ?? $surat->catatan_verifikasi,
            'processed_rw_by' => Auth::id(),
        ];

        if ($validated['status'] === 'selesai') {
            $updateData['completed_at'] = now();
        }

        if ($request->hasFile('file_surat_hasil')) {
            if ($surat->file_surat_hasil && Storage::disk('local')->exists($surat->file_surat_hasil)) {
                Storage::disk('local')->delete($surat->file_surat_hasil);
            }
            $updateData['file_surat_hasil'] = $request->file('file_surat_hasil')->store('surat_hasil', 'local');
        }

        $surat->update($updateData);

        return redirect()
            ->route('admin.surat.show', $surat)
            ->with('success', 'Status pengajuan surat tingkat RW berhasil diperbarui.');
    }

    /**
     * Unduh dokumen pendukung (KTP/KK) secara aman dari private storage.
     */
    public function downloadDokumen(LayananSurat $surat): StreamedResponse
    {
        $this->authorize('view', $surat);

        if (!$surat->dokumen_pendukung || !Storage::disk('local')->exists($surat->dokumen_pendukung)) {
            abort(404, 'Dokumen pendukung tidak ditemukan.');
        }

        return Storage::disk('local')->download($surat->dokumen_pendukung);
    }

    /**
     * Ekspor rekapitulasi pengajuan surat ke format CSV/Excel-ready.
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', LayananSurat::class);

        $rows = $this->filteredQuery($request)->latest()->get();
        $filename = 'rekap-layanan-surat-rw01-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            // Tambahkan UTF-8 BOM agar terbaca rapi saat dibuka langsung di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'Kode Tracking',
                'Tanggal Ajuan',
                'RT',
                'Jenis Surat',
                'Nama Pemohon',
                'NIK (Disamarkan)',
                'Telepon',
                'Keperluan',
                'Nomor Surat',
                'Status',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->kode_tracking,
                    $row->created_at?->format('Y-m-d H:i'),
                    $row->rt?->nama_rt ?? '-',
                    $row->jenis_surat_label,
                    $row->nama_pemohon,
                    $row->masked_nik,
                    $row->telepon_pemohon,
                    $row->keperluan,
                    $row->nomor_surat ?? '-',
                    $row->status_label,
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Ekspor / Tampilan cetak rekapitulasi pengajuan surat format PDF.
     */
    public function exportPdf(Request $request): mixed
    {
        $this->authorize('viewAny', LayananSurat::class);

        $rows = $this->filteredQuery($request)->latest()->get();

        // Gunakan DomPDF otomatis bila package barryvdh/laravel-dompdf tersedia
        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.rekap_surat_pdf', [
                'rows' => $rows,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download('rekap-layanan-surat-rw01-' . now()->format('Ymd') . '.pdf');
        }

        // Fallback halaman cetak siap Print-to-PDF browser
        return view('exports.rekap_surat_pdf', [
            'rows' => $rows,
            'generatedAt' => now(),
            'browserPrint' => true,
        ]);
    }

    /**
     * Cetak / unduh PDF resmi surat tunggal (Surat Pengantar, Keterangan, atau Kematian).
     */
    public function cetak(Request $request, LayananSurat $surat, SettingService $settingService): mixed
    {
        $this->authorize('view', $surat);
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
     * Helper terpusat untuk filter dan isolasi RT pada daftar/ekspor surat.
     */
    private function filteredQuery(Request $request)
    {
        $user = Auth::user();
        $status = $request->string('status')->toString();
        $jenis = $request->string('jenis_surat')->toString();
        $rtFilter = $request->integer('rt_id');
        $q = trim($request->string('q')->toString());

        return LayananSurat::query()
            ->with('rt:id,nomor_rt,nama_rt')
            ->visibleForUser($user)
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($jenis !== '', fn ($query) => $query->where('jenis_surat', $jenis))
            ->when(!$user->isKetuaRt() && $rtFilter > 0, fn ($query) => $query->where('rt_id', $rtFilter))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('kode_tracking', 'like', "%{$q}%")
                        ->orWhere('nama_pemohon', 'like', "%{$q}%");
                });
            });
    }
}
