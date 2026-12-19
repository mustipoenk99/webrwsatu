@extends('layouts.admin')
@section('title', 'Transparansi Kas RW - Panel Admin RW 01')
@section('page_title', 'Manajemen Kas RW 01')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="rw-card p-3 border-start border-4 border-success">
            <small class="text-muted fw-semibold">Total Pemasukan</small>
            <div class="fs-4 fw-bold text-success">Rp {{ number_format($ringkasan['total_pemasukan'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="rw-card p-3 border-start border-4 border-danger">
            <small class="text-muted fw-semibold">Total Pengeluaran</small>
            <div class="fs-4 fw-bold text-danger">Rp {{ number_format($ringkasan['total_pengeluaran'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="rw-card p-3 border-start border-4 border-primary">
            <small class="text-muted fw-semibold">Saldo Kas RW Saat Ini</small>
            <div class="fs-4 fw-bold text-primary">Rp {{ number_format($ringkasan['saldo_akhir'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="rw-card p-4">
    <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4">
        <form method="GET" action="{{ route('admin.kas.index') }}" class="d-flex flex-wrap gap-2">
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
            <select name="jenis" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Jenis</option>
                <option value="pemasukan" @selected($jenis === 'pemasukan')>Pemasukan</option>
                <option value="pengeluaran" @selected($jenis === 'pengeluaran')>Pengeluaran</option>
            </select>
            <button class="btn btn-outline-secondary btn-sm">Filter</button>
        </form>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.kas.export.excel', request()->query()) }}" class="btn btn-outline-success btn-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Excel (CSV)
            </a>
            <a href="{{ route('admin.kas.export.pdf', request()->query()) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Laporan PDF
            </a>
            <a href="{{ route('admin.kas.create') }}" class="btn btn-rw-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Catat Transaksi
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal &amp; Kode</th>
                    <th>Kategori &amp; Sumber/Tujuan</th>
                    <th>Uraian</th>
                    <th>Jenis</th>
                    <th class="text-end">Nominal</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $row)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $row->tanggal_transaksi->translatedFormat('d M Y') }}</div>
                            <small class="text-muted">{{ $row->kode_transaksi }}</small>
                        </td>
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
                            Rp {{ number_format((float) $row->nominal, 0, ',', '.') }}
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.kas.edit', $row) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.kas.destroy', $row) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan transaksi kas ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada transaksi kas pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $transaksi->links() }}</div>
</div>
@endsection
