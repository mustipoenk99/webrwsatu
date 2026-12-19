@extends('layouts.app')

@section('title', 'Profil RW 01 - ' . ($settings['site_name'] ?? 'Portal Resmi RW 01'))

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <span class="rw-section-badge mb-2"><i class="bi bi-building"></i> Profil Wilayah</span>
        <h1 class="rw-section-title h2">Profil &amp; Struktur Organisasi RW 01</h1>
        <p class="text-muted mb-0">{{ $settings['wilayah_label'] ?? '' }}</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-6">
            <div class="rw-card p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Sejarah Singkat</h2>
                <p class="text-muted mb-0" style="white-space: pre-line;">{{ $settings['sejarah_rw'] ?? '' }}</p>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="rw-card p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Visi &amp; Misi</h2>
                <p class="fw-semibold text-success mb-2">{{ $settings['visi'] ?? '' }}</p>
                <p class="text-muted small mb-0" style="white-space: pre-line;">{{ $settings['misi'] ?? '' }}</p>
            </div>
        </div>
    </div>

    {{-- Bagan Struktur Organisasi RW 01 --}}
    <div class="mb-5">
        <x-bagan-struktur-rw
            :ketua="$bagan['ketua']"
            :wakil="$bagan['wakil']"
            :inti="$bagan['inti']"
            :seksi="$bagan['seksi']"
            :daftar-rt="$daftarRt"
            :pengurus-rt-map="$bagan['pengurusRtMap']"
            :periode="$bagan['periode']"
        />
    </div>

    {{-- Slide Mantan Ketua RW 01 --}}
    @if(isset($mantanKetuaRw) && $mantanKetuaRw->isNotEmpty())
        <div class="mb-5">
            <x-mantan-ketua-slider :items="$mantanKetuaRw" />
        </div>
    @endif

    {{-- Daftar Ketua RT & Batas Wilayah --}}
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="rw-card p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Daftar Ketua RT di Wilayah RW 01</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small">
                        <thead class="table-light">
                            <tr>
                                <th>RT</th>
                                <th>Ketua RT</th>
                                <th class="text-end">KK</th>
                                <th class="text-end">Jiwa</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($daftarRt as $rt)
                                <tr>
                                    <td class="fw-bold">{{ $rt->nama_rt }}</td>
                                    <td>{{ $rt->ketua_rt_nama ?? '-' }}</td>
                                    <td class="text-end">{{ number_format($rt->jumlah_kk) }}</td>
                                    <td class="text-end">{{ number_format($rt->jumlah_jiwa) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="rw-card p-4 h-100">
                <h2 class="h5 fw-bold mb-3">Batas Wilayah &amp; Peta Lokasi</h2>
                <ul class="list-unstyled small row g-2 mb-3">
                    <li class="col-6"><strong>Utara:</strong> {{ $settings['batas_utara'] ?? '-' }}</li>
                    <li class="col-6"><strong>Selatan:</strong> {{ $settings['batas_selatan'] ?? '-' }}</li>
                    <li class="col-6"><strong>Timur:</strong> {{ $settings['batas_timur'] ?? '-' }}</li>
                    <li class="col-6"><strong>Barat:</strong> {{ $settings['batas_barat'] ?? '-' }}</li>
                </ul>
                <x-google-map
                    :embed-raw="$settings['google_maps_embed'] ?? null"
                    :direct-raw="$settings['google_maps_url'] ?? null"
                    title="Peta Lokasi Balai RW 01 Kel. Pandanwangi"
                />
            </div>
        </div>
    </div>
</div>
@endsection
