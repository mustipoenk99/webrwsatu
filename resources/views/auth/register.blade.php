<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Registrasi Warga - {{ $settings['site_name'] ?? 'Portal Resmi RW 01' }}</title>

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
            <div class="col-lg-7">
                <div class="text-center mb-4">
                    <a href="{{ route('public.home') }}" class="text-decoration-none d-inline-flex align-items-center gap-2">
                        <span class="rw-brand-badge">RW01</span>
                        <div class="text-start">
                            <div class="fw-bold text-dark fs-5">{{ $settings['site_name'] ?? 'Portal Resmi RW 01' }}</div>
                            <small class="text-muted">Pendaftaran Akun Layanan Surat Warga</small>
                        </div>
                    </a>
                </div>

                <div class="rw-card p-4 p-md-5 shadow-sm">
                    <h1 class="h4 fw-bold mb-1">Registrasi Akun Warga RW 01</h1>
                    <p class="text-muted small mb-4">Warga wajib mendaftarkan akun terlebih dahulu untuk mengentri Surat Pengantar, Surat Keterangan, atau Surat Kematian.</p>

                    <form method="POST" action="{{ route('register.attempt') }}" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label small fw-semibold">Nama Lengkap (Sesuai KTP) *</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="nik" class="form-label small fw-semibold">NIK (16 Digit) *</label>
                                <input id="nik" type="text" name="nik" value="{{ old('nik') }}" maxlength="16" class="form-control @error('nik') is-invalid @enderror" required>
                                @error('nik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="rt_id" class="form-label small fw-semibold">Wilayah RT Domisili *</label>
                                <select id="rt_id" name="rt_id" class="form-select @error('rt_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih RT --</option>
                                    @foreach($daftarRt as $rt)
                                        <option value="{{ $rt->id }}" @selected(old('rt_id') == $rt->id)>{{ $rt->nama_rt }}</option>
                                    @endforeach
                                </select>
                                @error('rt_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label small fw-semibold">No. WhatsApp / HP Aktif *</label>
                                <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxx / 62812xxxx" required>
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="alamat" class="form-label small fw-semibold">Alamat Lengkap di RW 01 *</label>
                                <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" required>{{ old('alamat') }}</textarea>
                                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="email" class="form-label small fw-semibold">Alamat Email *</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label small fw-semibold">Kata Sandi (Min. 8 Karakter) *</label>
                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label small fw-semibold">Ulangi Kata Sandi *</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-rw-primary w-100 py-2.5 fw-bold mt-4">
                            <i class="bi bi-person-check-fill me-1"></i> Daftar &amp; Masuk ke Layanan Surat
                        </button>

                        <div class="d-flex flex-wrap justify-content-between align-items-center mt-3 small gap-2">
                            <span class="text-muted">Sudah memiliki akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Masuk di sini</a></span>
                            <a href="{{ route('public.home') }}" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke Beranda</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
