@extends('layouts.admin')

@section('title', 'Usulan Musrenbang & RT Berkelas - Panel Admin RW 01')
@section('page_title', 'Musrenbang & RT Berkelas (RTB)')

@section('content')
    {{-- Kartu Ringkasan & Tombol Export Excel Resmi --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="rw-card p-4 h-100 border-start border-4 border-primary">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <span class="badge bg-primary-subtle text-primary mb-1">Kamus Lampiran IA &bull; Form 2.3</span>
                        <h2 class="h5 fw-bold mb-0">Usulan Musrenbang</h2>
                        <small class="text-muted">Total {{ number_format($stats['count_musrenbang']) }} usulan &bull; Estimasi Rp {{ number_format($stats['biaya_musrenbang'], 0, ',', '.') }}</small>
                    </div>
                    <span class="rw-stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-building-up"></i>
                    </span>
                </div>
                <div class="mb-3">
                    @include('usulan._pagu_summary_bar', ['mode' => 'musrenbang', 'paguSummary' => $paguSummary])
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.usulan.create', ['jenis_usulan' => 'musrenbang']) }}" class="btn btn-sm btn-rw-primary">
                        <i class="bi bi-plus-lg me-1"></i> Input Musrenbang
                    </a>
                    <a href="{{ route('admin.usulan.export.excel', ['jenis_usulan' => 'musrenbang', 'rt_id' => $rtFilter ?: null, 'status' => $status ?: null]) }}" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (Form 2.3)
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="rw-card p-4 h-100 border-start border-4 border-success">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <span class="badge bg-success-subtle text-success mb-1">Kamus Lampiran II &bull; Form 1.3</span>
                        <h2 class="h5 fw-bold mb-0">Usulan RT Berkelas (RTB)</h2>
                        <small class="text-muted">Total {{ number_format($stats['count_rtb']) }} usulan &bull; Estimasi Rp {{ number_format($stats['biaya_rtb'], 0, ',', '.') }}</small>
                    </div>
                    <span class="rw-stat-icon bg-success-subtle text-success">
                        <i class="bi bi-houses"></i>
                    </span>
                </div>
                <div class="mb-3">
                    @include('usulan._pagu_summary_bar', [
                        'mode' => 'rtb',
                        'paguSummary' => $paguSummary,
                        'focusRtId' => $user->isKetuaRt() ? $user->rt_id : ($rtFilter ?: null),
                        'daftarRt' => $daftarRt,
                    ])
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('admin.usulan.create', ['jenis_usulan' => 'rtb']) }}" class="btn btn-sm btn-rw-primary">
                        <i class="bi bi-plus-lg me-1"></i> Input RT Berkelas
                    </a>
                    <a href="{{ route('admin.usulan.export.excel', ['jenis_usulan' => 'rtb', 'rt_id' => $rtFilter ?: null, 'status' => $status ?: null]) }}" class="btn btn-sm btn-success">
                        <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (Form 1.3)
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter & Pencarian --}}
    <div class="rw-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="btn-group btn-group-sm" role="group" aria-label="Filter Jenis Usulan">
                <a href="{{ route('admin.usulan.index') }}" class="btn {{ $jenis === '' ? 'btn-dark' : 'btn-outline-secondary' }}">Semua Usulan</a>
                <a href="{{ route('admin.usulan.index', ['jenis_usulan' => 'musrenbang']) }}" class="btn {{ $jenis === 'musrenbang' ? 'btn-primary' : 'btn-outline-primary' }}">Musrenbang (IA)</a>
                <a href="{{ route('admin.usulan.index', ['jenis_usulan' => 'rtb']) }}" class="btn {{ $jenis === 'rtb' ? 'btn-success' : 'btn-outline-success' }}">RT Berkelas (II)</a>
            </div>
            <a href="{{ route('admin.usulan.kamus') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-book me-1"></i> Referensi Kamus Usulan (IA &amp; II)
            </a>
        </div>

        <form method="GET" action="{{ route('admin.usulan.index') }}" class="row g-2 align-items-end">
            <input type="hidden" name="jenis_usulan" value="{{ $jenis }}">
            @if(!$user->isKetuaRt())
                <div class="col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold mb-1">Wilayah RT</label>
                    <select name="rt_id" class="form-select form-select-sm">
                        <option value="">Semua RT</option>
                        @foreach($daftarRt as $rt)
                            <option value="{{ $rt->id }}" @selected($rtFilter === $rt->id)>{{ $rt->nama_rt }}</option>
                        @endforeach
                    </select>
                </div>
            @endif
            <div class="col-sm-6 col-md-3">
                <label class="form-label small fw-semibold mb-1">Status Verifikasi</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\Usulan::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1">Cari Uraian / Permasalahan / PD</label>
                <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-rw-primary flex-grow-1">Filter</button>
                <a href="{{ route('admin.usulan.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Tabel Daftar Usulan --}}
    <div class="rw-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 70px;">Prioritas</th>
                        <th>Kode &amp; Jenis</th>
                        <th>Uraian &amp; Permasalahan</th>
                        <th>Volume &amp; Anggaran</th>
                        <th>Lokasi &amp; Sasaran</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usulans as $item)
                        <tr>
                            <td class="text-center">
                                <span class="badge bg-dark-subtle text-dark fw-bold fs-6">#{{ $item->prioritas }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $item->kode_usulan }}</div>
                                <span class="badge {{ $item->jenis_usulan === 'rtb' ? 'bg-success-subtle text-success' : 'bg-primary-subtle text-primary' }}">
                                    {{ $item->jenis_usulan === 'rtb' ? 'RT Berkelas (II)' : 'Musrenbang (IA)' }}
                                </span>
                                <div class="text-muted mt-1">{{ $item->rt?->nama_rt ?? 'RW 01' }}</div>
                            </td>
                            <td style="min-width: 240px;">
                                <div class="fw-semibold text-dark">{{ $item->excel_uraian }}</div>
                                <div class="text-muted">{{ Str::limit($item->permasalahan, 100) }}</div>
                                <small class="text-primary d-block mt-1">
                                    <i class="bi bi-building me-1"></i>{{ $item->perangkat_daerah }}
                                </small>
                            </td>
                            <td class="text-nowrap">
                                <div class="fw-semibold">{{ number_format((float) $item->volume, 2, ',', '.') }} {{ $item->satuan }}</div>
                                <small class="text-muted">@ Rp {{ number_format((float) $item->harga_satuan, 0, ',', '.') }}</small>
                                <div class="fw-bold text-success mt-1">
                                    Rp {{ number_format((float) $item->subtotal_biaya, 0, ',', '.') }}
                                </div>
                            </td>
                            <td style="min-width: 190px;">
                                <div class="fw-semibold">{{ $item->alamat_lokasi }}</div>
                                <small class="text-muted">Sasaran: {{ $item->kelompok_sasaran }}</small>
                                @if($item->lampiran_foto)
                                    <div>
                                        <a href="{{ \App\Services\SettingService::resolvePublicImageUrl($item->lampiran_foto) }}" target="_blank" rel="noopener noreferrer" class="small">
                                            <i class="bi bi-paperclip"></i> Lampiran
                                        </a>
                                    </div>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span>
                                @if($user->hasRole(['super_admin', 'pengurus']))
                                    <form method="POST" action="{{ route('admin.usulan.update_status', $item) }}" class="mt-2 d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm py-0" style="font-size: 0.75rem; min-width: 130px;">
                                            @foreach(\App\Models\Usulan::STATUS_LABELS as $sKey => $sLabel)
                                                <option value="{{ $sKey }}" @selected($item->status === $sKey)>{{ $sLabel }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-outline-primary py-0 px-2" title="Simpan Status">OK</button>
                                    </form>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                @can('update', $item)
                                    <a href="{{ route('admin.usulan.edit', $item) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                @endcan
                                @can('delete', $item)
                                    <form method="POST" action="{{ route('admin.usulan.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus usulan {{ $item->kode_usulan }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                Belum ada usulan kegiatan tercatat. Klik <strong>Input Musrenbang</strong> atau <strong>Input RT Berkelas</strong> untuk menambahkan.
                            </td>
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
@endsection
