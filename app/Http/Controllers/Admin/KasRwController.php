<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KasRwRequest;
use App\Models\KasRw;
use App\Services\KasRwService;
use App\Services\KodeGeneratorService;
use App\Traits\HandlesPublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class KasRwController extends Controller
{
    use HandlesPublicUpload;

    public function index(Request $request, KasRwService $kasRwService): View
    {
        $jenis = $request->string('jenis')->toString();
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = $request->integer('bulan');

        $transaksi = $this->filteredQuery($request)
            ->orderByDesc('tanggal_transaksi')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $ringkasan = $kasRwService->getRingkasanSaldo();

        return view('admin.kas.index', compact('transaksi', 'ringkasan', 'jenis', 'tahun', 'bulan'));
    }

    public function create(): View
    {
        $kas = new KasRw([
            'tanggal_transaksi' => now()->toDateString(),
            'jenis' => 'pemasukan',
            'is_verified' => true,
        ]);

        return view('admin.kas.create', compact('kas'));
    }

    public function store(KasRwRequest $request, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['kode_transaksi'] = $kodeGen->kodeTransaksiKas();
        $data['is_verified'] = $request->boolean('is_verified', true);
        $data['bukti_transaksi'] = $this->replacePublicFile($request->file('bukti_transaksi'), null, 'kas_bukti');

        KasRw::create($data);

        return redirect()->route('admin.kas.index')
            ->with('success', 'Transaksi kas RW berhasil dicatat.');
    }

    public function edit(KasRw $kas): View
    {
        return view('admin.kas.edit', compact('kas'));
    }

    public function update(KasRwRequest $request, KasRw $kas): RedirectResponse
    {
        $data = $request->validated();
        $data['is_verified'] = $request->boolean('is_verified');
        $data['bukti_transaksi'] = $this->replacePublicFile($request->file('bukti_transaksi'), $kas->bukti_transaksi, 'kas_bukti');

        $kas->update($data);

        return redirect()->route('admin.kas.index')
            ->with('success', 'Catatan transaksi kas berhasil diperbarui.');
    }

    public function destroy(KasRw $kas): RedirectResponse
    {
        $kas->delete();

        return redirect()->route('admin.kas.index')
            ->with('success', 'Catatan kas dipindahkan ke arsip.');
    }

    /**
     * Ekspor laporan kas RW ke format CSV/Excel-ready (tanpa data pribadi warga).
     */
    public function exportExcel(Request $request): StreamedResponse
    {
        $rows = $this->filteredQuery($request)->orderBy('tanggal_transaksi')->get();
        $filename = 'laporan-kas-rw01-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode Transaksi', 'Tanggal', 'Jenis', 'Kategori', 'Sumber/Tujuan', 'Uraian', 'Nominal (Rp)']);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $row->kode_transaksi,
                    $row->tanggal_transaksi->format('Y-m-d'),
                    ucfirst($row->jenis),
                    $row->kategori,
                    $row->sumber_atau_tujuan ?? '-',
                    $row->uraian,
                    number_format((float) $row->nominal, 2, '.', ''),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Ekspor laporan kas RW ke format PDF (DomPDF bila terpasang atau cetak PDF browser).
     */
    public function exportPdf(Request $request, KasRwService $kasRwService): mixed
    {
        $rows = $this->filteredQuery($request)->orderBy('tanggal_transaksi')->get();
        $ringkasan = $kasRwService->getRingkasanSaldo();
        $tahun = (int) $request->input('tahun', now()->year);

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('exports.kas_rw_pdf', [
                'rows' => $rows,
                'ringkasan' => $ringkasan,
                'tahun' => $tahun,
                'generatedAt' => now(),
            ])->setPaper('a4', 'portrait');

            return $pdf->download("laporan-kas-rw01-{$tahun}.pdf");
        }

        return view('exports.kas_rw_pdf', [
            'rows' => $rows,
            'ringkasan' => $ringkasan,
            'tahun' => $tahun,
            'generatedAt' => now(),
            'browserPrint' => true,
        ]);
    }

    private function filteredQuery(Request $request)
    {
        $jenis = $request->string('jenis')->toString();
        $tahun = (int) $request->input('tahun', now()->year);
        $bulan = $request->integer('bulan');

        return KasRw::query()
            ->with('pencatat:id,name')
            ->whereYear('tanggal_transaksi', $tahun)
            ->when($bulan >= 1 && $bulan <= 12, fn ($q) => $q->whereMonth('tanggal_transaksi', $bulan))
            ->when($jenis !== '', fn ($q) => $q->where('jenis', $jenis));
    }
}
