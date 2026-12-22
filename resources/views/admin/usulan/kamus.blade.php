@extends('layouts.admin')

@section('title', 'Referensi Kamus Usulan - Panel Admin RW 01')
@section('page_title', 'Referensi Kamus Usulan (Lampiran IA & II)')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('admin.usulan.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Usulan
        </a>
        <a href="{{ route('admin.usulan.create', ['jenis_usulan' => $jenis]) }}" class="btn btn-sm btn-rw-primary">
            <i class="bi bi-plus-lg me-1"></i> Buat Usulan Baru
        </a>
    </div>

    <div class="rw-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap gap-2 mb-3">
            <a href="{{ route('admin.usulan.kamus', ['jenis_usulan' => 'musrenbang']) }}" class="btn btn-sm {{ $jenis === 'musrenbang' ? 'btn-primary' : 'btn-outline-primary' }}">
                Lampiran IA: Kamus Musrenbang ({{ $counts['musrenbang'] }} Item)
            </a>
            <a href="{{ route('admin.usulan.kamus', ['jenis_usulan' => 'rtb']) }}" class="btn btn-sm {{ $jenis === 'rtb' ? 'btn-success' : 'btn-outline-success' }}">
                Lampiran II: Kamus RT Berkelas ({{ $counts['rtb'] }} Item)
            </a>
        </div>

        <form method="GET" action="{{ route('admin.usulan.kamus') }}" class="row g-2 align-items-end">
            <input type="hidden" name="jenis_usulan" value="{{ $jenis }}">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Perangkat Daerah Pengampu</label>
                <select name="perangkat_daerah" class="form-select form-select-sm">
                    <option value="">Semua Perangkat Daerah</option>
                    @foreach($pdOptions as $pd)
                        <option value="{{ $pd }}" @selected($pdFilter === $pd)>{{ $pd }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Cari Uraian / Sub Kegiatan / Ketentuan</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Contoh: paving, drainase, CCTV, posyandu...">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-rw-primary flex-grow-1">Cari</button>
                <a href="{{ route('admin.usulan.kamus', ['jenis_usulan' => $jenis]) }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>

    <div class="rw-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tema &amp; Sub Kegiatan</th>
                        <th>Uraian &amp; Ketentuan Teknis</th>
                        <th>Satuan</th>
                        <th class="text-end">Harga Satuan</th>
                        <th>Perangkat Daerah</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kamusList as $k)
                        <tr>
                            <td class="fw-bold text-center">{{ $k->no_urut }}</td>
                            <td style="min-width: 200px;">
                                <span class="badge bg-light text-dark border mb-1">Tema {{ $k->tema_no }}</span>
                                <div class="fw-semibold">{{ $k->sub_kegiatan }}</div>
                                <small class="text-muted">{{ $k->kode_sub_kegiatan }}</small>
                            </td>
                            <td style="min-width: 290px;">
                                <div class="fw-bold text-dark">{{ $k->uraian }}</div>
                                <div class="text-muted mt-1" style="white-space: pre-line;">{{ Str::limit($k->definisi_ketentuan, 240) }}</div>
                            </td>
                            <td>{{ $k->satuan }}</td>
                            <td class="text-end text-nowrap fw-semibold">Rp {{ number_format((float) $k->harga_satuan, 0, ',', '.') }}</td>
                            <td>{{ $k->perangkat_daerah }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">Tidak ada item kamus sesuai pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($kamusList->hasPages())
            <div class="mt-3 pt-3 border-top">
                {{ $kamusList->links() }}
            </div>
        @endif
    </div>
@endsection
