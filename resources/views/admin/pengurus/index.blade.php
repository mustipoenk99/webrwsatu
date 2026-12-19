@extends('layouts.admin')
@section('title', 'Kelola Pengurus RW - Panel Admin RW 01')
@section('page_title', 'Struktur Pengurus RW 01')

@section('content')
<div class="rw-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <form method="GET" action="{{ route('admin.pengurus.index') }}" class="d-flex gap-2">
            <select name="tingkatan" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Tingkatan</option>
                @foreach(\App\Models\Pengurus::TINGKATAN_LABELS as $k => $lbl)
                    <option value="{{ $k }}" @selected($tingkatan === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button class="btn btn-outline-secondary btn-sm">Filter</button>
        </form>
        <a href="{{ route('admin.pengurus.create') }}" class="btn btn-rw-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengurus
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Urutan</th>
                    <th>Nama &amp; Jabatan</th>
                    <th>Tingkatan</th>
                    <th>Periode</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengurus as $item)
                    <tr>
                        <td><span class="badge bg-light text-dark border">#{{ $item->urutan }}</span></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" width="40" height="40" class="rounded-circle object-fit-cover border flex-shrink-0">
                                <div>
                                    <div class="fw-bold">{{ $item->nama }}</div>
                                    <small class="text-muted">{{ $item->jabatan }} {{ $item->rt ? '• ' . $item->rt->nama_rt : '' }}</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $item->tingkatan_label }}</span></td>
                        <td>{{ $item->periode }}</td>
                        <td>
                            <span class="badge {{ $item->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.pengurus.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.pengurus.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pengurus ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pengurus.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $pengurus->links() }}</div>
</div>
@endsection
