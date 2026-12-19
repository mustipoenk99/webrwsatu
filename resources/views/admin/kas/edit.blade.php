@extends('layouts.admin')
@section('title', 'Edit Transaksi Kas - Panel Admin RW 01')
@section('page_title', 'Sunting Transaksi Kas: ' . $kas->kode_transaksi)
@section('content')
<div class="rw-card p-4">
    <form method="POST" action="{{ route('admin.kas.update', $kas) }}" enctype="multipart/form-data">
        @csrf @method('PUT')
        @include('admin.kas._form')
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.kas.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-rw-primary">Perbarui Transaksi</button>
        </div>
    </form>
</div>
@endsection
