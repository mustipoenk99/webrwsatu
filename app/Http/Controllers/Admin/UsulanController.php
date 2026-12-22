<?php

namespace App\Http\Controllers\Admin;

use App\Exports\UsulanExcelExporter;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UsulanRequest;
use App\Models\KamusUsulan;
use App\Models\Rt;
use App\Models\Usulan;
use App\Services\KodeGeneratorService;
use App\Services\SettingService;
use App\Traits\HandlesPublicUpload;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UsulanController extends Controller
{
    use HandlesPublicUpload;

    /**
     * Daftar usulan Musrenbang (Form 2.3) & RT Berkelas (Form 1.3).
     * Ketua RT otomatis hanya melihat data RT miliknya.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Usulan::class);

        $user = Auth::user()->loadMissing(['role', 'rt']);
        $jenis = $request->string('jenis_usulan')->toString();
        $status = $request->string('status')->toString();
        $rtFilter = $request->integer('rt_id');
        $q = trim($request->string('q')->toString());

        $usulans = $this->filteredQuery($request)
            ->orderBy('prioritas')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $baseScope = Usulan::query()->visibleForUser($user);
        $stats = [
            'count_musrenbang' => (clone $baseScope)->where('jenis_usulan', 'musrenbang')->count(),
            'biaya_musrenbang' => (float) (clone $baseScope)->where('jenis_usulan', 'musrenbang')->sum('subtotal_biaya'),
            'count_rtb' => (clone $baseScope)->where('jenis_usulan', 'rtb')->count(),
            'biaya_rtb' => (float) (clone $baseScope)->where('jenis_usulan', 'rtb')->sum('subtotal_biaya'),
        ];

        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();
        $paguSummary = Usulan::paguSummaryPayload(2028);

        return view('admin.usulan.index', compact(
            'user',
            'usulans',
            'daftarRt',
            'jenis',
            'status',
            'rtFilter',
            'q',
            'stats',
            'paguSummary'
        ));
    }

    /**
     * Tampilkan Form 3-Langkah Entri Usulan Kegiatan sesuai Kamus Lampiran IA / II.
     */
    public function create(Request $request): View
    {
        $this->authorize('create', Usulan::class);

        $user = Auth::user()->loadMissing(['role', 'rt']);
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();
        $kamusItems = KamusUsulan::payloadForForm();
        $paguSummary = Usulan::paguSummaryPayload(2028);
        $defaultJenis = in_array($request->string('jenis_usulan')->toString(), ['musrenbang', 'rtb'], true)
            ? $request->string('jenis_usulan')->toString()
            : '';

        return view('admin.usulan.create', compact('user', 'daftarRt', 'kamusItems', 'paguSummary', 'defaultJenis'));
    }

    /**
     * Simpan usulan baru dengan sinkronisasi harga & satuan server-side dari Kamus Usulan.
     */
    public function store(UsulanRequest $request, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $this->authorize('create', Usulan::class);

        $kamus = $request->resolvedKamus();
        $lampiranPath = $this->replacePublicFile($request->file('lampiran_foto'), null, 'usulan');

        $payload = array_merge(
            Usulan::attributesFromKamus($kamus, $request->validated(), $lampiranPath),
            [
                'kode_usulan' => $kodeGen->kodeUsulan($kamus->jenis_usulan),
                'user_id' => Auth::id(),
                'status' => 'diajukan',
            ]
        );

        Usulan::create($payload);

        return redirect()
            ->route('admin.usulan.index', ['jenis_usulan' => $kamus->jenis_usulan])
            ->with('success', 'Usulan kegiatan berhasil disimpan sesuai Kamus Usulan (' . $kamus->lampiran . ').');
    }

    /**
     * Formulir ubah usulan yang sudah tercatat.
     */
    public function edit(Usulan $usulan): View
    {
        $this->authorize('update', $usulan);

        $user = Auth::user()->loadMissing(['role', 'rt']);
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();
        $kamusItems = KamusUsulan::payloadForForm();
        $paguSummary = Usulan::paguSummaryPayload((int) ($usulan->tahun_usulan ?: 2028), $usulan->id);
        $defaultJenis = $usulan->jenis_usulan;

        return view('admin.usulan.edit', compact('user', 'usulan', 'daftarRt', 'kamusItems', 'paguSummary', 'defaultJenis'));
    }

    /**
     * Simpan perubahan usulan kegiatan.
     */
    public function update(UsulanRequest $request, Usulan $usulan): RedirectResponse
    {
        $this->authorize('update', $usulan);

        $kamus = $request->resolvedKamus();
        $lampiranPath = $this->replacePublicFile(
            $request->file('lampiran_foto'),
            $usulan->lampiran_foto,
            'usulan'
        );

        $usulan->update(Usulan::attributesFromKamus($kamus, $request->validated(), $lampiranPath));

        return redirect()
            ->route('admin.usulan.index', ['jenis_usulan' => $kamus->jenis_usulan])
            ->with('success', "Usulan {$usulan->kode_usulan} berhasil diperbarui.");
    }

    /**
     * Hapus usulan (soft delete) & bersihkan lampiran publik jika tidak dipakai lagi.
     */
    public function destroy(Usulan $usulan): RedirectResponse
    {
        $this->authorize('delete', $usulan);

        $jenis = $usulan->jenis_usulan;
        $this->deletePublicFile($usulan->lampiran_foto);
        $usulan->delete();

        return redirect()
            ->route('admin.usulan.index', ['jenis_usulan' => $jenis])
            ->with('success', "Usulan {$usulan->kode_usulan} berhasil dihapus.");
    }

    /**
     * Verifikasi / penetapan status usulan tingkat RW (Super Admin & Pengurus RW).
     */
    public function updateStatus(Request $request, Usulan $usulan): RedirectResponse
    {
        $this->authorize('verifyRw', $usulan);

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Usulan::STATUS_LABELS))],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        // Jika usulan berstatus 'ditolak' akan diaktifkan lagi, pastikan tidak melampaui pagu wilayah.
        if ($usulan->status === 'ditolak' && $validated['status'] !== 'ditolak') {
            $limit = Usulan::maxBudgetForJenis($usulan->jenis_usulan);
            if ($limit !== null) {
                $usedBefore = Usulan::usedBudget(
                    $usulan->jenis_usulan,
                    (int) ($usulan->tahun_usulan ?: 2028),
                    $usulan->jenis_usulan === 'rtb' ? (int) $usulan->rt_id : null,
                    $usulan->id
                );
                if (round($usedBefore + (float) $usulan->subtotal_biaya, 2) > $limit) {
                    $remaining = max(0.0, round($limit - $usedBefore, 2));

                    return back()->with(
                        'error',
                        'Gagal mengaktifkan usulan ' . $usulan->kode_usulan
                        . ': sisa pagu tersedia Rp ' . number_format($remaining, 0, ',', '.')
                        . ' tidak mencukupi untuk nominal usulan Rp ' . number_format((float) $usulan->subtotal_biaya, 0, ',', '.') . '.'
                    );
                }
            }
        }

        $usulan->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('success', "Status usulan {$usulan->kode_usulan} diperbarui menjadi " . $usulan->status_label . '.');
    }

    /**
     * Ekspor Rekapitulasi Usulan ke Excel sesuai Form 2.3 (Musrenbang) atau Form 1.3 (RT Berkelas).
     */
    public function exportExcel(
        Request $request,
        UsulanExcelExporter $exporter,
        SettingService $settingService
    ): BinaryFileResponse {
        $this->authorize('viewAny', Usulan::class);

        $user = Auth::user()->loadMissing(['role', 'rt']);
        $jenis = $request->string('jenis_usulan')->toString() === 'rtb' ? 'rtb' : 'musrenbang';
        $status = $request->string('status')->toString();
        $rtFilterId = $user->isKetuaRt() ? (int) $user->rt_id : $request->integer('rt_id');

        $usulans = Usulan::query()
            ->with(['rt', 'kamus'])
            ->visibleForUser($user)
            ->where('jenis_usulan', $jenis)
            ->when($rtFilterId > 0 && !$user->isKetuaRt(), fn (Builder $query) => $query->where('rt_id', $rtFilterId))
            ->when($status !== '' && array_key_exists($status, Usulan::STATUS_LABELS), fn (Builder $query) => $query->where('status', $status))
            ->orderBy('prioritas')
            ->orderBy('id')
            ->get();

        $filterRt = $rtFilterId > 0 ? Rt::query()->find($rtFilterId) : null;

        return $exporter->download($jenis, $usulans, $settingService->allPublic(), $filterRt);
    }

    /**
     * Referensi Kamus Usulan Lampiran IA (218 item) dan Lampiran II / RTB (40 item).
     */
    public function kamus(Request $request): View
    {
        $this->authorize('viewAny', Usulan::class);

        $jenis = in_array($request->string('jenis_usulan')->toString(), ['musrenbang', 'rtb'], true)
            ? $request->string('jenis_usulan')->toString()
            : 'musrenbang';
        $pdFilter = trim($request->string('perangkat_daerah')->toString());
        $q = trim($request->string('q')->toString());

        $kamusList = KamusUsulan::query()
            ->active()
            ->where('jenis_usulan', $jenis)
            ->when($pdFilter !== '', fn (Builder $query) => $query->where('perangkat_daerah', $pdFilter))
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $sub) use ($q) {
                    $sub->where('uraian', 'like', "%{$q}%")
                        ->orWhere('sub_kegiatan', 'like', "%{$q}%")
                        ->orWhere('definisi_ketentuan', 'like', "%{$q}%")
                        ->orWhere('tema_kamus', 'like', "%{$q}%");
                });
            })
            ->orderBy('no_urut')
            ->paginate(25)
            ->withQueryString();

        $pdOptions = KamusUsulan::query()
            ->active()
            ->where('jenis_usulan', $jenis)
            ->select('perangkat_daerah')
            ->distinct()
            ->orderBy('perangkat_daerah')
            ->pluck('perangkat_daerah');

        $counts = [
            'musrenbang' => KamusUsulan::query()->active()->where('jenis_usulan', 'musrenbang')->count(),
            'rtb' => KamusUsulan::query()->active()->where('jenis_usulan', 'rtb')->count(),
        ];

        return view('admin.usulan.kamus', compact(
            'kamusList',
            'jenis',
            'pdFilter',
            'q',
            'pdOptions',
            'counts'
        ));
    }

    private function filteredQuery(Request $request): Builder
    {
        $user = Auth::user()->loadMissing(['role', 'rt']);
        $jenis = $request->string('jenis_usulan')->toString();
        $status = $request->string('status')->toString();
        $rtFilter = $request->integer('rt_id');
        $q = trim($request->string('q')->toString());

        return Usulan::query()
            ->with(['rt:id,nomor_rt,nama_rt', 'kamus:id,no_urut,lampiran,kode_program,sub_kegiatan', 'pengusul:id,name', 'verifier:id,name'])
            ->visibleForUser($user)
            ->when(in_array($jenis, ['musrenbang', 'rtb'], true), fn (Builder $query) => $query->where('jenis_usulan', $jenis))
            ->when($status !== '' && array_key_exists($status, Usulan::STATUS_LABELS), fn (Builder $query) => $query->where('status', $status))
            ->when($rtFilter > 0 && !$user->isKetuaRt(), fn (Builder $query) => $query->where('rt_id', $rtFilter))
            ->when($q !== '', function (Builder $query) use ($q) {
                $query->where(function (Builder $sub) use ($q) {
                    $sub->where('kode_usulan', 'like', "%{$q}%")
                        ->orWhere('uraian_usulan', 'like', "%{$q}%")
                        ->orWhere('permasalahan', 'like', "%{$q}%")
                        ->orWhere('perangkat_daerah', 'like', "%{$q}%")
                        ->orWhere('alamat_lokasi', 'like', "%{$q}%");
                });
            });
    }
}
