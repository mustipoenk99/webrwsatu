@extends('layouts.admin')

@section('title', 'Tambah Usulan Musrenbang / RTB - Panel Admin RW 01')
@section('page_title', 'Entri Usulan Musrenbang & RT Berkelas')

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <a href="{{ route('admin.usulan.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Daftar Usulan
        </a>
        <a href="{{ route('admin.usulan.kamus') }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-journal-text me-1"></i> Lihat Referensi Kamus Lampiran IA &amp; II
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-xl-10">
            @include('usulan._form_steps', [
                'formAction' => route('admin.usulan.store'),
                'formMethod' => 'POST',
                'submitLabel' => 'Simpan Usulan Kegiatan',
                'cancelUrl' => route('admin.usulan.index'),
                'usulan' => null,
            ])
        </div>
    </div>
@endsection
