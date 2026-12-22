<section>
    <header class="mb-4">
        <h5 class="fw-bold mb-1">Ubah Password</h5>
        <p class="text-muted small mb-0">Pastikan akun kamu menggunakan password yang panjang dan aman.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="mb-3">
            <label for="update_password_current_password" class="form-label fw-semibold">Password Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-control {{ $errors->updatePassword->has('current_password') ? 'is-invalid' : '' }}" autocomplete="current-password">
            @foreach ($errors->updatePassword->get('current_password') as $message)
                <div class="invalid-feedback">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label for="update_password_password" class="form-label fw-semibold">Password Baru</label>
            <input id="update_password_password" name="password" type="password" class="form-control {{ $errors->updatePassword->has('password') ? 'is-invalid' : '' }}" autocomplete="new-password">
            @foreach ($errors->updatePassword->get('password') as $message)
                <div class="invalid-feedback">{{ $message }}</div>
            @endforeach
        </div>

        <div class="mb-3">
            <label for="update_password_password_confirmation" class="form-label fw-semibold">Konfirmasi Password Baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control {{ $errors->updatePassword->has('password_confirmation') ? 'is-invalid' : '' }}" autocomplete="new-password">
            @foreach ($errors->updatePassword->get('password_confirmation') as $message)
                <div class="invalid-feedback">{{ $message }}</div>
            @endforeach
        </div>

        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-lib-primary px-4">
                <i class="bi bi-key me-1"></i> Update Password
            </button>

            @if (session('status') === 'password-updated')
                <span class="text-success small fw-semibold">
                    <i class="bi bi-check-circle me-1"></i> Password diperbarui!
                </span>
            @endif
        </div>
    </form>
</section>
