@extends('layouts.admin')
@section('title', 'Kelola Galeri Kegiatan - Panel Admin RW 01')
@section('page_title', 'Manajemen Galeri Kegiatan')

@section('content')
<div class="rw-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <form method="GET" action="{{ route('admin.galeri.index') }}" class="d-flex gap-2">
            <select name="kategori" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Galeri::KATEGORI_LABELS as $k => $lbl)
                    <option value="{{ $k }}" @selected($kategori === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-secondary btn-sm">Filter</button>
        </form>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-rw-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Unggah Foto Kegiatan
        </a>
    </div>

    <div class="row g-3">
        @forelse($galeri as $foto)
            <div class="col-sm-6 col-lg-3">
                <div class="border rounded-3 overflow-hidden bg-white h-100 d-flex flex-column">
                    <img src="{{ $foto->image_url }}" alt="{{ $foto->judul }}" class="w-100 object-fit-cover" style="height: 165px;">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="badge bg-success-subtle text-success">{{ $foto->kategori_label }}</span>
                            @if($foto->is_featured)
                                <span class="badge bg-warning text-dark">Beranda</span>
                            @endif
                        </div>
                        <div class="fw-bold small mb-1">{{ $foto->judul }}</div>
                        <small class="text-muted mb-3">{{ optional($foto->tanggal_kegiatan)->translatedFormat('d M Y') ?? '-' }}</small>
                        <div class="mt-auto d-flex gap-1">
                            <a href="{{ route('admin.galeri.edit', $foto) }}" class="btn btn-sm btn-outline-primary flex-grow-1">Edit</a>
                            <form action="{{ route('admin.galeri.destroy', $foto) }}" method="POST" onsubmit="return confirm('Hapus foto ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border text-center py-4">Belum ada dokumentasi galeri.</div></div>
        @endforelse
    </div>
    <div class="mt-3">{{ $galeri->links() }}</div>
</div>
@endsection
