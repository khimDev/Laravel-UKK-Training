@extends('layouts.crud')

@section('title', 'Daftar Buku')

@section('content')

@if (session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="container mt-4">
    <h1>Daftar Buku</h1>
    <a href="{{ route('buku.create') }}" class="btn btn-primary mb-3">Tambah Buku</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Cover</th>
                <th>Kode Buku</th>
                <th>Kategori</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bukus as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    @if ($item->cover)
                        <img src="{{ asset('storage/' . $item->cover) }}" alt="Cover Buku" width="60" class="rounded">
                    @else
                        <span class="text-muted">Tidak ada cover</span>
                    @endif
                </td>
                <td>{{ $item->kode_buku }}</td>
                <td>{{ $item->kategori->nama_kategori ?? 'Tidak ada kategori' }}</td>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->penulis }}</td>
                <td>{{ $item->stok }}</td>
                <td>
                    <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('buku.destroy', $item->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada data buku.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

