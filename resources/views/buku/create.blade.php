@extends('layouts.crud')

@section('title', 'Tambah Buku')

@section('content')
    <h3>Tambah Buku</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-8">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Kategori</label>
            <select name="kategori_id" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}required >{{ $k->nama_kategori }} </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Kode Buku</label>
            <input type="text" name="kode_buku" class="form-control" value="{{ old('kode_buku') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Penulis</label>
            <input type="text" name="penulis" class="form-control" value="{{ old('penulis') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Stok</label>
            <input type="number" name="stok" class="form-control" value="{{ old('stok') }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Cover Buku (Opsional)</label>
            <input type="file" name="cover" class="form-control" value="{{ old('cover') }}">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
@endsection
