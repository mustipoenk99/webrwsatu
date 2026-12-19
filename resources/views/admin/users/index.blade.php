@extends('layouts.admin')
@section('title', 'Kelola Pengguna - Panel Admin RW 01')
@section('page_title', 'Manajemen Akun Admin, Pengurus & Ketua RT')

@section('content')
<div class="rw-card p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <p class="small text-muted mb-0">Kelola hak akses multi-level (Super Admin RW, Pengurus/Bendahara, Ketua RT).</p>
        <a href="{{ route('admin.users.create') }}" class="btn btn-rw-primary btn-sm"><i class="bi bi-person-plus me-1"></i> Tambah User</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama &amp; Email</th>
                    <th>Peran (Role)</th>
                    <th>Wilayah RT</th>
                    <th>Login Terakhir</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $u)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $u->name }}</div>
                            <small class="text-muted">{{ $u->email }} {{ $u->username ? '(' . $u->username . ')' : '' }}</small>
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $u->role?->name ?? '-' }}</span></td>
                        <td>{{ $u->rt?->nama_rt ?? '-' }}</td>
                        <td>{{ optional($u->last_login_at)->translatedFormat('d M Y, H:i') ?? 'Belum pernah' }}</td>
                        <td>
                            <span class="badge {{ $u->is_active ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.users.edit', $u) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil-square"></i></a>
                            @if((int) $u->id !== (int) auth()->id())
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection
