@extends('layouts.admin')
@section('title', 'Catat Kas RW - Panel Admin RW 01')
@section('page_title', 'Catat Transaksi Kas RW')
@section('content')
<div class="rw-card p-4">
    <form method="POST" action="{{ route('admin.kas.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.kas._form')
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.kas.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-rw-primary">Simpan Transaksi</button>
        </div>
    </form>
</div>
@endsection
