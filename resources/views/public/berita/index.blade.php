@extends('layouts.app')

@section('title', 'Berita & Agenda - ' . ($settings['site_name'] ?? 'Portal Resmi RW 01'))

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
        <div>
            <span class="rw-section-badge mb-2"><i class="bi bi-newspaper"></i> Kabar Warga</span>
            <h1 class="rw-section-title h2 mb-0">Berita &amp; Agenda RW 01</h1>
        </div>

        <form method="GET" action="{{ route('public.berita.index') }}" class="d-flex flex-wrap gap-2">
            <select name="kategori" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Berita::KATEGORI_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected($kategori === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari berita atau jadwal..." style="width: 220px;">
            <button type="submit" class="btn btn-rw-primary btn-sm">Cari</button>
        </form>
    </div>

    <div class="row g-4">
        @forelse($berita as $item)
            <div class="col-md-6 col-lg-4">
                <article class="rw-card rw-card-hover h-100 overflow-hidden d-flex flex-column">
                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="w-100 object-fit-cover" style="height: 190px;">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-success-subtle text-success">{{ $item->kategori_label }}</span>
                            <small class="text-muted">{{ optional($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }}</small>
                        </div>
                        <h2 class="h6 fw-bold mb-2">
                            <a href="{{ route('public.berita.show', $item->slug) }}" class="text-dark text-decoration-none stretched-link">{{ $item->judul }}</a>
                        </h2>
                        <p class="small text-muted mb-0 flex-grow-1">{{ Str::limit($item->ringkasan ?: strip_tags($item->konten), 115) }}</p>
                    </div>
                </article>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-light border text-center py-5">Tidak ada berita atau agenda yang sesuai pencarian.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $berita->links() }}</div>
</div>
@endsection
