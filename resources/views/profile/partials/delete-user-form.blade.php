<section>
    <header class="mb-3">
        <h5 class="fw-bold text-danger mb-1">Hapus Akun</h5>
        <p class="text-muted small mb-0">
            Setelah akun dihapus, seluruh data dan resource terkait akan dihapus permanen. Pastikan kamu sudah mencadangkan data penting sebelum melanjutkan.
        </p>
    </header>

    <button type="button" class="btn btn-outline-danger rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
        <i class="bi bi-trash me-1"></i> Hapus Akun
    </button>

    <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-labelledby="confirmUserDeletionLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0 shadow">
                <form method="post" action="{{ route('profile.destroy') }}">
                    @csrf
                    @method('delete')

                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold" id="confirmUserDeletionLabel">Yakin ingin menghapus akun?</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <p class="text-muted small">
                            Akun yang dihapus tidak dapat dikembalikan. Masukkan password kamu untuk mengonfirmasi penghapusan akun secara permanen.
                        </p>

                        <div class="mt-3">
                            <label for="delete_account_password" class="form-label fw-semibold small">Password</label>
                            <input id="delete_account_password" name="password" type="password" class="form-control {{ $errors->userDeletion->has('password') ? 'is-invalid' : '' }}" placeholder="Masukkan password kamu">
                            @foreach ($errors->userDeletion->get('password') as $message)
                                <div class="invalid-feedback">{{ $message }}</div>
                            @endforeach
                        </div>
                    </div>

                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light border rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger rounded-3 fw-semibold">Ya, Hapus Akun</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@if ($errors->userDeletion->isNotEmpty())
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('confirmUserDeletionModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                new bootstrap.Modal(modalEl).show();
            }
        });
    </script>
    @endpush
@endif
