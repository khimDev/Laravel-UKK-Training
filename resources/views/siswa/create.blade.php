@extends('layouts.crud')

@section('title', 'Tambah Siswa')

@section('content')
    <div class="mx-auto" style="max-width: 680px;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('siswa.index') }}" class="btn btn-light border rounded-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">Tambah Siswa Baru</h3>
                <p class="text-muted small mb-0">Daftarkan data siswa baru ke sistem perpustakaan.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Periksa kembali inputan kamu:</div>
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="lib-card p-4 p-md-5">
            <form action="{{ route('siswa.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold">NIS <span class="text-danger">*</span></label>
                        <input type="text" name="nis" class="form-control" placeholder="Masukkan Nomor Induk Siswa" value="{{ old('nis') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap siswa" value="{{ old('nama') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Jurusan <span class="text-danger">*</span></label>
                        <input type="text" name="jurusan" class="form-control" placeholder="Contoh: Rekayasa Perangkat Lunak" value="{{ old('jurusan') }}" required>
                    </div>
                </div>

                <hr class="my-4 border-secondary-subtle">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('siswa.index') }}" class="btn btn-light border px-4 rounded-3">Batal</a>
                    <button type="submit" class="btn btn-lib-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Siswa
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
