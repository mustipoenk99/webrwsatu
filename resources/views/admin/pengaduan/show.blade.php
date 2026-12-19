@extends('layouts.admin')
@section('title', 'Detail Pengaduan - ' . $pengaduan->kode_tiket)
@section('page_title', 'Detail Pengaduan: ' . $pengaduan->kode_tiket)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-sm btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="rw-card p-4">
            <span class="badge bg-primary-subtle text-primary mb-2">{{ $pengaduan->kategori_label }}</span>
            <h2 class="h5 fw-bold mb-2">{{ $pengaduan->judul }}</h2>
            <p class="small text-muted mb-3">
                Pelapor: <strong>{{ $pengaduan->is_anonim ? 'Anonim (Dirahasiakan)' : $pengaduan->nama_pelapor }}</strong>
                &bull; Wilayah: {{ $pengaduan->rt?->nama_rt ?? 'Umum RW 01' }}
                @if($pengaduan->lokasi_kejadian)
                    &bull; Lokasi: {{ $pengaduan->lokasi_kejadian }}
                @endif
            </p>
            <div class="p-3 bg-light rounded border mb-3" style="white-space: pre-line;">{{ $pengaduan->isi_laporan }}</div>
            @if($pengaduan->foto_bukti && file_exists(storage_path('app/public/' . $pengaduan->foto_bukti)))
                <div>
                    <strong class="small d-block mb-2">Foto Kondisi Lapangan:</strong>
                    <img src="{{ asset('storage/' . $pengaduan->foto_bukti) }}" alt="Foto Bukti Pengaduan" class="img-fluid rounded border" style="max-height: 360px;">
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        <div class="rw-card p-4">
            <h3 class="h6 fw-bold mb-3">Status &amp; Tanggapan Pengurus RW</h3>
            <p class="small text-muted mb-3">Status saat ini: <span class="badge bg-secondary-subtle text-secondary">{{ $pengaduan->status_label }}</span></p>

            @if($user->hasRole(['super_admin', 'pengurus']))
                <form method="POST" action="{{ route('admin.pengaduan.update', $pengaduan) }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Ubah Status *</label>
                        <select name="status" class="form-select" required>
                            @foreach(\App\Models\Pengaduan::STATUS_LABELS as $k => $lbl)
                                <option value="{{ $k }}" @selected($pengaduan->status === $k)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Tanggapan Pengurus</label>
                        <textarea name="tanggapan_pengurus" rows="4" class="form-control">{{ old('tanggapan_pengurus', $pengaduan->tanggapan_pengurus) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-rw-primary w-100">Simpan Tindak Lanjut</button>
                </form>
            @else
                <div class="alert alert-light border small mb-0">
                    {{ $pengaduan->tanggapan_pengurus ?? 'Belum ada tanggapan resmi dari pengurus RW.' }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
