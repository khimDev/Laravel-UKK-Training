@extends('layouts.crud')

@section('title', 'Tambah Siswa')

@section('content')
<h3>Tambah Siswa</h3>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('siswa.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">NIS</label>
        <input type="text" name="nis" class="form-control" value="{{ old('nis') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" value="{{ old('nama') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan') }}">
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection
