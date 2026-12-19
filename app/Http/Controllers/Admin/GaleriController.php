<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\GaleriRequest;
use App\Models\Galeri;
use App\Services\KodeGeneratorService;
use App\Traits\HandlesPublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class GaleriController extends Controller
{
    use HandlesPublicUpload;

    public function index(Request $request): View
    {
        $kategori = $request->string('kategori')->toString();

        $galeri = Galeri::query()
            ->with('user:id,name')
            ->when($kategori !== '', fn ($q) => $q->where('kategori', $kategori))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.galeri.index', compact('galeri', 'kategori'));
    }

    public function create(): View
    {
        $galeri = new Galeri(['is_published' => true]);

        return view('admin.galeri.create', compact('galeri'));
    }

    public function store(GaleriRequest $request, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['slug'] = $kodeGen->uniqueSlug(Galeri::class, $data['judul']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published', true);
        $data['file_path'] = $this->replacePublicFile($request->file('file_path'), null, 'galeri');

        Galeri::create($data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto dokumentasi galeri berhasil ditambahkan.');
    }

    public function edit(Galeri $galeri): View
    {
        return view('admin.galeri.edit', compact('galeri'));
    }

    public function update(GaleriRequest $request, Galeri $galeri, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $data = $request->validated();
        if ($galeri->judul !== $data['judul']) {
            $data['slug'] = $kodeGen->uniqueSlug(Galeri::class, $data['judul'], $galeri->id);
        }
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');
        $data['file_path'] = $this->replacePublicFile($request->file('file_path'), $galeri->file_path, 'galeri');

        $galeri->update($data);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Data foto galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        $this->deletePublicFile($galeri->file_path);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
