@extends('layouts.admin')

@section('title', 'Tambah Berita - Panel Admin RW 01')
@section('page_title', 'Tambah Berita / Agenda Baru')

@section('content')
    <div class="rw-card p-4">
        <form method="POST" action="{{ route('admin.berita.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.berita._form')

            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                <a href="{{ route('admin.berita.index') }}" class="btn btn-light border">Batal</a>
                <button type="submit" class="btn btn-rw-primary">Simpan Berita</button>
            </div>
        </form>
    </div>
@endsection
