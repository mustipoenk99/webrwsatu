@extends('layouts.admin')

@section('title', 'Detail Pengajuan Surat - ' . $surat->kode_tracking)
@section('page_title', 'Detail Pengajuan: ' . $surat->kode_tracking)

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('admin.surat.index') }}" class="btn btn-sm btn-light border">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Surat
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.surat.cetak', ['surat' => $surat, 'preview' => 1]) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-printer me-1"></i> Pratinjau Cetak
            </a>
            <a href="{{ route('admin.surat.cetak', $surat) }}" class="btn btn-sm btn-danger">
                <i class="bi bi-file-earmark-pdf me-1"></i> Cetak / Unduh PDF
            </a>
        </div>
    </div>

    <div class="row g-4">
        {{-- Informasi Pemohon --}}
        <div class="col-lg-7">
            <div class="rw-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                    <div>
                        <span class="badge {{ $surat->status_badge_class }} mb-2">{{ $surat->status_label }}</span>
                        <h2 class="h5 fw-bold mb-0">{{ $surat->jenis_surat_label }}</h2>
                        <small class="text-muted">Diajukan pada {{ $surat->created_at->translatedFormat('d F Y, H:i') }} WIB</small>
                    </div>
                    <span class="badge bg-light text-dark border fs-6">{{ $surat->rt?->nama_rt }}</span>
                </div>

                <dl class="row small mb-0">
                    <dt class="col-sm-4 text-muted">Nama Pemohon</dt>
                    <dd class="col-sm-8 fw-semibold">{{ $surat->nama_pemohon }}</dd>

                    <dt class="col-sm-4 text-muted">NIK Pemohon</dt>
                    <dd class="col-sm-8 font-monospace">{{ $surat->nik_plain }}</dd>

                    <dt class="col-sm-4 text-muted">No. WhatsApp / HP</dt>
                    <dd class="col-sm-8">{{ $surat->telepon_pemohon }}</dd>

                    <dt class="col-sm-4 text-muted">Alamat</dt>
                    <dd class="col-sm-8">{{ $surat->alamat_pemohon }}</dd>

                    <dt class="col-sm-4 text-muted">Keperluan</dt>
                    <dd class="col-sm-8">{{ $surat->keperluan }}</dd>

                    @if(!empty($surat->data_tambahan))
                        <dt class="col-sm-4 text-muted">Rincian Tambahan</dt>
                        <dd class="col-sm-8">
                            <div class="bg-light rounded p-2 border">
                                @foreach($surat->data_tambahan as $k => $v)
                                    <div><strong class="text-capitalize">{{ str_replace('_', ' ', $k) }}:</strong> {{ $v }}</div>
                                @endforeach
                            </div>
                        </dd>
                    @endif

                    <dt class="col-sm-4 text-muted">Nomor Surat RW</dt>
                    <dd class="col-sm-8 fw-bold">{{ $surat->nomor_surat ?? 'Belum diterbitkan' }}</dd>

                    <dt class="col-sm-4 text-muted">Dokumen Pendukung</dt>
                    <dd class="col-sm-8">
                        @if($surat->dokumen_pendukung)
                            <a href="{{ route('admin.surat.dokumen', $surat) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-download me-1"></i> Unduh Lampiran KTP/KK (Privat)
                            </a>
                        @else
                            <span class="text-muted">Tidak ada lampiran</span>
                        @endif
                    </dd>
                </dl>
            </div>
        </div>

        {{-- Panel Verifikasi RT & Proses RW --}}
        <div class="col-lg-5 d-grid gap-4">
            {{-- Form Verifikasi Ketua RT --}}
            @can('verifyRt', $surat)
                <div class="rw-card p-4 border-top border-4 border-warning">
                    <h3 class="h6 fw-bold mb-2">Verifikasi Ketua RT</h3>
                    <p class="small text-muted">Pastikan pemohon berdomisili di {{ $surat->rt?->nama_rt }} sebelum menyetujui.</p>

                    <form method="POST" action="{{ route('admin.surat.verify_rt', $surat) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="stage" value="rt">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Catatan Verifikasi / Alasan Penolakan</label>
                            <textarea name="catatan_verifikasi" rows="3" class="form-control @error('catatan_verifikasi') is-invalid @enderror" placeholder="Catatan untuk pengurus RW atau pemohon...">{{ old('catatan_verifikasi') }}</textarea>
                            @error('catatan_verifikasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="aksi" value="setujui" class="btn btn-success flex-grow-1 fw-semibold">
                                <i class="bi bi-check-lg me-1"></i> Setujui RT
                            </button>
                            <button type="submit" name="aksi" value="tolak" class="btn btn-outline-danger fw-semibold" onclick="return confirm('Tolak pengajuan surat ini?');">
                                <i class="bi bi-x-lg me-1"></i> Tolak
                            </button>
                        </div>
                    </form>
                </div>
            @endcan

            {{-- Form Proses Pengurus RW --}}
            @can('processRw', $surat)
                <div class="rw-card p-4 border-top border-4 border-success">
                    <h3 class="h6 fw-bold mb-2">Tindak Lanjut Pengurus RW 01</h3>
                    <form method="POST" action="{{ route('admin.surat.process_rw', $surat) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="stage" value="rw">

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Status Surat *</label>
                            <select name="status" class="form-select" required>
                                <option value="diproses_rw" @selected($surat->status === 'diproses_rw')>Sedang Diproses Pengurus RW</option>
                                <option value="selesai" @selected($surat->status === 'selesai')>Selesai / Siap Diambil</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nomor Surat Resmi RW</label>
                            <input type="text" name="nomor_surat" value="{{ old('nomor_surat', $surat->nomor_surat) }}" class="form-control @error('nomor_surat') is-invalid @enderror" placeholder="Contoh: 015/SRT/RW01/XII/2026">
                            @error('nomor_surat') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Unggah Scan Surat Hasil (PDF, Opsional)</label>
                            <input type="file" name="file_surat_hasil" class="form-control" accept=".pdf">
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Catatan untuk Pemohon</label>
                            <textarea name="catatan_verifikasi" rows="2" class="form-control">{{ old('catatan_verifikasi', $surat->catatan_verifikasi) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-rw-primary w-100 fw-semibold">Simpan Proses Surat RW</button>
                    </form>
                </div>
            @endcan

            {{-- Riwayat Verifikasi --}}
            <div class="rw-card p-4">
                <h3 class="h6 fw-bold mb-3">Riwayat Verifikasi</h3>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li>
                        <strong>Verifikasi RT:</strong>
                        {{ $surat->verifiedRtBy?->name ?? 'Belum diverifikasi' }}
                        @if($surat->verified_rt_at)
                            <span class="text-muted">({{ $surat->verified_rt_at->translatedFormat('d M Y, H:i') }})</span>
                        @endif
                    </li>
                    <li>
                        <strong>Proses RW:</strong>
                        {{ $surat->processedRwBy?->name ?? 'Belum diproses RW' }}
                        @if($surat->completed_at)
                            <span class="text-muted">(Selesai {{ $surat->completed_at->translatedFormat('d M Y, H:i') }})</span>
                        @endif
                    </li>
                    @if($surat->catatan_verifikasi)
                        <li class="bg-light p-2 rounded border">
                            <strong>Catatan:</strong> {{ $surat->catatan_verifikasi }}
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
@endsection
