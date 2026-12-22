@extends('layouts.admin')

@section('title', 'Ubah Usulan ' . $usulan->kode_usulan . ' - Panel Admin RW 01')
@section('page_title', 'Ubah Usulan: ' . $usulan->kode_usulan)

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('admin.usulan.index', ['jenis_usulan' => $usulan->jenis_usulan]) }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <span class="badge {{ $usulan->status_badge_class }} px-3 py-2">{{ $usulan->status_label }}</span>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-10">
            @include('usulan._form_steps', [
                'formAction' => route('admin.usulan.update', $usulan),
                'formMethod' => 'PUT',
                'submitLabel' => 'Simpan Perubahan Usulan',
                'cancelUrl' => route('admin.usulan.index', ['jenis_usulan' => $usulan->jenis_usulan]),
                'usulan' => $usulan,
            ])
        </div>
    </div>
@endsection
