<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BeritaRequest;
use App\Models\Berita;
use App\Services\KodeGeneratorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BeritaController extends Controller
{
    /**
     * Tampilkan daftar berita & agenda pada Panel Admin dengan pencarian dan filter.
     */
    public function index(Request $request): View
    {
        $kategori = $request->string('kategori')->toString();
        $status = $request->string('status')->toString();
        $q = trim($request->string('q')->toString());

        $berita = Berita::query()
            ->with('author:id,name')
            ->when($kategori !== '', fn ($query) => $query->where('kategori', $kategori))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($q !== '', function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%");
            })
            ->orderByDesc('is_pinned')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.berita.index', compact('berita', 'kategori', 'status', 'q'));
    }

    /**
     * Formulir tambah berita/agenda baru.
     */
    public function create(): View
    {
        $berita = new Berita(['status' => 'published']);

        return view('admin.berita.create', compact('berita'));
    }

    /**
     * Simpan berita/agenda baru ke database beserta unggahan gambar tervalidasi.
     */
    public function store(BeritaRequest $request, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $data['slug'] = $kodeGen->uniqueSlug(Berita::class, $data['judul']);
        $data['is_pinned'] = $request->boolean('is_pinned');

        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        Berita::create($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita/agenda baru berhasil ditambahkan.');
    }

    /**
     * Formulir sunting berita/agenda.
     */
    public function edit(Berita $berita): View
    {
        return view('admin.berita.edit', compact('berita'));
    }

    /**
     * Perbarui berita/agenda beserta penggantian gambar lama jika ada gambar baru.
     */
    public function update(BeritaRequest $request, Berita $berita, KodeGeneratorService $kodeGen): RedirectResponse
    {
        $data = $request->validated();
        $data['is_pinned'] = $request->boolean('is_pinned');

        if ($berita->judul !== $data['judul']) {
            $data['slug'] = $kodeGen->uniqueSlug(Berita::class, $data['judul'], $berita->id);
        }

        if ($data['status'] === 'published' && empty($data['published_at']) && !$berita->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('gambar')) {
            // Hapus gambar lama dari disk public agar tidak menumpuk
            if ($berita->gambar && Storage::disk('public')->exists($berita->gambar)) {
                Storage::disk('public')->delete($berita->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('berita', 'public');
        }

        $berita->update($data);

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Perubahan berita/agenda berhasil disimpan.');
    }

    /**
     * Hapus (soft delete) berita/agenda.
     */
    public function destroy(Berita $berita): RedirectResponse
    {
        $berita->delete();

        return redirect()
            ->route('admin.berita.index')
            ->with('success', 'Berita/agenda berhasil dihapus ke arsip sementara.');
    }
}
