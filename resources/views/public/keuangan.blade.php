@extends('layouts.app')

@section('title', 'Transparansi Keuangan - ' . ($settings['site_name'] ?? 'Portal Resmi RW 01'))

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
        <div>
            <span class="rw-section-badge mb-2"><i class="bi bi-wallet2"></i> Keterbukaan Informasi</span>
            <h1 class="rw-section-title h2 mb-1">Transparansi Kas RW 01</h1>
            <p class="text-muted small mb-0">Ringkasan arus kas publik tanpa menampilkan data pribadi warga.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 d-print-none">
            <form method="GET" action="{{ route('public.keuangan') }}" class="d-flex gap-2">
                <select name="tahun" class="form-select form-select-sm" style="width: auto;">
                    @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" @selected($tahun === $y)>Tahun {{ $y }}</option>
                    @endfor
                </select>
                <select name="bulan" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua Bulan</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" @selected($bulan === $m)>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                    @endfor
                </select>
                <button type="submit" class="btn btn-outline-secondary btn-sm">Filter</button>
            </form>
            <a href="{{ route('public.keuangan.pdf', request()->query()) }}" target="_blank" rel="noopener noreferrer" class="btn btn-rw-outline btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Unduh Laporan PDF
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="rw-card p-4 border-start border-4 border-success">
                <small class="text-muted fw-semibold">Total Pemasukan</small>
                <div class="fs-4 fw-bold text-success mt-1">Rp {{ number_format($ringkasan['total_pemasukan'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="rw-card p-4 border-start border-4 border-danger">
                <small class="text-muted fw-semibold">Total Pengeluaran</small>
                <div class="fs-4 fw-bold text-danger mt-1">Rp {{ number_format($ringkasan['total_pengeluaran'], 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="rw-card p-4 border-start border-4 border-primary">
                <small class="text-muted fw-semibold">Saldo Kas RW Saat Ini</small>
                <div class="fs-4 fw-bold text-primary mt-1">Rp {{ number_format($ringkasan['saldo_akhir'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="rw-card p-4 mb-4">
        <h2 class="h6 fw-bold mb-3">Grafik Arus Kas 6 Bulan Terakhir</h2>
        <canvas id="kasPublicChart" height="95"></canvas>
    </div>

    <div class="rw-card p-4">
        <h2 class="h6 fw-bold mb-3">Rincian Transaksi Tahun {{ $tahun }}</h2>
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Kode</th>
                        <th>Kategori &amp; Sumber/Tujuan</th>
                        <th>Uraian</th>
                        <th>Jenis</th>
                        <th class="text-end">Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksi as $row)
                        <tr>
                            <td>{{ $row->tanggal_transaksi->translatedFormat('d M Y') }}</td>
                            <td class="text-muted">{{ $row->kode_transaksi }}</td>
                            <td>
                                <div class="fw-semibold">{{ $row->kategori }}</div>
                                <small class="text-muted">{{ $row->sumber_atau_tujuan ?? '-' }}</small>
                            </td>
                            <td>{{ $row->uraian }}</td>
                            <td>
                                <span class="badge {{ $row->jenis === 'pemasukan' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                    {{ ucfirst($row->jenis) }}
                                </span>
                            </td>
                            <td class="text-end fw-bold {{ $row->jenis === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                {{ $row->jenis === 'pemasukan' ? '+' : '-' }} Rp {{ number_format((float) $row->nominal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada catatan transaksi pada tahun ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $transaksi->links() }}</div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const ctx = document.getElementById('kasPublicChart');
    if (!ctx) return;
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($grafik['labels']),
            datasets: [
                { label: 'Pemasukan', data: @json($grafik['pemasukan']), backgroundColor: '#0F766E', borderRadius: 6 },
                { label: 'Pengeluaran', data: @json($grafik['pengeluaran']), backgroundColor: '#EF4444', borderRadius: 6 }
            ]
        },
        options: { responsive: true, scales: { y: { beginAtZero: true } } }
    });
});
</script>
@endpush
