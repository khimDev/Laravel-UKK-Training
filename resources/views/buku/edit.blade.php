@extends('layouts.crud')

@section('title', 'Edit Buku')

@section('content')
    <div class="mx-auto" style="max-width: 760px;">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('buku.index') }}" class="btn btn-light border rounded-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h3 class="fw-bold mb-0">Edit Buku</h3>
                <p class="text-muted small mb-0">Perbarui informasi buku <strong>{{ $buku->judul }}</strong>.</p>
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
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}" {{ old('kategori_id', $buku->kategori_id) == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Buku <span class="text-danger">*</span></label>
                        <input type="text" name="kode_buku" class="form-control" value="{{ old('kode_buku', $buku->kode_buku) }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul" class="form-control" value="{{ old('judul', $buku->judul) }}" required>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Penulis <span class="text-danger">*</span></label>
                        <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $buku->penulis) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                        <input type="number" name="stok" class="form-control" min="0" value="{{ old('stok', $buku->stok) }}" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Cover Buku <span class="text-muted fw-normal">(Biarkan kosong jika tidak ingin mengganti)</span></label>
                        <div class="d-flex align-items-start gap-3 flex-wrap mb-2">
                            @if ($buku->cover)
                                <div>
                                    <div class="small text-muted mb-1">Cover Saat Ini:</div>
                                    <img id="coverPreview" src="{{ asset('storage/' . $buku->cover) }}" alt="Cover Buku" class="rounded-3 border shadow-sm" style="height: 140px; width: 105px; object-fit: cover;">
                                </div>
                            @else
                                <div id="coverPreviewWrap" class="d-none">
                                    <div class="small text-muted mb-1">Preview Cover Baru:</div>
                                    <img id="coverPreview" src="#" alt="Preview Cover" class="rounded-3 border shadow-sm" style="height: 140px; width: 105px; object-fit: cover;">
                                </div>
                            @endif
                        </div>
                        <input type="file" name="cover" id="coverInput" class="form-control" accept="image/jpeg,image/png,image/jpg">
                    </div>
                </div>

                <hr class="my-4 border-secondary-subtle">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('buku.index') }}" class="btn btn-light border px-4 rounded-3">Batal</a>
                    <button type="submit" class="btn btn-lib-primary px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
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
        if (file && img) {
            img.src = URL.createObjectURL(file);
            if (wrap) wrap.classList.remove('d-none');
        }
    });
</script>
@endpush
