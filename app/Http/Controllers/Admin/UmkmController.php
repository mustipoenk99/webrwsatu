<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UmkmRequest;
use App\Models\Rt;
use App\Models\Umkm;
use App\Services\KodeGeneratorService;
use App\Traits\HandlesPublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UmkmController extends Controller
{
    use HandlesPublicUpload;

    public function index(Request $request): View
    {
        $kategori = $request->string('kategori')->toString();
        $q = trim($request->string('q')->toString());

        $umkm = Umkm::query()
            ->with('rt:id,nama_rt')
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($q !== '', fn ($query) => $query->where('nama_usaha', 'like', "%{$q}%"))
            ->orderByDesc('is_featured')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.umkm.index', compact('umkm', 'kategori', 'q'));
    }

    public function create(): View
    {
        $umkm = new Umkm(['is_active' => true]);
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        return view('admin.umkm.create', compact('umkm', 'daftarRt'));
    }

    public function store(UmkmRequest $request, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['slug'] = $kodeGen->uniqueSlug(Umkm::class, $data['nama_usaha']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['foto'] = $this->replacePublicFile($request->file('foto'), null, 'umkm');

        Umkm::create($data);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM warga berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm): View
    {
        $daftarRt = Rt::query()->active()->orderBy('nomor_rt')->get();

        return view('admin.umkm.edit', compact('umkm', 'daftarRt'));
    }

    public function update(UmkmRequest $request, Umkm $umkm, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $data = $request->validated();
        if ($umkm->nama_usaha !== $data['nama_usaha']) {
            $data['slug'] = $kodeGen->uniqueSlug(Umkm::class, $data['nama_usaha'], $umkm->id);
        }
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');
        $data['foto'] = $this->replacePublicFile($request->file('foto'), $umkm->foto, 'umkm');

        $umkm->update($data);

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil diperbarui.');
    }

    public function destroy(Umkm $umkm): RedirectResponse
    {
        $umkm->delete();

        return redirect()->route('admin.umkm.index')
            ->with('success', 'Data UMKM berhasil dihapus ke arsip.');
    }
}
