<x-guest-layout>
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Verifikasi Email</h4>
        <p class="text-muted small mb-0">Terima kasih sudah mendaftar! Klik link verifikasi yang kami kirim ke email kamu untuk melanjutkan.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success border-0 rounded-3 small mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>Link verifikasi baru telah dikirim ke alamat email kamu.
        </div>
    @endif

    <div class="d-flex flex-column gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-lib-primary w-100">
                <i class="bi bi-envelope-check me-1"></i> Kirim Ulang Email Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light border w-100 rounded-3">
                <i class="bi bi-box-arrow-right me-1"></i> Logout
            </button>
        </form>
    </div>
</x-guest-layout>
