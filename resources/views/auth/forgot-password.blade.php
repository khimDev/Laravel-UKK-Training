<x-guest-layout>
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Lupa Password</h4>
        <p class="text-muted small mb-0">Masukkan alamat email kamu, kami akan mengirimkan link untuk mengatur ulang password.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success border-0 rounded-3 small mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <label for="email" class="form-label fw-semibold small">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-lib-primary w-100 mb-3">
            <i class="bi bi-envelope me-1"></i> Kirim Link Reset Password
        </button>

        <div class="text-center small text-muted">
            Ingat password kamu? <a href="{{ route('login') }}" class="lib-link">Kembali ke Login</a>
        </div>
    </form>
</x-guest-layout>
