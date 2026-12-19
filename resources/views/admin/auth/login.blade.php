<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login Panel Admin - {{ $settings['site_name'] ?? 'Portal Resmi RW 01' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/rw01-theme.css') }}" rel="stylesheet">
</head>
<body class="d-flex align-items-center min-vh-100 py-5" style="background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="text-center mb-4">
                    <a href="{{ route('public.home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2">
                        <span class="rw-brand-badge">RW01</span>
                        <div class="text-start">
                            <div class="fw-bold text-dark fs-5">{{ $settings['site_name'] ?? 'Portal Resmi RW 01' }}</div>
                            <small class="text-muted">Panel Administrasi Pengurus &amp; Ketua RT</small>
                        </div>
                    </a>
                </div>

                <div class="rw-card p-4 p-md-5 shadow-sm">
                    <h1 class="h4 fw-bold mb-1">Masuk ke Portal RW 01</h1>
                    <p class="text-muted small mb-4">Masuk sebagai Warga terdaftar, Ketua RT, Pengurus, atau Super Admin RW.</p>

                    @if(session('status'))
                        <div class="alert alert-success small">{{ session('status') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger small">{{ session('error') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                        @csrf
                        <div class="mb-3">
                            <label for="login" class="form-label small fw-semibold">Email atau Username</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                                <input id="login"
                                       type="text"
                                       name="login"
                                       value="{{ old('login') }}"
                                       class="form-control @error('login') is-invalid @enderror"
                                       placeholder="admin@rw01.id"
                                       autocomplete="username"
                                       required
                                       autofocus>
                                @error('login')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                <input id="password"
                                       type="password"
                                       name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Masukkan kata sandi"
                                       autocomplete="current-password"
                                       required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                                <label class="form-check-label small text-muted" for="remember">Ingat sesi saya</label>
                            </div>
                            <a href="{{ route('public.home') }}" class="small text-decoration-none">
                                <i class="bi bi-arrow-left"></i> Kembali ke Beranda
                            </a>
                        </div>

                        <button type="submit" class="btn btn-rw-primary w-100 py-2.5 fw-bold">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                        </button>

                        <div class="text-center mt-3 small text-muted">
                            Warga belum punya akun layanan surat?
                            <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar Akun Warga</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
