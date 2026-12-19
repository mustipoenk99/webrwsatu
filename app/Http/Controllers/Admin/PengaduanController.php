<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $user = Auth::user();
        $status = $request->string('status')->toString();
        $kategori = $request->string('kategori')->toString();

        $pengaduan = Pengaduan::query()
            ->with(['rt:id,nama_rt', 'handler:id,name'])
            ->when($user->isKetuaRt() && $user->rt_id, fn ($q) => $q->where('rt_id', $user->rt_id))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.pengaduan.index', compact('pengaduan', 'status', 'kategori', 'user'));
    }

    public function show(Pengaduan $pengaduan): View
    {
        $user = Auth::user();
        if ($user->isKetuaRt() && $user->rt_id && (int) $pengaduan->rt_id !== (int) $user->rt_id) {
            abort(403, 'Anda hanya dapat melihat laporan untuk wilayah RT Anda.');
        }

        $pengaduan->load(['rt', 'handler']);

        return view('admin.pengaduan.show', compact('pengaduan', 'user'));
    }

    public function update(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        if (!Auth::user()?->hasRole(['super_admin', 'pengurus'])) {
            abort(403, 'Hanya Pengurus RW atau Super Admin yang dapat menindaklanjuti status pengaduan.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pengaduan::STATUS_LABELS))],
            'tanggapan_pengurus' => ['nullable', 'string', 'max:2000'],
        ]);

        $pengaduan->update([
            'status' => $validated['status'],
            'tanggapan_pengurus' => $validated['tanggapan_pengurus'],
            'handled_by' => Auth::id(),
            'handled_at' => now(),
        ]);

        return redirect()->route('admin.pengaduan.show', $pengaduan)
            ->with('success', 'Tindak lanjut laporan warga berhasil disimpan.');
    }
}
