<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengurusRequest;
use App\Models\Pengurus;
use App\Models\Rt;
use App\Traits\HandlesPublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengurusController extends Controller
{
    use HandlesPublicUpload;

    public function index(Request $request): View
    {
        $tingkatan = $request->string('tingkatan')->toString();

        $pengurus = Pengurus::query()
            ->with('rt:id,nama_rt')
            ->when($tingkatan !== '', fn ($q) => $q->where('tingkatan', $tingkatan))
            ->orderBy('tingkatan')
            ->orderBy('urutan')
            ->paginate(12)
            ->withQueryString();

        return view('admin.pengurus.index', compact('pengurus', 'tingkatan'));
    }

    public function create(): View
    {
        $pengurus = new Pengurus(['periode' => '2024 - 2029', 'urutan' => 1, 'is_active' => true]);
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        return view('admin.pengurus.create', compact('pengurus', 'daftarRt'));
    }

    public function store(PengurusRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active', true);
        $data['foto'] = $this->replacePublicFile($request->file('foto'), null, 'pengurus');

        Pengurus::create($data);

        return redirect()->route('admin.pengurus.index')
            ->with('success', 'Data pengurus RW 01 berhasil ditambahkan.');
    }

    public function edit(Pengurus $pengurus): View
    {
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        return view('admin.pengurus.edit', compact('pengurus', 'daftarRt'));
    }

    public function update(PengurusRequest $request, Pengurus $pengurus): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['foto'] = $this->replacePublicFile($request->file('foto'), $pengurus->foto, 'pengurus');

        $pengurus->update($data);

        return redirect()->route('admin.pengurus.index')
            ->with('success', 'Data pengurus berhasil diperbarui.');
    }

    public function destroy(Pengurus $pengurus): RedirectResponse
    {
        $this->deletePublicFile($pengurus->foto);
        $pengurus->delete();

        return redirect()->route('admin.pengurus.index')
            ->with('success', 'Data pengurus berhasil dihapus.');
    }
}
