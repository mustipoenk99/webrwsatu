@extends('layouts.admin')
@section('title', 'Edit Pengurus - Panel Admin RW 01')
@section('page_title', 'Sunting Data Pengurus')
@section('content')
<div class="rw-card p-4">
    <form method="POST" action="{{ route('admin.pengurus.update', $pengurus) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.pengurus._form')
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.pengurus.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-rw-primary">Perbarui Data</button>
        </div>
    </form>
</div>
@endsection
