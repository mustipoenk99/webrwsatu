@extends('layouts.app')

@section('title', ($settings['site_name'] ?? 'Portal Resmi RW 01') . ' - Beranda')

@section('content')
    {{-- =====================================================================
         1. HERO SECTION: Foto Lingkungan, Slogan, & Tombol Pintas CTA
         ===================================================================== --}}
    <section class="rw-hero py-5 py-lg-6">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4 py-2 py-lg-4">
                <div class="col-lg-7">
                    <span class="badge bg-white bg-opacity-25 text-white px-3 py-2 rounded-pill mb-3 fw-semibold">
                        <i class="bi bi-patch-check-fill me-1"></i>
                        {{ $settings['wilayah_label'] ?? 'Portal Resmi RW 01' }}
                    </span>
                    <h1 class="display-5 fw-bold mb-3 lh-sm">
                        {{ $settings['hero_title'] ?? 'Membangun Lingkungan RW 01 yang Aman, Asri, dan Transparan' }}
                    </h1>
                    <p class="lead text-white text-opacity-90 mb-4 fs-6 fs-lg-5">
                        {{ $settings['hero_subtitle'] ?? 'Akses cepat layanan surat pengantar, laporan kas RW, direktori UMKM warga, dan agenda kegiatan lingkungan.' }}
                    </p>

                    {{-- Tombol Pintas Utama --}}
                    <div class="d-flex flex-wrap gap-2 gap-md-3">
                        <a href="{{ route('public.layanan') }}#form-surat" class="btn btn-light text-dark fw-bold px-4 py-2.5 rounded-3 shadow-sm d-inline-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-text-fill text-success"></i>
                            <span>Layanan Surat</span>
                        </a>
                        <a href="{{ route('public.layanan') }}#form-pengaduan" class="btn btn-outline-light fw-semibold px-4 py-2.5 rounded-3 d-inline-flex align-items-center gap-2">
                            <i class="bi bi-megaphone-fill"></i>
                            <span>Laporan Warga</span>
                        </a>
                        <a href="{{ route('public.profil') }}" class="btn btn-link text-white text-decoration-none fw-semibold px-3 py-2.5 d-inline-flex align-items-center gap-2">
                            <span>Profil RW 01</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="rw-hero-card p-2 p-md-3 shadow-lg">
                        @php
                            $heroSrc = \App\Services\SettingService::resolvePublicImageUrl(
                                $settings['hero_image'] ?? null,
                                'assets/images/hero-rw01.svg'
                            );
                        @endphp
                        <img src="{{ $heroSrc }}" alt="Kegiatan dan Lingkungan RW 01" class="img-fluid rounded-4 w-100 object-fit-cover" style="max-height: 330px;">

                        {{-- Highlight Transparansi Kas Mini --}}
                        <div class="d-flex justify-content-between align-items-center bg-white text-dark rounded-3 p-3 mt-3 shadow-sm">
                            <div>
                                <small class="text-muted d-block fw-semibold">Saldo Kas RW 01 Terkini</small>
                                <span class="fs-5 fw-bold text-success">
                                    Rp {{ number_format($ringkasanKas['saldo_akhir'] ?? 0, 0, ',', '.') }}
                                </span>
                            </div>
                            <a href="{{ route('public.keuangan') }}" class="btn btn-sm btn-rw-outline">
                                Detail Kas <i class="bi bi-graph-up-arrow ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         2. STATISTIK SINGKAT (LIVE COUNTER DARI DATABASE)
         ===================================================================== --}}
    <section class="py-4" style="margin-top: -2.2rem; position: relative; z-index: 3;">
        <div class="container">
            <div class="row g-3">
                <div class="col-6 col-lg-3">
                    <div class="rw-stat-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                        <div class="rw-stat-icon bg-success-subtle text-success">
                            <i class="bi bi-houses-fill"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold text-dark lh-1 mb-1" data-counter-target="{{ $statistik['jumlah_rt'] }}">
                                {{ number_format($statistik['jumlah_rt'], 0, ',', '.') }}
                            </div>
                            <small class="text-muted fw-semibold">Rukun Tetangga (RT)</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="rw-stat-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                        <div class="rw-stat-icon bg-primary-subtle text-primary">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold text-dark lh-1 mb-1" data-counter-target="{{ $statistik['total_kk'] }}">
                                {{ number_format($statistik['total_kk'], 0, ',', '.') }}
                            </div>
                            <small class="text-muted fw-semibold">Kepala Keluarga (KK)</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="rw-stat-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                        <div class="rw-stat-icon bg-info-subtle text-info-emphasis">
                            <i class="bi bi-person-hearts"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold text-dark lh-1 mb-1" data-counter-target="{{ $statistik['total_jiwa'] }}">
                                {{ number_format($statistik['total_jiwa'], 0, ',', '.') }}
                            </div>
                            <small class="text-muted fw-semibold">Total Penduduk (Jiwa)</small>
                        </div>
                    </div>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="rw-stat-card p-3 p-md-4 h-100 d-flex align-items-center gap-3">
                        <div class="rw-stat-icon bg-warning-subtle text-warning-emphasis">
                            <i class="bi bi-shop"></i>
                        </div>
                        <div>
                            <div class="fs-3 fw-bold text-dark lh-1 mb-1" data-counter-target="{{ $statistik['jumlah_umkm'] }}">
                                {{ number_format($statistik['jumlah_umkm'], 0, ',', '.') }}
                            </div>
                            <small class="text-muted fw-semibold">UMKM Warga Aktif</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3. SAMBUTAN KETUA RW 01
         ===================================================================== --}}
    <section class="py-5">
        <div class="container">
            <div class="rw-card p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-md-5 col-lg-4 text-center">
                        @php
                            $ketuaRwSlides = \App\Services\SettingService::getKetuaRwSlides($settings);
                            $slideCount = count($ketuaRwSlides);
                        @endphp

                        <div id="ketuaRwCarousel"
                             class="carousel slide rw-ketua-carousel mx-auto shadow-sm rounded-4 overflow-hidden border"
                             data-bs-ride="carousel"
                             data-bs-interval="4500"
                             style="max-width: 300px;"
                             aria-label="Galeri Slide Foto Ketua RW 01">
                            @if($slideCount > 1)
                                <div class="carousel-indicators mb-2">
                                    @foreach($ketuaRwSlides as $idx => $slide)
                                        <button type="button"
                                                data-bs-target="#ketuaRwCarousel"
                                                data-bs-slide-to="{{ $idx }}"
                                                class="{{ $idx === 0 ? 'active' : '' }}"
                                                aria-current="{{ $idx === 0 ? 'true' : 'false' }}"
                                                aria-label="Slide {{ $idx + 1 }}"></button>
                                    @endforeach
                                </div>
                            @endif

                            <div class="carousel-inner">
                                @foreach($ketuaRwSlides as $idx => $slide)
                                    <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                        <img src="{{ $slide['url'] }}"
                                             alt="{{ $slide['caption'] ?: ($settings['ketua_rw_nama'] ?? 'Ketua RW 01') }}"
                                             class="d-block w-100 object-fit-cover"
                                             style="aspect-ratio: 1 / 1;">
                                        @if(!empty($slide['caption']))
                                            <div class="rw-ketua-caption">
                                                <small class="fw-semibold d-block">{{ $slide['caption'] }}</small>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            @if($slideCount > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#ketuaRwCarousel" data-bs-slide="prev" aria-label="Foto sebelumnya">
                                    <span class="rw-carousel-btn"><i class="bi bi-chevron-left"></i></span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#ketuaRwCarousel" data-bs-slide="next" aria-label="Foto berikutnya">
                                    <span class="rw-carousel-btn"><i class="bi bi-chevron-right"></i></span>
                                </button>
                            @endif
                        </div>

                        <div class="mt-3">
                            <h6 class="fw-bold mb-0">{{ $settings['ketua_rw_nama'] ?? 'Ketua RW 01' }}</h6>
                            <small class="text-muted">{{ $settings['ketua_rw_jabatan'] ?? 'Ketua RW 01' }}</small>
                        </div>
                    </div>

                    <div class="col-md-7 col-lg-8">
                        <span class="rw-section-badge mb-2">
                            <i class="bi bi-chat-quote-fill"></i> Sambutan Ketua RW 01
                        </span>
                        <h2 class="rw-section-title h3 mb-3">
                            {{ $settings['sambutan_judul'] ?? 'Selamat Datang di Portal Resmi RW 01' }}
                        </h2>
                        <p class="text-muted mb-4" style="white-space: pre-line;">{{ $settings['sambutan_teks'] ?? '' }}</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('public.profil') }}#bagan-struktur" class="btn btn-rw-primary btn-sm">
                                Lihat Bagan Struktur RW <i class="bi bi-diagram-3 ms-1"></i>
                            </a>
                            <a href="{{ route('public.keuangan') }}" class="btn btn-rw-outline btn-sm">
                                Laporan Transparansi Kas
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- =====================================================================
         3b. SLIDE MANTAN KETUA RW 01 YANG PERNAH MENJABAT
         ===================================================================== --}}
    @if(isset($mantanKetuaRw) && $mantanKetuaRw->isNotEmpty())
        <section class="pb-5">
            <div class="container">
                <x-mantan-ketua-slider :items="$mantanKetuaRw" />
            </div>
        </section>
    @endif

    {{-- =====================================================================
         4. PENGUMUMAN, BERITA TERBARU & AGENDA KEGIATAN
         ===================================================================== --}}
    <section class="py-5 bg-white border-top border-bottom">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
                <div>
                    <span class="rw-section-badge mb-2">
                        <i class="bi bi-newspaper"></i> Informasi Terkini
                    </span>
                    <h2 class="rw-section-title h3 mb-0">Pengumuman &amp; Berita Terbaru</h2>
                </div>
                <a href="{{ route('public.berita.index') }}" class="btn btn-rw-outline btn-sm align-self-start align-self-md-end">
                    Semua Berita &amp; Agenda <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <div class="row g-4">
                @forelse($beritaTerbaru as $item)
                    <div class="col-md-6 col-lg-3">
                        <article class="rw-card rw-card-hover h-100 d-flex flex-column overflow-hidden">
                            <div class="position-relative">
                                <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="w-100 object-fit-cover" style="height: 175px;">
                                <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-2">
                                    {{ $item->kategori_label }}
                                </span>
                                @if($item->is_pinned)
                                    <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-2">
                                        <i class="bi bi-pin-angle-fill"></i> Penting
                                    </span>
                                @endif
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <small class="text-muted mb-2 d-flex align-items-center gap-1">
                                    <i class="bi bi-calendar3"></i>
                                    {{ optional($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }}
                                </small>

                                <h3 class="h6 fw-bold mb-2">
                                    <a href="{{ route('public.berita.show', $item->slug) }}" class="text-dark text-decoration-none stretched-link">
                                        {{ Str::limit($item->judul, 68) }}
                                    </a>
                                </h3>

                                <p class="small text-muted mb-3 flex-grow-1">
                                    {{ Str::limit($item->ringkasan ?: strip_tags($item->konten), 100) }}
                                </p>

                                @if($item->tanggal_kegiatan)
                                    <div class="small bg-light rounded-2 px-2 py-1 text-primary fw-semibold">
                                        <i class="bi bi-clock-history me-1"></i>
                                        Agenda: {{ $item->tanggal_kegiatan->translatedFormat('d M Y, H:i') }} WIB
                                    </div>
                                @endif
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center py-4 mb-0">
                            Belum ada berita atau pengumuman yang dipublikasikan.
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- Jadwal Agenda Terdekat (jika ada) --}}
            @if($agendaTerdekat->isNotEmpty())
                <div class="mt-4 p-3 p-md-4 rounded-4 bg-light border">
                    <h6 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <i class="bi bi-calendar-event-fill text-success"></i>
                        Agenda Kegiatan Mendatang
                    </h6>
                    <div class="row g-3">
                        @foreach($agendaTerdekat as $agenda)
                            <div class="col-md-4">
                                <div class="bg-white p-3 rounded-3 border h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge bg-success-subtle text-success">{{ $agenda->kategori_label }}</span>
                                        <small class="text-muted fw-semibold">{{ $agenda->tanggal_kegiatan->translatedFormat('d M Y, H:i') }}</small>
                                    </div>
                                    <a href="{{ route('public.berita.show', $agenda->slug) }}" class="fw-bold text-dark text-decoration-none d-block mt-1">
                                        {{ $agenda->judul }}
                                    </a>
                                    @if($agenda->lokasi_kegiatan)
                                        <small class="text-muted d-block mt-1">
                                            <i class="bi bi-geo-alt me-1"></i>{{ $agenda->lokasi_kegiatan }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- =====================================================================
         5. GALERI KEGIATAN WARGA (DENGAN LIGHTBOX MODAL)
         ===================================================================== --}}
    <section class="py-5">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
                <div>
                    <span class="rw-section-badge mb-2">
                        <i class="bi bi-images"></i> Dokumentasi Warga
                    </span>
                    <h2 class="rw-section-title h3 mb-0">Galeri Kegiatan RW 01</h2>
                </div>
                <small class="text-muted">Klik foto untuk memperbesar dokumentasi kegiatan</small>
            </div>

            <div class="row g-3">
                @forelse($galeriPreview as $foto)
                    <div class="col-sm-6 col-lg-4">
                        <div class="rw-gallery-item shadow-sm"
                             role="button"
                             tabindex="0"
                             data-bs-toggle="modal"
                             data-bs-target="#galeriPreviewModal"
                             data-gallery-trigger
                             data-image="{{ $foto->image_url }}"
                             data-title="{{ $foto->judul }}"
                             data-meta="{{ $foto->kategori_label }}{{ $foto->tanggal_kegiatan ? ' • ' . $foto->tanggal_kegiatan->translatedFormat('d M Y') : '' }}{{ $foto->lokasi ? ' • ' . $foto->lokasi : '' }}"
                             data-desc="{{ $foto->deskripsi }}">
                            <img src="{{ $foto->image_url }}" alt="{{ $foto->judul }}">
                            <div class="rw-gallery-caption">
                                <span class="badge bg-success mb-1">{{ $foto->kategori_label }}</span>
                                <div class="fw-bold small">{{ $foto->judul }}</div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center py-4">
                            Dokumentasi foto kegiatan belum tersedia.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    {{-- =====================================================================
         6. HIGHLIGHT POTENSI UMKM WARGA & CTA LAYANAN
         ===================================================================== --}}
    @if($umkmUnggulan->isNotEmpty())
        <section class="py-5 bg-white border-top">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
                    <div>
                        <span class="rw-section-badge mb-2">
                            <i class="bi bi-bag-heart-fill"></i> Ekonomi Kerakyatan
                        </span>
                        <h2 class="rw-section-title h3 mb-0">Potensi &amp; UMKM Warga RW 01</h2>
                    </div>
                    <a href="{{ route('public.umkm') }}" class="btn btn-rw-outline btn-sm">
                        Lihat Semua UMKM <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="row g-4">
                    @foreach($umkmUnggulan as $u)
                        <div class="col-md-4">
                            <div class="rw-card rw-card-hover h-100 overflow-hidden d-flex flex-column">
                                <img src="{{ $u->foto_url }}" alt="{{ $u->nama_usaha }}" class="w-100 object-fit-cover" style="height: 180px;">
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-primary-subtle text-primary">{{ $u->kategori_label }}</span>
                                        @if($u->rt)
                                            <small class="text-muted fw-semibold">{{ $u->rt->nama_rt }}</small>
                                        @endif
                                    </div>
                                    <h3 class="h6 fw-bold mb-1">{{ $u->nama_usaha }}</h3>
                                    <p class="small text-muted mb-2 flex-grow-1">{{ Str::limit($u->deskripsi, 95) }}</p>
                                    @if($u->jam_operasional)
                                        <small class="text-muted d-block mb-3">
                                            <i class="bi bi-clock me-1"></i>{{ $u->jam_operasional }}
                                        </small>
                                    @endif
                                    <a href="{{ $u->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm w-100 fw-semibold">
                                        <i class="bi bi-whatsapp me-1"></i> Hubungi Penjual
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Modal Lightbox Galeri --}}
    <div class="modal fade" id="galeriPreviewModal" tabindex="-1" aria-labelledby="galeriModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 overflow-hidden">
                <div class="modal-header border-0">
                    <div>
                        <h5 class="modal-title fw-bold" id="galeriModalTitle"></h5>
                        <small class="text-muted" id="galeriModalMeta"></small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body p-0 bg-dark text-center">
                    <img id="galeriModalImage" src="" alt="Preview Foto Kegiatan" class="img-fluid" style="max-height: 70vh;">
                </div>
                <div class="modal-footer justify-content-start border-0">
                    <p class="small text-muted mb-0" id="galeriModalDesc"></p>
                </div>
            </div>
        </div>
    </div>
@endsection
