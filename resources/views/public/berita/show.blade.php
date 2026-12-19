@extends('layouts.app')

@section('title', $artikel->judul . ' - ' . ($settings['site_name'] ?? 'Portal Resmi RW 01'))

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb small">
                    <li class="breadcrumb-item"><a href="{{ route('public.home') }}">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('public.berita.index') }}">Berita &amp; Agenda</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($artikel->judul, 40) }}</li>
                </ol>
            </nav>

            <article class="rw-card p-4 p-md-5">
                <span class="badge bg-success-subtle text-success mb-2">{{ $artikel->kategori_label }}</span>
                <h1 class="h2 fw-bold mb-3">{{ $artikel->judul }}</h1>

                <div class="d-flex flex-wrap gap-3 text-muted small mb-4 pb-3 border-bottom">
                    <span><i class="bi bi-person me-1"></i>{{ $artikel->author?->name ?? 'Pengurus RW 01' }}</span>
                    <span><i class="bi bi-calendar3 me-1"></i>{{ optional($artikel->published_at ?? $artikel->created_at)->translatedFormat('d F Y') }}</span>
                    <span><i class="bi bi-eye me-1"></i>{{ number_format($artikel->views_count) }} dibaca</span>
                </div>

                @if($artikel->tanggal_kegiatan || $artikel->lokasi_kegiatan)
                    <div class="alert alert-success border-0 rounded-3 small mb-4">
                        <div class="fw-bold mb-1"><i class="bi bi-calendar-event me-1"></i> Detail Pelaksanaan Kegiatan</div>
                        @if($artikel->tanggal_kegiatan)
                            <div>Waktu: {{ $artikel->tanggal_kegiatan->translatedFormat('l, d F Y • H:i') }} WIB</div>
                        @endif
                        @if($artikel->lokasi_kegiatan)
                            <div>Lokasi: {{ $artikel->lokasi_kegiatan }}</div>
                        @endif
                    </div>
                @endif

                <img src="{{ $artikel->gambar_url }}" alt="{{ $artikel->judul }}" class="img-fluid rounded-4 mb-4 w-100 object-fit-cover" style="max-height: 380px;">

                <div class="lh-lg text-dark">{!! nl2br(e($artikel->konten)) !!}</div>
            </article>
        </div>

        <div class="col-lg-4">
            <div class="rw-card p-4">
                <h3 class="h6 fw-bold mb-3">Berita &amp; Agenda Lainnya</h3>
                <div class="d-grid gap-3">
                    @foreach($beritaLain as $lain)
                        <a href="{{ route('public.berita.show', $lain->slug) }}" class="text-decoration-none border-bottom pb-2">
                            <span class="badge bg-light text-dark border mb-1">{{ $lain->kategori_label }}</span>
                            <div class="fw-semibold text-dark small">{{ $lain->judul }}</div>
                            <small class="text-muted">{{ optional($lain->published_at ?? $lain->created_at)->translatedFormat('d M Y') }}</small>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
