<x-guest-layout>
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Konfirmasi Password</h4>
        <p class="text-muted small mb-0">Ini adalah area aman. Masukkan password kamu sebelum melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <div class="mb-4">
            <label for="password" class="form-label fw-semibold small">Password</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-lib-primary w-100">
            <i class="bi bi-shield-check me-1"></i> Konfirmasi
        </button>
    </form>
</x-guest-layout>
