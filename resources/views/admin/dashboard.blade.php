@extends('layouts.admin')

@section('title', 'Dashboard Admin - Portal Resmi RW 01')
@section('page_title', 'Dashboard Analitik RW 01')

@section('content')
    {{-- Kartu Ringkasan Analitik --}}
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="rw-card p-3 p-md-4 h-100 border-start border-4 border-warning">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-semibold d-block">
                            {{ $user->isKetuaRt() ? 'Surat Menunggu Verifikasi RT' : 'Pengajuan Surat Pending' }}
                        </small>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($suratPendingCount) }}</div>
                    </div>
                    <span class="rw-stat-icon bg-warning-subtle text-warning-emphasis">
                        <i class="bi bi-hourglass-split"></i>
                    </span>
                </div>
                <a href="{{ route('admin.surat.index') }}" class="small text-decoration-none fw-semibold d-inline-block mt-2">
                    Kelola pengajuan <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="rw-card p-3 p-md-4 h-100 border-start border-4 border-danger">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-semibold d-block">Laporan Warga Baru</small>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($aduanBaruCount) }}</div>
                    </div>
                    <span class="rw-stat-icon bg-danger-subtle text-danger">
                        <i class="bi bi-megaphone"></i>
                    </span>
                </div>
                <a href="{{ route('admin.pengaduan.index') }}" class="small text-decoration-none fw-semibold d-inline-block mt-2">
                    Lihat pengaduan <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="rw-card p-3 p-md-4 h-100 border-start border-4 border-primary">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-semibold d-block">Berita &amp; Agenda Aktif</small>
                        <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($totalBeritaPublished) }}</div>
                    </div>
                    <span class="rw-stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-newspaper"></i>
                    </span>
                </div>
                @if($user->hasRole(['super_admin', 'pengurus']))
                    <a href="{{ route('admin.berita.index') }}" class="small text-decoration-none fw-semibold d-inline-block mt-2">
                        Kelola berita <i class="bi bi-arrow-right"></i>
                    </a>
                @else
                    <small class="text-muted d-inline-block mt-2">{{ number_format($totalUmkmAktif) }} UMKM warga terdaftar</small>
                @endif
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="rw-card p-3 p-md-4 h-100 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <small class="text-muted fw-semibold d-block">Saldo Kas RW Terkini</small>
                        <div class="fs-4 fw-bold text-success mt-1">
                            Rp {{ number_format($ringkasanKas['saldo_akhir'], 0, ',', '.') }}
                        </div>
                    </div>
                    <span class="rw-stat-icon bg-success-subtle text-success">
                        <i class="bi bi-wallet2"></i>
                    </span>
                </div>
                @if($user->hasRole(['super_admin', 'pengurus']))
                    <a href="{{ route('admin.kas.index') }}" class="small text-decoration-none fw-semibold d-inline-block mt-2">
                        Kelola kas RW <i class="bi bi-arrow-right"></i>
                    </a>
                @else
                    <small class="text-muted d-inline-block mt-2">
                        Masuk: Rp {{ number_format($ringkasanKas['total_pemasukan'], 0, ',', '.') }}
                    </small>
                @endif
            </div>
        </div>
    </div>

    {{-- Pintasan Usulan Musrenbang & RT Berkelas --}}
    <div class="rw-card p-3 p-md-4 mb-4 border-start border-4 border-info">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h6 fw-bold mb-1">
                    <i class="bi bi-building-up text-info me-1"></i>
                    Rekapitulasi Usulan Musrenbang &amp; RT Berkelas (RTB)
                </h2>
                <small class="text-muted">
                    Tercatat <strong>{{ number_format($totalUsulanMusrenbang ?? 0) }}</strong> usulan Musrenbang (Lampiran IA) dan
                    <strong>{{ number_format($totalUsulanRtb ?? 0) }}</strong> usulan RT Berkelas (Lampiran II).
                </small>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.usulan.create') }}" class="btn btn-sm btn-rw-primary">
                    <i class="bi bi-plus-lg me-1"></i> Input Usulan
                </a>
                <a href="{{ route('admin.usulan.export.excel', ['jenis_usulan' => 'musrenbang']) }}" class="btn btn-sm btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> Excel Form 2.3
                </a>
                <a href="{{ route('admin.usulan.export.excel', ['jenis_usulan' => 'rtb']) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> Excel Form 1.3
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Antrean Pengajuan Surat Terbaru --}}
        <div class="col-lg-7">
            <div class="rw-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 fw-bold mb-0">
                        Pengajuan Surat Terbaru
                        @if($user->isKetuaRt() && $user->rt)
                            <span class="badge bg-info-subtle text-info-emphasis ms-1">{{ $user->rt->nama_rt }}</span>
                        @endif
                    </h2>
                    <a href="{{ route('admin.surat.index') }}" class="btn btn-sm btn-rw-outline">Lihat Semua</a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode &amp; Pemohon</th>
                                <th>Jenis Surat</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($suratTerbaru as $s)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $s->nama_pemohon }}</div>
                                        <small class="text-muted">{{ $s->kode_tracking }} &bull; {{ $s->rt?->nama_rt }}</small>
                                    </td>
                                    <td>{{ $s->jenis_surat_label }}</td>
                                    <td><span class="badge {{ $s->status_badge_class }}">{{ $s->status_label }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.surat.show', $s) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada pengajuan surat.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Grafik Arus Kas RW --}}
        <div class="col-lg-5">
            <div class="rw-card p-4 h-100">
                <h2 class="h6 fw-bold mb-3">Ringkasan Kas RW (6 Bulan Terakhir)</h2>
                <canvas id="adminKasChart" height="200"></canvas>
            </div>
        </div>

        {{-- Laporan Pengaduan Warga Terbaru --}}
        <div class="col-12">
            <div class="rw-card p-4">
                <h2 class="h6 fw-bold mb-3">Aspirasi &amp; Pengaduan Warga Terbaru</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle small mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tiket</th>
                                <th>Judul Laporan</th>
                                <th>Kategori &amp; Wilayah</th>
                                <th>Pelapor</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($aduanTerbaru as $a)
                                <tr>
                                    <td class="fw-semibold">
                                        <a href="{{ route('admin.pengaduan.show', $a) }}" class="text-decoration-none">{{ $a->kode_tiket }}</a>
                                    </td>
                                    <td>{{ $a->judul }}</td>
                                    <td>{{ $a->kategori_label }} &bull; {{ $a->rt?->nama_rt ?? 'Umum RW 01' }}</td>
                                    <td>{{ $a->is_anonim ? 'Anonim' : $a->nama_pelapor }}</td>
                                    <td><span class="badge bg-secondary-subtle text-secondary">{{ $a->status_label }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada laporan pengaduan warga.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('adminKasChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($grafikKas['labels']),
            datasets: [
                { label: 'Pemasukan', data: @json($grafikKas['pemasukan']), backgroundColor: '#0F766E', borderRadius: 5 },
                { label: 'Pengeluaran', data: @json($grafikKas['pengeluaran']), backgroundColor: '#EF4444', borderRadius: 5 }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
});
</script>
@endpush
