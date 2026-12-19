@extends('layouts.admin')
@section('title', 'Edit User - Panel Admin RW 01')
@section('page_title', 'Sunting Akun: ' . $user->name)
@section('content')
<div class="rw-card p-4">
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf @method('PUT')
        @include('admin.users._form')
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light border">Batal</a>
            <button type="submit" class="btn btn-rw-primary">Perbarui Akun</button>
        </div>
    </form>
</div>
@endsection
