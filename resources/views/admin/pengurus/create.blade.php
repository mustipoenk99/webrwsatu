@extends('layouts.admin')
@section('title', 'Tambah Pengurus - Panel Admin RW 01')
@section('page_title', 'Tambah Pengurus RW 01')
@section('content')
<div class="rw-card p-4">
    <form method="POST" action="{{ route('admin.pengurus.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.pengurus._form')
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.pengurus.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-rw-primary">Simpan Pengurus</button>
        </div>
    </form>
</div>
@endsection
