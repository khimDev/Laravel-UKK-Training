@extends('layouts.crud')

@section('title', 'Data Siswa')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Data Anggota Siswa</h3>
            <p class="text-muted mb-0 small">Daftar siswa yang terdaftar sebagai anggota perpustakaan.</p>
        </div>
        <a href="{{ route('siswa.create') }}" class="btn btn-lib-primary">
            <i class="bi bi-person-plus me-1"></i> Tambah Siswa
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="lib-card overflow-hidden">
        <div class="table-responsive">
            <table class="table lib-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 56px;">No</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Jurusan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswas as $s)
                        <tr>
                            <td class="text-muted fw-semibold">{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge bg-light text-dark border font-monospace px-2 py-1">{{ $s->nis }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 34px; height: 34px; background-color: #f0fdfa; color: #0f766e; font-size: 0.85rem;">
                                        {{ strtoupper(substr($s->nama, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold text-dark">{{ $s->nama }}</span>
                                </div>
                            </td>
                            <td>
                                <span class="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2">
                                    {{ $s->jurusan }}
                                </span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-sm btn-outline-secondary rounded-3 me-1">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin mau hapus data siswa ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-3">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-people fs-1 d-block mb-2 opacity-50"></i>
                                <div class="fw-semibold">Belum ada data siswa</div>
                                <small>Klik tombol "Tambah Siswa" untuk mendaftarkan anggota baru.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
