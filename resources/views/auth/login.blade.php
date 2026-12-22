<x-guest-layout>
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Masuk ke Akun</h4>
        <p class="text-muted small mb-0">Silakan masukkan email dan password kamu untuk melanjutkan.</p>
    </div>

    @if (session('status'))
        <div class="alert alert-success border-0 rounded-3 small mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold small">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label fw-semibold small mb-1">Password</label>
                @if (Route::has('password.request'))
                    <a class="lib-link small" href="{{ route('password.request') }}">Lupa password?</a>
                @endif
            </div>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
            <label class="form-check-label small text-muted" for="remember_me">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-lib-primary w-100 mb-3">
            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
        </button>

        @if (Route::has('register'))
            <div class="text-center small text-muted">
                Belum punya akun? <a href="{{ route('register') }}" class="lib-link">Daftar sekarang</a>
            </div>
        @endif
    </form>
</x-guest-layout>
