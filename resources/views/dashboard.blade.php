@extends('layouts.crud')

@section('title', 'Dashboard')

@section('content')
    {{-- Welcome Banner --}}
    <div class="lib-card p-4 p-md-5 mb-4 position-relative overflow-hidden" style="background: linear-gradient(135deg, #0f766e 0%, #115e59 60%, #134e4a 100%); color: #ffffff; border: none;">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-white bg-opacity-25 text-white fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-sparkles me-1"></i> Role: {{ ucfirst(Auth::user()->role ?? 'user') }}
                </span>
                <h2 class="fw-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
                <p class="mb-0 text-white-50" style="max-width: 560px;">
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        Kelola koleksi buku perpustakaan, pantau stok, dan atur data anggota siswa dengan mudah dalam satu tempat.
                    @else
                        Selamat datang di Portal Perpustakaan PustakaUKK. Jelajahi koleksi buku terbaru yang tersedia di perpustakaan.
                    @endif
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-4 mt-lg-0">
                @if (auth()->check() && auth()->user()->role === 'admin')
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="{{ route('buku.create') }}" class="btn btn-light fw-semibold px-3 py-2 rounded-3">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Buku
                        </a>
                        <a href="{{ route('siswa.create') }}" class="btn btn-outline-light fw-semibold px-3 py-2 rounded-3">
                            <i class="bi bi-person-plus me-1"></i> Tambah Siswa
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Library Stats --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="lib-card p-4 h-100 d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #f0fdfa; color: #0f766e;">
                    <i class="bi bi-journals fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Judul Buku</div>
                    <div class="fs-3 fw-bold">{{ $totalBuku }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lib-card p-4 h-100 d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #eff6ff; color: #2563eb;">
                    <i class="bi bi-layers fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Stok Tersedia</div>
                    <div class="fs-3 fw-bold">{{ $totalStok }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="lib-card p-4 h-100 d-flex align-items-center gap-3">
                <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 52px; height: 52px; background-color: #fef3c7; color: #d97706;">
                    <i class="bi bi-people fs-4"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Anggota Siswa</div>
                    <div class="fs-3 fw-bold">{{ $totalSiswa }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Books Collection --}}
    <div class="lib-card overflow-hidden">
        <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center bg-white">
            <div>
                <h5 class="fw-bold mb-0">Koleksi Buku Terbaru</h5>
                <small class="text-muted">5 buku yang terakhir ditambahkan ke perpustakaan</small>
            </div>
            @if (auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('buku.index') }}" class="btn btn-sm btn-outline-secondary rounded-3">
                    Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
                </a>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table lib-table mb-0">
                <thead>
                    <tr>
                        <th>Buku</th>
                        <th>Kode</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBukus as $buku)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if ($buku->cover)
                                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="book-cover-thumb">
                                    @else
                                        <div class="book-cover-placeholder">
                                            <i class="bi bi-book"></i>
                                        </div>
                                    @endif
                                    <div class="fw-semibold">{{ $buku->judul }}</div>
                                </div>
                            </td>
                            <td><span class="badge bg-light text-dark border font-monospace">{{ $buku->kode_buku }}</span></td>
                            <td>
                                <span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">
                                    {{ $buku->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                            </td>
                            <td class="text-muted">{{ $buku->penulis }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $buku->stok > 0 ? 'bg-primary-subtle text-primary' : 'bg-danger-subtle text-danger' }} px-3 py-2">
                                    {{ $buku->stok }} eks
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x fs-2 d-block mb-2"></i>
                                Belum ada koleksi buku yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
