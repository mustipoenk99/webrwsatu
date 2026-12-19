@extends('layouts.admin')
@section('title', 'Edit UMKM - Panel Admin RW 01')
@section('page_title', 'Sunting Data UMKM Warga')
@section('content')
<div class="rw-card p-4">
    <form method="POST" action="{{ route('admin.umkm.update', $umkm) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.umkm._form')
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.umkm.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-rw-primary">Perbarui UMKM</button>
        </div>
    </form>
</div>
@endsection
