<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Panel Admin - Portal Resmi RW 01')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/rw01-theme.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-light">
@php
    $authUser = auth()->user()?->loadMissing(['role', 'rt']);
@endphp

<div class="d-flex min-vh-100">
    {{-- Sidebar Desktop --}}
    <aside class="rw-admin-sidebar d-none d-lg-flex flex-column p-3 flex-shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-white text-decoration-none mb-4 pb-3 border-bottom border-secondary border-opacity-50">
            <span class="rw-brand-badge">RW01</span>
            <div class="lh-sm">
                <div class="fw-bold">Panel Admin RW 01</div>
                <small class="text-secondary">{{ $authUser?->role?->name ?? 'Operator' }}</small>
            </div>
        </a>

        <nav class="nav flex-column flex-grow-1" aria-label="Menu Sidebar Admin">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
            <a class="nav-link {{ request()->routeIs('admin.surat.*') ? 'active' : '' }}" href="{{ route('admin.surat.index') }}">
                <i class="bi bi-file-earmark-check"></i> Pengajuan Surat
            </a>
            <a class="nav-link {{ request()->routeIs('admin.pengaduan.*') ? 'active' : '' }}" href="{{ route('admin.pengaduan.index') }}">
                <i class="bi bi-megaphone"></i> Pengaduan Warga
            </a>
            <a class="nav-link {{ request()->routeIs('admin.usulan.*') ? 'active' : '' }}" href="{{ route('admin.usulan.index') }}">
                <i class="bi bi-building-up"></i> Musrenbang &amp; RTB
            </a>

            @if($authUser?->hasRole(['super_admin', 'pengurus']))
                <div class="small text-uppercase text-secondary fw-bold px-2 mt-3 mb-1" style="font-size: 0.7rem;">Konten &amp; Keuangan</div>
                <a class="nav-link {{ request()->routeIs('admin.berita.*') ? 'active' : '' }}" href="{{ route('admin.berita.index') }}">
                    <i class="bi bi-newspaper"></i> Berita &amp; Agenda
                </a>
                <a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">
                    <i class="bi bi-images"></i> Galeri Kegiatan
                </a>
                <a class="nav-link {{ request()->routeIs('admin.kas.*') ? 'active' : '' }}" href="{{ route('admin.kas.index') }}">
                    <i class="bi bi-wallet2"></i> Kas RW 01
                </a>
                <a class="nav-link {{ request()->routeIs('admin.umkm.*') ? 'active' : '' }}" href="{{ route('admin.umkm.index') }}">
                    <i class="bi bi-shop"></i> UMKM Warga
                </a>
                <a class="nav-link {{ request()->routeIs('admin.pengurus.*') ? 'active' : '' }}" href="{{ route('admin.pengurus.index') }}">
                    <i class="bi bi-diagram-3"></i> Pengurus RW
                </a>
            @endif

            @if($authUser?->isSuperAdmin())
                <div class="small text-uppercase text-secondary fw-bold px-2 mt-3 mb-1" style="font-size: 0.7rem;">Administrasi Sistem</div>
                <a class="nav-link {{ request()->routeIs('admin.rt.*') ? 'active' : '' }}" href="{{ route('admin.rt.index') }}">
                    <i class="bi bi-houses"></i> Wilayah RT
                </a>
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    <i class="bi bi-people"></i> Pengguna &amp; Role
                </a>
                <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                    <i class="bi bi-gear"></i> Pengaturan Web
                </a>
            @endif

            <hr class="border-secondary border-opacity-50 my-3">
            <a class="nav-link" href="{{ route('public.home') }}" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-box-arrow-up-right"></i> Lihat Portal Publik
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-3 border-top border-secondary border-opacity-50">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100 d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </button>
        </form>
    </aside>

    {{-- Offcanvas Sidebar Mobile --}}
    <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="adminMobileSidebar">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title fw-bold">Menu Panel Admin</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <nav class="nav flex-column flex-grow-1 gap-1">
                <a class="nav-link text-white" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                <a class="nav-link text-white" href="{{ route('admin.surat.index') }}"><i class="bi bi-file-earmark-check me-2"></i>Pengajuan Surat</a>
                <a class="nav-link text-white" href="{{ route('admin.pengaduan.index') }}"><i class="bi bi-megaphone me-2"></i>Pengaduan Warga</a>
                <a class="nav-link text-white" href="{{ route('admin.usulan.index') }}"><i class="bi bi-building-up me-2"></i>Musrenbang &amp; RTB</a>
                @if($authUser?->hasRole(['super_admin', 'pengurus']))
                    <a class="nav-link text-white" href="{{ route('admin.berita.index') }}"><i class="bi bi-newspaper me-2"></i>Berita &amp; Agenda</a>
                    <a class="nav-link text-white" href="{{ route('admin.galeri.index') }}"><i class="bi bi-images me-2"></i>Galeri Kegiatan</a>
                    <a class="nav-link text-white" href="{{ route('admin.kas.index') }}"><i class="bi bi-wallet2 me-2"></i>Kas RW 01</a>
                    <a class="nav-link text-white" href="{{ route('admin.umkm.index') }}"><i class="bi bi-shop me-2"></i>UMKM Warga</a>
                    <a class="nav-link text-white" href="{{ route('admin.pengurus.index') }}"><i class="bi bi-diagram-3 me-2"></i>Pengurus RW</a>
                @endif
                @if($authUser?->isSuperAdmin())
                    <a class="nav-link text-white" href="{{ route('admin.rt.index') }}"><i class="bi bi-houses me-2"></i>Wilayah RT</a>
                    <a class="nav-link text-white" href="{{ route('admin.users.index') }}"><i class="bi bi-people me-2"></i>Pengguna &amp; Role</a>
                    <a class="nav-link text-white" href="{{ route('admin.settings.index') }}"><i class="bi bi-gear me-2"></i>Pengaturan Web</a>
                @endif
                <a class="nav-link text-white" href="{{ route('public.home') }}"><i class="bi bi-globe me-2"></i>Portal Publik</a>
            </nav>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">Keluar</button>
            </form>
        </div>
    </div>

    {{-- Main Content Wrapper --}}
    <div class="flex-grow-1 d-flex flex-column min-w-0">
        {{-- Topbar --}}
        <header class="bg-white border-bottom px-3 px-md-4 py-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h1 class="h5 fw-bold mb-0">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="text-end d-none d-sm-block lh-sm">
                    <div class="fw-semibold small text-dark">{{ $authUser?->name }}</div>
                    <small class="text-muted">
                        {{ $authUser?->role?->name }}
                        @if($authUser?->rt)
                            &bull; {{ $authUser->rt->nama_rt }}
                        @endif
                    </small>
                </div>
                <span class="rw-brand-badge" style="width: 36px; height: 36px; font-size: 0.85rem;">
                    {{ Str::upper(Str::substr($authUser?->name ?? 'AD', 0, 2)) }}
                </span>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="p-3 p-md-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show small" role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
