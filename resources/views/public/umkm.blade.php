@extends('layouts.app')

@section('title', 'Potensi & UMKM Warga - ' . ($settings['site_name'] ?? 'Portal Resmi RW 01'))

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
        <div>
            <span class="rw-section-badge mb-2"><i class="bi bi-shop"></i> Ekonomi Warga</span>
            <h1 class="rw-section-title h2 mb-0">Direktori UMKM RW 01</h1>
        </div>
        <form method="GET" action="{{ route('public.umkm') }}" class="d-flex flex-wrap gap-2">
            <select name="kategori" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Umkm::KATEGORI_LABELS as $key => $label)
                    <option value="{{ $key }}" @selected($kategori === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <input type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari produk / usaha..." style="width: 210px;">
            <button type="submit" class="btn btn-rw-primary btn-sm">Filter</button>
        </form>
    </div>

    <div class="row g-4">
        @forelse($umkm as $item)
            <div class="col-md-6 col-lg-4">
                <div class="rw-card rw-card-hover h-100 overflow-hidden d-flex flex-column">
                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama_usaha }}" class="w-100 object-fit-cover" style="height: 190px;">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-primary-subtle text-primary">{{ $item->kategori_label }}</span>
                            <small class="text-muted fw-semibold">{{ $item->rt?->nama_rt ?? 'RW 01' }}</small>
                        </div>
                        <h2 class="h6 fw-bold mb-1">{{ $item->nama_usaha }}</h2>
                        <small class="text-muted mb-2">Pemilik: {{ $item->nama_pemilik }}</small>
                        <p class="small text-muted flex-grow-1">{{ $item->deskripsi }}</p>
                        @if($item->jam_operasional)
                            <small class="text-muted d-block mb-2"><i class="bi bi-clock me-1"></i>{{ $item->jam_operasional }}</small>
                        @endif
                        <a href="{{ $item->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm w-100 fw-semibold">
                            <i class="bi bi-whatsapp me-1"></i> Pesan via WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-light border text-center py-5">Data UMKM warga belum ditemukan.</div></div>
        @endforelse
    </div>

    <div class="mt-4">{{ $umkm->links() }}</div>
</div>
@endsection
