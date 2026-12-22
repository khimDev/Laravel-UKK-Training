@extends('layouts.crud')

@section('title', 'Tambah Buku')

@section('content')
    <div class="mx-auto" style="max-width: 760px;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('buku.index') }}" class="btn btn-light border rounded-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">Tambah Buku Baru</h3>
                <p class="text-muted small mb-0">Lengkapi informasi buku untuk ditambahkan ke katalog perpustakaan.</p>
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
            <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}" {{ old('kategori_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Buku <span class="text-danger">*</span></label>
                        <input type="text" name="kode_buku" class="form-control" placeholder="Contoh: BK-001" value="{{ old('kode_buku') }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" placeholder="Masukkan judul lengkap buku" value="{{ old('judul') }}" required>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="penulis" class="form-control" placeholder="Nama pengarang / penulis" value="{{ old('penulis') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control" min="0" placeholder="0" value="{{ old('stok') }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Cover Buku <span class="text-muted fw-normal">(Opsional, JPG/PNG maks. 2MB)</span></label>
                        <input type="file" name="cover" id="coverInput" class="form-control" accept="image/jpeg,image/png,image/jpg">
                        <div id="coverPreviewWrap" class="mt-3 d-none">
                            <div class="small text-muted mb-1">Preview Cover:</div>
                            <img id="coverPreview" src="#" alt="Preview Cover" class="rounded-3 border shadow-sm" style="height: 140px; width: 105px; object-fit: cover;">
                        </div>
                    </div>
                </div>

                <hr class="my-4 border-secondary-subtle">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('buku.index') }}" class="btn btn-light border px-4 rounded-3">Batal</a>
                    <button type="submit" class="btn btn-lib-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('coverInput')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        const wrap = document.getElementById('coverPreviewWrap');
        const img = document.getElementById('coverPreview');
        if (file) {
            img.src = URL.createObjectURL(file);
            wrap.classList.remove('d-none');
        } else {
            wrap.classList.add('d-none');
        }
    });
</script>
@endpush
