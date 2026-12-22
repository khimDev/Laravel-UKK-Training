<section>
    <header class="mb-4">
        <h5 class="fw-bold mb-1">Informasi Profile</h5>
        <p class="text-muted small mb-0">Perbarui nama dan alamat email akun kamu.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold">Nama</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label fw-semibold">Email</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 small">
                    <span class="text-warning-emphasis">Email kamu belum terverifikasi.</span>
                    <button form="send-verification" class="btn btn-link btn-sm p-0 align-baseline">
                        Klik di sini untuk kirim ulang email verifikasi.
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <div class="text-success fw-semibold mt-1">
                            Link verifikasi baru telah dikirim ke email kamu.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3 mt-4">
            <button type="submit" class="btn btn-lib-primary px-4">
                <i class="bi bi-check-lg me-1"></i> Simpan
            </button>

            @if (session('status') === 'profile-updated')
                <span class="text-success small fw-semibold">
                    <i class="bi bi-check-circle me-1"></i> Tersimpan!
                </span>
            @endif
        </div>
    </form>
</section>
