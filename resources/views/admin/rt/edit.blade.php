@extends('layouts.admin')
@section('title', 'Edit RT - Panel Admin RW 01')
@section('page_title', 'Sunting Data ' . $rt->nama_rt)
@section('content')
<div class="rw-card p-4">
    <form method="POST" action="{{ route('admin.rt.update', $rt) }}">
        @csrf @method('PUT')
        @include('admin.rt._form')
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.rt.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-rw-primary">Perbarui RT</button>
        </div>
    </form>
</div>
@endsection
