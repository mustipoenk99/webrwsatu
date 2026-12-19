@extends('layouts.admin')
@section('title', 'Kelola UMKM Warga - Panel Admin RW 01')
@section('page_title', 'Manajemen Potensi & UMKM Warga')

@section('content')
<div class="rw-card p-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <form method="GET" action="{{ route('admin.umkm.index') }}" class="d-flex flex-wrap gap-2">
            <select name="kategori" class="form-select form-select-sm" style="width: auto;">
                <option value="">Semua Kategori</option>
                @foreach(\App\Models\Umkm::KATEGORI_LABELS as $k => $lbl)
                    <option value="{{ $k }}" @selected($kategori === $k)>{{ $lbl }}</option>
                @endforeach
            </select>
            <input type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari nama usaha..." style="width: 200px;">
            <button class="btn btn-outline-secondary btn-sm">Filter</button>
        </form>
        <a href="{{ route('admin.umkm.create') }}" class="btn btn-rw-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah UMKM Warga
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Usaha &amp; Pemilik</th>
                    <th>Kategori &amp; RT</th>
                    <th>Jam Operasional</th>
                    <th>WhatsApp</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($umkm as $item)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $item->nama_usaha }}</div>
                            <small class="text-muted">{{ $item->nama_pemilik }}</small>
                        </td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary">{{ $item->kategori_label }}</span>
                            <small class="d-block text-muted">{{ $item->rt?->nama_rt ?? 'RW 01' }}</small>
                        </td>
                        <td>{{ $item->jam_operasional ?? '-' }}</td>
                        <td><a href="{{ $item->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="text-success text-decoration-none fw-semibold"><i class="bi bi-whatsapp"></i> {{ $item->whatsapp }}</a></td>
                        <td>
                            <span class="badge {{ $item->is_active ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.umkm.edit', $item) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.umkm.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus UMKM ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data UMKM warga.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $umkm->links() }}</div>
</div>
@endsection
