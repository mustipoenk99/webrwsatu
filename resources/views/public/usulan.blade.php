@extends('layouts.app')

@section('title', 'Usulan Musrenbang & RT Berkelas - ' . ($settings['site_name'] ?? 'Portal Resmi RW 01'))

@section('content')
<div class="container py-5">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <span class="rw-section-badge mb-2"><i class="bi bi-building-gear"></i> Perencanaan Partisipatif RW 01</span>
            <h1 class="rw-section-title h2 mb-1">Usulan Musrenbang &amp; RT Berkelas (RTB)</h1>
            <p class="text-muted small mb-0">
                Pengajuan usulan berdasarkan Kamus Usulan Resmi (Lampiran IA Musrenbang &amp; Lampiran II RT Berkelas) beserta ekspor format berita acara Excel.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('public.usulan.export.excel', ['jenis_usulan' => 'musrenbang', 'rt_id' => $rtFilter ?: null]) }}" class="btn btn-sm btn-success">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel Form 2.3 (Musrenbang)
            </a>
            <a href="{{ route('public.usulan.export.excel', ['jenis_usulan' => 'rtb', 'rt_id' => $rtFilter ?: null]) }}" class="btn btn-sm btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel Form 1.3 (RT Berkelas)
            </a>
        </div>
    </div>

    {{-- Statistik Singkat --}}
    <div class="row g-3 mb-5">
        <div class="col-md-6">
            <div class="rw-card p-4 h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold d-block">Usulan Musrenbang (Lampiran IA &bull; {{ $stats['kamus_musrenbang'] }} Item Kamus)</small>
                        <div class="fs-4 fw-bold text-dark mt-1">
                            {{ number_format($stats['count_musrenbang']) }} Usulan
                            <span class="fs-6 text-primary ms-2">Rp {{ number_format($stats['biaya_musrenbang'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <span class="rw-stat-icon bg-primary-subtle text-primary"><i class="bi bi-diagram-3"></i></span>
                </div>
                @include('usulan._pagu_summary_bar', ['mode' => 'musrenbang', 'paguSummary' => $paguSummary])
            </div>
        </div>

        <div class="col-md-6">
            <div class="rw-card p-4 h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted fw-semibold d-block">Usulan RT Berkelas / RTB (Lampiran II &bull; {{ $stats['kamus_rtb'] }} Item Kamus)</small>
                        <div class="fs-4 fw-bold text-dark mt-1">
                            {{ number_format($stats['count_rtb']) }} Usulan
                            <span class="fs-6 text-success ms-2">Rp {{ number_format($stats['biaya_rtb'], 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <span class="rw-stat-icon bg-success-subtle text-success"><i class="bi bi-houses-fill"></i></span>
                </div>
                @include('usulan._pagu_summary_bar', [
                    'mode' => 'rtb',
                    'paguSummary' => $paguSummary,
                    'focusRtId' => $rtFilter ?: null,
                    'daftarRt' => $daftarRt,
                ])
            </div>
        </div>
    </div>

    @if(session('success_usulan'))
        <div class="alert alert-success alert-dismissible fade show small mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success_usulan') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    {{-- Formulir Pengajuan 3-Langkah (Khusus Warga / Pengurus Terdaftar) --}}
    <div id="form-usulan" class="mb-5">
        @auth
            @include('usulan._form_steps', [
                'formAction' => route('public.usulan.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Kirim Usulan Kegiatan',
                'cancelUrl' => null,
                'usulan' => null,
                'defaultJenis' => in_array($jenis, ['musrenbang', 'rtb'], true) ? $jenis : '',
            ])
        @else
            <div class="rw-card p-4 border-start border-4 border-primary">
                <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1">Entri Usulan Musrenbang &amp; RT Berkelas</h2>
                        <p class="small text-muted mb-0">
                            Silakan daftar atau masuk menggunakan akun warga/pengurus RW 01 untuk mengajukan usulan baru berdasarkan Kamus Usulan Lampiran IA &amp; II.
                        </p>
                    </div>
                    <div class="d-flex gap-2 flex-shrink-0">
                        <a href="{{ route('login') }}" class="btn btn-rw-primary btn-sm">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-success btn-sm">
                            <i class="bi bi-person-plus me-1"></i> Daftar Warga
                        </a>
                    </div>
                </div>
            </div>
        @endauth
    </div>

    {{-- Rekapitulasi Usulan Warga RW 01 --}}
    <div class="rw-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0">Rekapitulasi Daftar Usulan RW 01</h2>
                <small class="text-muted">Transparansi daftar usulan Musrenbang (Form 2.3) &amp; RT Berkelas (Form 1.3).</small>
            </div>

            <form method="GET" action="{{ route('public.usulan') }}" class="d-flex flex-wrap gap-2">
                <select name="jenis_usulan" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua Jenis</option>
                    <option value="musrenbang" @selected($jenis === 'musrenbang')>Musrenbang (IA)</option>
                    <option value="rtb" @selected($jenis === 'rtb')>RT Berkelas (II)</option>
                </select>
                <select name="rt_id" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua RT</option>
                    @foreach($daftarRt as $rt)
                        <option value="{{ $rt->id }}" @selected($rtFilter === $rt->id)>{{ $rt->nama_rt }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-rw-outline">Tampilkan</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Prioritas</th>
                        <th>Jenis &amp; Wilayah</th>
                        <th>Uraian &amp; Permasalahan</th>
                        <th>Volume &amp; Subtotal</th>
                        <th>Perangkat Daerah</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usulans as $item)
                        <tr>
                            <td class="text-center fw-bold">#{{ $item->prioritas }}</td>
                            <td>
                                <span class="badge {{ $item->jenis_usulan === 'rtb' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }}">
                                    {{ $item->jenis_usulan === 'rtb' ? 'RT Berkelas' : 'Musrenbang' }}
                                </span>
                                <div class="fw-semibold mt-1">{{ $item->rt?->nama_rt ?? 'RW 01' }}</div>
                                <small class="text-muted">{{ $item->kode_usulan }}</small>
                            </td>
                            <td style="min-width: 240px;">
                                <div class="fw-semibold text-dark">{{ $item->excel_uraian }}</div>
                                <div class="text-muted">{{ $item->permasalahan }}</div>
                                <small class="text-muted d-block mt-1"><i class="bi bi-geo-alt me-1"></i>{{ $item->alamat_lokasi }}</small>
                            </td>
                            <td class="text-nowrap">
                                <div class="fw-semibold">{{ number_format((float) $item->volume, 2, ',', '.') }} {{ $item->satuan }}</div>
                                <div class="fw-bold text-success">Rp {{ number_format((float) $item->subtotal_biaya, 0, ',', '.') }}</div>
                            </td>
                            <td>{{ $item->perangkat_daerah }}</td>
                            <td><span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Belum ada data usulan pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($usulans->hasPages())
            <div class="mt-3 pt-3 border-top">
                {{ $usulans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
