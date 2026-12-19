@extends('layouts.admin')
@section('title', 'Unggah Foto Galeri - Panel Admin RW 01')
@section('page_title', 'Unggah Foto Kegiatan Baru')
@section('content')
<div class="rw-card p-4">
    <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.galeri._form')
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-rw-primary">Simpan Foto</button>
        </div>
    </form>
</div>
@endsection
