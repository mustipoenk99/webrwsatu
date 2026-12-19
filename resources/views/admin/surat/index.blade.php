@extends('layouts.admin')

@section('title', 'Pengajuan Surat Warga - Panel Admin RW 01')
@section('page_title', 'Kelola Pengajuan Surat Warga')

@section('content')
    <div class="rw-card p-4">
        @if($user->isKetuaRt() && $user->rt)
            <div class="alert alert-info small mb-3">
                <i class="bi bi-info-circle-fill me-1"></i>
                Menampilkan pengajuan surat khusus warga <strong>{{ $user->rt->nama_rt }}</strong> untuk proses verifikasi tingkat RT.
            </div>
        @endif

        <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4">
            <form method="GET" action="{{ route('admin.surat.index') }}" class="d-flex flex-wrap gap-2">
                @if(!$user->isKetuaRt())
                    <select name="rt_id" class="form-select form-select-sm" style="width: auto;">
                        <option value="">Semua RT</option>
                        @foreach($daftarRt as $rt)
                            <option value="{{ $rt->id }}" @selected($rtFilter === $rt->id)>{{ $rt->nama_rt }}</option>
                        @endforeach
                    </select>
                @endif

                <select name="jenis_surat" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua Jenis Surat</option>
                    @foreach(\App\Models\LayananSurat::JENIS_LABELS as $k => $lbl)
                        <option value="{{ $k }}" @selected($jenis === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>

                <select name="status" class="form-select form-select-sm" style="width: auto;">
                    <option value="">Semua Status</option>
                    @foreach(\App\Models\LayananSurat::STATUS_LABELS as $k => $lbl)
                        <option value="{{ $k }}" @selected($status === $k)>{{ $lbl }}</option>
                    @endforeach
                </select>

                <input type="search" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari kode / pemohon..." style="width: 195px;">
                <button type="submit" class="btn btn-outline-secondary btn-sm">Filter</button>
            </form>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.surat.export.excel', request()->query()) }}" class="btn btn-outline-success btn-sm">
                    <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel (CSV)
                </a>
                <a href="{{ route('admin.surat.export.pdf', request()->query()) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-file-earmark-pdf me-1"></i> Ekspor PDF
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Tracking &amp; Tgl</th>
                        <th>Pemohon</th>
                        <th>RT</th>
                        <th>Jenis Surat</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suratList as $surat)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $surat->kode_tracking }}</div>
                                <small class="text-muted">{{ $surat->created_at->translatedFormat('d M Y, H:i') }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $surat->nama_pemohon }}</div>
                                <small class="text-muted">NIK: {{ $surat->masked_nik }}</small>
                            </td>
                            <td>{{ $surat->rt?->nama_rt ?? '-' }}</td>
                            <td>{{ $surat->jenis_surat_label }}</td>
                            <td><span class="badge {{ $surat->status_badge_class }}">{{ $surat->status_label }}</span></td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.surat.cetak', $surat) }}" class="btn btn-sm btn-outline-danger" title="Cetak PDF Surat">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                </a>
                                <a href="{{ route('admin.surat.show', $surat) }}" class="btn btn-sm btn-rw-primary">
                                    Periksa &amp; Proses
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan surat warga.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">{{ $suratList->links() }}</div>
    </div>
@endsection
