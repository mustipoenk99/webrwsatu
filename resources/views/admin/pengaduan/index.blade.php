@extends('layouts.admin')
@section('title', 'Pengaduan Warga - Panel Admin RW 01')
@section('page_title', 'Laporan & Aspirasi Warga')

@section('content')
<div class="rw-card p-4">
    <form method="GET" action="{{ route('admin.pengaduan.index') }}" class="d-flex flex-wrap gap-2 mb-4">
        <select name="kategori" class="form-select form-select-sm" style="width: auto;">
            <option value="">Semua Kategori</option>
            @foreach(\App\Models\Pengaduan::KATEGORI_LABELS as $k => $lbl)
                <option value="{{ $k }}" @selected($kategori === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <select name="status" class="form-select form-select-sm" style="width: auto;">
            <option value="">Semua Status</option>
            @foreach(\App\Models\Pengaduan::STATUS_LABELS as $k => $lbl)
                <option value="{{ $k }}" @selected($status === $k)>{{ $lbl }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-secondary btn-sm">Filter</button>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tiket &amp; Tanggal</th>
                    <th>Judul Laporan</th>
                    <th>Kategori &amp; Wilayah</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengaduan as $item)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $item->kode_tiket }}</div>
                            <small class="text-muted">{{ $item->created_at->translatedFormat('d M Y') }}</small>
                        </td>
                        <td>{{ $item->judul }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $item->kategori_label }}</span>
                            <small class="d-block text-muted">{{ $item->rt?->nama_rt ?? 'Umum RW 01' }}</small>
                        </td>
                        <td>{{ $item->is_anonim ? 'Anonim' : $item->nama_pelapor }}</td>
                        <td><span class="badge bg-secondary-subtle text-secondary">{{ $item->status_label }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.pengaduan.show', $item) }}" class="btn btn-sm btn-rw-primary">Tindak Lanjut</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada laporan pengaduan warga.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $pengaduan->links() }}</div>
</div>
@endsection
