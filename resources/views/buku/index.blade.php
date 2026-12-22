@extends('layouts.crud')

@section('title', 'Daftar Buku')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Koleksi Buku</h3>
            <p class="text-muted mb-0 small">Kelola katalog buku perpustakaan, kategori, stok, dan sampul buku.</p>
        </div>
        <a href="{{ route('buku.create') }}" class="btn btn-lib-primary">
            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('buku.index') }}" method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   class="form-control"
                   placeholder="Cari judul, kode buku, atau penulis..."
            >
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-lib-primary">Cari</button>
            @if (request('q'))
                <a href="{{ route('buku.index') }}" class="btn btn-dark ms-1">Reset</a>
            @endif
        </div>
    </form>

    <div class="lib-card overflow-hidden">
        <div class="table-responsive">
            <table class="table lib-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 56px;">No</th>
                        <th>Buku</th>
                        <th>Kode Buku</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bukus as $item)
                        <tr>
                            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($item->cover)
                                        <img src="{{ asset('storage/' . $item->cover) }}" alt="Cover {{ $item->judul }}" class="book-cover-thumb">
                                    @else
                                        <div class="book-cover-placeholder" title="Tidak ada cover">
                                            <i class="bi bi-book"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="fw-semibold text-dark">{{ $item->judul }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace px-2 py-1">{{ $item->kode_buku }}</span>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                    {{ $item->kategori->nama_kategori ?? 'Tidak ada kategori' }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $item->penulis }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $item->stok > 0 ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }} px-3 py-2">
                                    {{ $item->stok }} eks
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('buku.edit', $item->id) }}" class="btn btn-sm btn-outline-secondary rounded-3 me-1" title="Edit Buku">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('buku.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Buku">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x fs-1 d-block mb-2 opacity-50"></i>
                                <div class="fw-semibold">Belum ada data buku</div>
                                <small>Klik tombol "Tambah Buku" untuk mulai mengisi katalog perpustakaan.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
