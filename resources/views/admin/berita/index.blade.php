@extends('layouts.admin')

@section('title', 'Kelola Berita & Agenda - Panel Admin RW 01')
@section('page_title', 'Manajemen Berita & Agenda')

@section('content')
    <div class="rw-card p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <form method="GET" action="{{ route('admin.berita.index') }}" class="d-flex flex-wrap gap-2">
                <select name="kategori" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua Kategori</option>
                    @foreach(\App\Models\Berita::KATEGORI_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected($kategori === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Berita::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <input type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari judul berita..." style="width: 210px;">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Filter</button>
            </form>

            <a href="{{ route('admin.berita.create') }}" class="btn btn-rw-primary btn-sm">
                <i class="bi bi-plus-lg me-1"></i> Tambah Berita / Agenda
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul &amp; Penulis</th>
                        <th>Kategori</th>
                        <th>Jadwal Kegiatan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($berita as $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="rounded-2 object-fit-cover flex-shrink-0" width="56" height="42">
                                    <div>
                                        <div class="fw-bold text-dark">
                                            {{ $item->judul }}
                                            @if($item->is_pinned)
                                                <span class="badge bg-warning text-dark ms-1">Pinned</span>
                                            @endif
                                        </div>
                                        <small class="text-muted">Oleh: {{ $item->author?->name ?? '-' }} &bull; {{ optional($item->published_at ?? $item->created_at)->translatedFormat('d M Y') }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border">{{ $item->kategori_label }}</span></td>
                            <td>
                                @if($item->tanggal_kegiatan)
                                    <div>{{ $item->tanggal_kegiatan->translatedFormat('d M Y, H:i') }}</div>
                                    <small class="text-muted">{{ $item->lokasi_kegiatan }}</small>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td><span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('public.berita.show', $item->slug) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary" title="Lihat di Portal">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.berita.edit', $item) }}" class="btn btn-sm btn-outline-primary" title="Sunting">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('admin.berita.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data berita atau agenda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $berita->links() }}</div>
    </div>
@endsection
