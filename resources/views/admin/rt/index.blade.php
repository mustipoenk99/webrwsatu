@extends('layouts.admin')
@section('title', 'Kelola Data RT - Panel Admin RW 01')
@section('page_title', 'Manajemen Wilayah RT & Statistik Warga')

@section('content')
<div class="rw-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="small text-muted mb-0">Data jumlah KK &amp; jiwa digunakan untuk Live Counter Beranda tanpa mengekspos NIK warga.</p>
        <a href="{{ route('admin.rt.create') }}" class="btn btn-rw-primary btn-sm"><i class="bi bi-plus-lg me-1"></i> Tambah RT</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>RT</th>
                    <th>Ketua RT</th>
                    <th class="text-end">Total KK</th>
                    <th class="text-end">Total Jiwa</th>
                    <th class="text-end">UMKM</th>
                    <th class="text-end">Surat</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($daftarRt as $rt)
                    <tr>
                        <td><strong>{{ $rt->nama_rt }}</strong></td>
                        <td>
                            <div>{{ $rt->ketua_rt_nama ?? '-' }}</div>
                            <small class="text-muted">{{ $rt->ketua_rt_telepon }}</small>
                        </td>
                        <td class="text-end">{{ number_format($rt->jumlah_kk) }}</td>
                        <td class="text-end">{{ number_format($rt->jumlah_jiwa) }}</td>
                        <td class="text-end">{{ $rt->umkm_count }}</td>
                        <td class="text-end">{{ $rt->layanan_surat_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.rt.edit', $rt) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            <form action="{{ route('admin.rt.destroy', $rt) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus RT ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
