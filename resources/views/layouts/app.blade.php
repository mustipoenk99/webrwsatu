<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($settings['site_name'] ?? 'Portal Resmi RW 01') . ' - ' . ($settings['wilayah_label'] ?? ''))</title>
    <meta name="description" content="@yield('meta_description', $settings['tagline'] ?? 'Portal Resmi Informasi, Layanan Warga, dan Transparansi Keuangan RW 01')">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Tema Kustom RW 01 -->
    <link href="{{ asset('assets/css/rw01-theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- 1. Top Utility Bar (Desktop & Tablet) --}}
    <div class="rw-topbar py-2 d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
                <span>
                    <i class="bi bi-geo-alt-fill text-info me-1"></i>
                    {{ $settings['wilayah_label'] ?? 'Kelurahan Pandanwangi' }}
                </span>
                <span class="opacity-50">|</span>
                <span>
                    <i class="bi bi-clock me-1"></i>
                    {{ $settings['jam_operasional'] ?? 'Senin – Sabtu, 08.00 – 16.00 WIB' }}
                </span>
            </div>
            <div class="d-flex align-items-center gap-3">
                @if(!empty($settings['whatsapp_layanan']))
                    <a href="https://wa.me/{{ preg_replace('/\D+/', '', $settings['whatsapp_layanan']) }}" target="_blank" rel="noopener noreferrer">
                        <i class="bi bi-whatsapp me-1 text-success"></i>WA Layanan
                    </a>
                @endif
                @if(!empty($settings['email_resmi']))
                    <a href="mailto:{{ $settings['email_resmi'] }}">
                        <i class="bi bi-envelope me-1"></i>{{ $settings['email_resmi'] }}
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- 2. Header Identitas Portal (Logo, Nama RW, Alamat, & Ikon Media Sosial) --}}
    <header class="bg-white border-bottom py-2 py-md-3">
        <div class="container d-flex justify-content-between align-items-center gap-3">
            <a class="d-flex align-items-center gap-2 gap-md-3 text-decoration-none" href="{{ route('public.home') }}">
                @if(!empty($settings['logo_path']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings['logo_path']))
                    <img src="{{ asset('storage/' . $settings['logo_path']) }}" alt="Logo RW 01" width="48" height="48" class="rounded-3 object-fit-cover">
                @else
                    <span class="rw-brand-badge" style="width: 46px; height: 46px;">RW01</span>
                @endif
                <div class="lh-sm">
                    <div class="fw-bold text-dark fs-5">{{ $settings['site_name'] ?? 'Portal Resmi RW 01' }}</div>
                    <small class="text-muted d-block">
                        {{ $settings['alamat_sekretariat'] ?? 'Balai RW 01, Kel. Pandanwangi' }}
                    </small>
                </div>
            </a>

            <div class="d-flex align-items-center gap-2">
                @if(!empty($settings['facebook_url']))
                    <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-light btn-sm rounded-circle border text-secondary" aria-label="Facebook RW 01">
                        <i class="bi bi-facebook"></i>
                    </a>
                @endif
                @if(!empty($settings['instagram_url']))
                    <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-light btn-sm rounded-circle border text-secondary" aria-label="Instagram RW 01">
                        <i class="bi bi-instagram"></i>
                    </a>
                @endif
                @if(!empty($settings['youtube_url']))
                    <a href="{{ $settings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-light btn-sm rounded-circle border text-secondary" aria-label="YouTube RW 01">
                        <i class="bi bi-youtube"></i>
                    </a>
                @endif
            </div>
        </div>
    </header>

    {{-- 3. Frame Foto Kegiatan Slider (Tepat di Bawah Header, di Atas Menu) --}}
    <section class="rw-activity-slider-frame" aria-label="Slider Foto Kegiatan RW 01">
        @php
            $slides = isset($headerSlides) && $headerSlides->isNotEmpty() ? $headerSlides : collect();
        @endphp
        <div id="kegiatanHeaderSlider" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
            @if($slides->count() > 1)
                <div class="carousel-indicators mb-2">
                    @foreach($slides as $idx => $slide)
                        <button type="button"
                                data-bs-target="#kegiatanHeaderSlider"
                                data-bs-slide-to="{{ $idx }}"
                                class="{{ $idx === 0 ? 'active' : '' }}"
                                aria-current="{{ $idx === 0 ? 'true' : 'false' }}"
                                aria-label="Kegiatan {{ $idx + 1 }}"></button>
                    @endforeach
                </div>
            @endif

            <div class="carousel-inner">
                @forelse($slides as $idx => $slide)
                    <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                        <img src="{{ $slide->image_url }}"
                             alt="{{ $slide->judul }}"
                             class="rw-activity-slide-img">
                        <div class="rw-activity-caption">
                            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-2">
                                <div>
                                    <span class="badge bg-success mb-1">{{ $slide->kategori_label }}</span>
                                    <h2 class="h5 fw-bold mb-0 text-white">{{ $slide->judul }}</h2>
                                    @if($slide->lokasi || $slide->tanggal_kegiatan)
                                        <small class="text-white text-opacity-75">
                                            {{ $slide->lokasi }}
                                            @if($slide->lokasi && $slide->tanggal_kegiatan) &bull; @endif
                                            {{ optional($slide->tanggal_kegiatan)->translatedFormat('d M Y') }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="carousel-item active">
                        <img src="{{ asset('assets/images/kegiatan-slide-1.svg') }}"
                             alt="Dokumentasi Kegiatan RW 01"
                             class="rw-activity-slide-img">
                    </div>
                @endforelse
            </div>

            @if($slides->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#kegiatanHeaderSlider" data-bs-slide="prev" aria-label="Kegiatan sebelumnya">
                    <span class="rw-slider-arrow"><i class="bi bi-chevron-left"></i></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#kegiatanHeaderSlider" data-bs-slide="next" aria-label="Kegiatan berikutnya">
                    <span class="rw-slider-arrow"><i class="bi bi-chevron-right"></i></span>
                </button>
            @endif
        </div>
    </section>

    {{-- 4. Sticky Menu Navigasi Utama (Di Bawah Frame Slider Foto Kegiatan) --}}
    <nav class="navbar navbar-expand-lg rw-navbar sticky-top py-2" aria-label="Navigasi Utama Portal RW 01">
        <div class="container">
            <a class="navbar-brand fw-bold text-dark fs-6 d-lg-none text-decoration-none" href="{{ route('public.home') }}">
                Menu Portal RW 01
            </a>

            <button class="navbar-toggler border-0 shadow-none ms-auto d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-controls="mobileNavDrawer" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Offcanvas Menu pada Mobile, Inline pada Desktop --}}
            <div class="offcanvas offcanvas-end" tabindex="-1" id="mobileNavDrawer" aria-labelledby="mobileNavDrawerLabel">
                <div class="offcanvas-header border-bottom">
                    <h5 class="offcanvas-title fw-bold text-dark" id="mobileNavDrawerLabel">
                        {{ $settings['site_name'] ?? 'Menu Portal RW 01' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
                </div>
                <div class="offcanvas-body align-items-lg-center">
                    <ul class="navbar-nav me-lg-auto mb-3 mb-lg-0 gap-lg-1">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.home') ? 'active' : '' }}" href="{{ route('public.home') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.profil') ? 'active' : '' }}" href="{{ route('public.profil') }}">Profil RW</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.berita.*') ? 'active' : '' }}" href="{{ route('public.berita.index') }}">Berita &amp; Agenda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.keuangan') ? 'active' : '' }}" href="{{ route('public.keuangan') }}">Keuangan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.umkm') ? 'active' : '' }}" href="{{ route('public.umkm') }}">UMKM</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.layanan') ? 'active' : '' }}" href="{{ route('public.layanan') }}">Layanan &amp; Aduan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.usulan*') ? 'active' : '' }}" href="{{ route('public.usulan') }}">Musrenbang &amp; RTB</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.kontak') ? 'active' : '' }}" href="{{ route('public.kontak') }}">Kontak</a>
                        </li>
                    </ul>

                    <div class="d-flex flex-column flex-lg-row gap-2">
                        <a href="{{ route('public.layanan') }}#tracking-surat" class="btn btn-rw-outline btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                            <i class="bi bi-search"></i>
                            <span>Lacak Surat</span>
                        </a>
                        @auth
                            @if(auth()->user()->isWarga())
                                <a href="{{ route('public.layanan') }}#form-surat" class="btn btn-rw-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                    <i class="bi bi-file-earmark-plus"></i>
                                    <span>Surat Saya</span>
                                </a>
                                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Keluar</button>
                                </form>
                            @else
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-rw-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                    <i class="bi bi-speedometer2"></i>
                                    <span>Dashboard</span>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="btn btn-outline-success btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-person-plus"></i>
                                <span>Daftar Warga</span>
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-rw-primary btn-sm d-inline-flex align-items-center justify-content-center gap-1">
                                <i class="bi bi-shield-lock"></i>
                                <span>Masuk</span>
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    {{-- Konten Utama Halaman --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer Responsif --}}
    <footer class="rw-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary-subtle border-opacity-25">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="rw-brand-badge">RW01</span>
                        <div>
                            <h5 class="text-white fw-bold mb-0">{{ $settings['site_name'] ?? 'Portal Resmi RW 01' }}</h5>
                            <small class="text-secondary">{{ $settings['wilayah_label'] ?? '' }}</small>
                        </div>
                    </div>
                    <p class="small text-secondary mb-3">
                        {{ $settings['tagline'] ?? 'Transparan, Guyub, Asri, dan Melayani Warga Sepenuh Hati.' }}
                    </p>
                    <div class="d-flex gap-2">
                        @if(!empty($settings['instagram_url']))
                            <a href="{{ $settings['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm rounded-circle" aria-label="Instagram RW 01">
                                <i class="bi bi-instagram"></i>
                            </a>
                        @endif
                        @if(!empty($settings['facebook_url']))
                            <a href="{{ $settings['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm rounded-circle" aria-label="Facebook RW 01">
                                <i class="bi bi-facebook"></i>
                            </a>
                        @endif
                        @if(!empty($settings['youtube_url']))
                            <a href="{{ $settings['youtube_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-light btn-sm rounded-circle" aria-label="YouTube RW 01">
                                <i class="bi bi-youtube"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('public.home') }}">Beranda</a></li>
                        <li><a href="{{ route('public.profil') }}">Profil &amp; Pengurus</a></li>
                        <li><a href="{{ route('public.berita.index') }}">Berita &amp; Agenda</a></li>
                        <li><a href="{{ route('public.keuangan') }}">Transparansi Kas</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Layanan Warga</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="{{ route('public.layanan') }}#form-surat">Pengajuan Surat Pengantar</a></li>
                        <li><a href="{{ route('public.layanan') }}#tracking-surat">Cek Status Surat</a></li>
                        <li><a href="{{ route('public.layanan') }}#form-pengaduan">Aspirasi &amp; Pengaduan</a></li>
                        <li><a href="{{ route('public.usulan') }}">Usulan Musrenbang &amp; RTB</a></li>
                        <li><a href="{{ route('public.umkm') }}">Direktori UMKM Warga</a></li>
                    </ul>
                </div>

                <div class="col-lg-3">
                    <h6 class="text-white fw-bold mb-3">Sekretariat RW 01</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li class="d-flex gap-2">
                            <i class="bi bi-geo-alt text-info"></i>
                            <span>{{ $settings['alamat_sekretariat'] ?? 'Balai Warga RW 01' }}</span>
                        </li>
                        <li class="d-flex gap-2">
                            <i class="bi bi-clock text-info"></i>
                            <span>{{ $settings['jam_operasional'] ?? 'Senin – Sabtu, 08.00 – 16.00 WIB' }}</span>
                        </li>
                        @if(!empty($settings['whatsapp_layanan']))
                            <li class="d-flex gap-2">
                                <i class="bi bi-whatsapp text-success"></i>
                                <a href="https://wa.me/{{ preg_replace('/\D+/', '', $settings['whatsapp_layanan']) }}" target="_blank" rel="noopener noreferrer">
                                    WhatsApp Layanan RW
                                </a>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 small text-secondary gap-2">
                <span>&copy; {{ date('Y') }} {{ $settings['site_name'] ?? 'Portal Resmi RW 01' }}. Seluruh hak cipta dilindungi.</span>
                <span>Dibangun untuk keterbukaan informasi &amp; pelayanan warga.</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap Bundle JS & Script RW 01 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/rw01-app.js') }}"></script>
    @stack('scripts')
</body>
</html>
