<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RtRequest;
use App\Models\Rt;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RtController extends Controller
{
    public function index(): View
    {
        $daftarRt = Rt::query()->withCount(['umkm', 'layananSurat'])->orderBy('nomor_rt')->get();

        return view('admin.rt.index', compact('daftarRt'));
    }

    public function create(): View
    {
        $rt = new Rt(['is_active' => true]);

        return view('admin.rt.create', compact('rt'));
    }

    public function store(RtRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);

        Rt::create($data);

        return redirect()->route('admin.rt.index')
            ->with('success', 'Data RT baru berhasil ditambahkan.');
    }

    public function edit(Rt $rt): View
    {
        return view('admin.rt.edit', compact('rt'));
    }

    public function update(RtRequest $request, Rt $rt): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $rt->update($data);

        return redirect()->route('admin.rt.index')
            ->with('success', 'Data wilayah & statistik RT berhasil diperbarui.');
    }

    public function destroy(Rt $rt): RedirectResponse
    {
        if ($rt->layananSurat()->exists() || $rt->users()->exists()) {
            return back()->with('error', 'RT tidak dapat dihapus karena masih memiliki data pengajuan surat atau akun Ketua RT.');
        }

        $rt->delete();

        return redirect()->route('admin.rt.index')
            ->with('success', 'Data RT berhasil dihapus.');
    }
}
