<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PustakaUKK — Sistem Manajemen Perpustakaan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --lib-bg: #f8fafc;
            --lib-surface: #ffffff;
            --lib-border: #e2e8f0;
            --lib-text: #0f172a;
            --lib-muted: #64748b;
            --lib-primary: #0f766e;
            --lib-primary-hover: #0d625b;
            --lib-primary-soft: #f0fdfa;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--lib-bg);
            color: var(--lib-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .lib-navbar {
            background-color: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--lib-border);
        }

        .lib-brand {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--lib-text);
            letter-spacing: -0.02em;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        .lib-brand-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .btn-lib-primary {
            background-color: var(--lib-primary);
            border-color: var(--lib-primary);
            color: #ffffff;
            font-weight: 600;
            border-radius: 9px;
            padding: 0.55rem 1.2rem;
        }

        .btn-lib-primary:hover,
        .btn-lib-primary:focus {
            background-color: var(--lib-primary-hover);
            border-color: var(--lib-primary-hover);
            color: #ffffff;
        }

        .lib-card {
            background-color: var(--lib-surface);
            border: 1px solid var(--lib-border);
            border-radius: 16px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 6px 18px rgba(15, 23, 42, 0.04);
        }

        .hero-box {
            background: linear-gradient(135deg, #0f766e 0%, #115e59 58%, #134e4a 100%);
            border-radius: 20px;
            color: #ffffff;
            box-shadow: 0 16px 36px rgba(15, 118, 110, 0.18);
        }
    </style>
</head>
<body>
    <nav class="navbar lib-navbar sticky-top">
        <div class="container py-2 d-flex justify-content-between align-items-center">
            <a class="lib-brand" href="{{ url('/') }}">
                <span class="lib-brand-icon">
                    <i class="bi bi-book-half"></i>
                </span>
                <span>Pustaka<span style="color: var(--lib-primary);">UKK</span></span>
            </a>

            @if (Route::has('login'))
                <div class="d-flex align-items-center gap-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-lib-primary btn-sm px-3 py-2">
                            <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-light border btn-sm px-3 py-2 rounded-3 fw-semibold">
                            Masuk
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-lib-primary btn-sm px-3 py-2">
                                Daftar
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </nav>

    <main class="container py-5 flex-grow-1 d-flex flex-column justify-content-center">
        <div class="hero-box p-4 p-md-5 mb-4">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-white bg-opacity-25 text-white fw-semibold px-3 py-2 rounded-pill mb-3">
                        <i class="bi bi-bookmark-star me-1"></i> Digital Library Platform
                    </span>
                    <h1 class="display-6 fw-bold mb-3" style="letter-spacing: -0.02em;">
                        Kelola Koleksi Buku & Anggota Perpustakaan dengan Mudah
                    </h1>
                    <p class="text-white-50 mb-4" style="max-width: 580px; font-size: 1.02rem;">
                        PustakaUKK membantu sekolah mendata koleksi buku, sampul, kategori, stok, dan data anggota siswa secara cepat, rapi, dan terstruktur.
                    </p>
                    <div class="d-flex flex-wrap gap-2">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-light fw-semibold px-4 py-2 rounded-3">
                                <i class="bi bi-speedometer2 me-1"></i> Buka Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-light fw-semibold px-4 py-2 rounded-3">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sekarang
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="btn btn-outline-light fw-semibold px-4 py-2 rounded-3">
                                    <i class="bi bi-person-plus me-1"></i> Buat Akun
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
                <div class="col-lg-4 d-none d-lg-flex justify-content-center">
                    <div class="rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25 p-4 text-center" style="width: 240px;">
                        <i class="bi bi-journals display-2 d-block mb-2"></i>
                        <div class="fw-semibold">Katalog Terpadu</div>
                        <small class="text-white-50">Buku, Kategori & Siswa</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="lib-card p-4 h-100">
                    <div class="rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 46px; height: 46px; background-color: #f0fdfa; color: #0f766e;">
                        <i class="bi bi-journal-richtext fs-5"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Katalog & Cover Buku</h5>
                    <p class="text-muted small mb-0">
                        Simpan detail kode buku, judul, penulis, kategori, jumlah stok, beserta upload sampul buku secara rapi.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="lib-card p-4 h-100">
                    <div class="rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 46px; height: 46px; background-color: #eff6ff; color: #2563eb;">
                        <i class="bi bi-people fs-5"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Data Anggota Siswa</h5>
                    <p class="text-muted small mb-0">
                        Kelola daftar siswa lengkap dengan NIS dan jurusan untuk keperluan administrasi perpustakaan.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="lib-card p-4 h-100">
                    <div class="rounded-3 d-inline-flex align-items-center justify-content-center mb-3" style="width: 46px; height: 46px; background-color: #fef3c7; color: #d97706;">
                        <i class="bi bi-shield-lock fs-5"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Akses Multi-Role</h5>
                    <p class="text-muted small mb-0">
                        Pemisahan hak akses antara Admin dan User sehingga pengelolaan data tetap aman dan terkendali.
                    </p>
                </div>
            </div>
        </div>
    </main>

    <footer class="border-top bg-white py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center text-muted small gap-2">
            <span><i class="bi bi-book me-1"></i> PustakaUKK — Sistem Manajemen Perpustakaan</span>
            <span>Laravel {{ app()->version() }}</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
