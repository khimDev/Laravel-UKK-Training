<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'PustakaUKK') }} — Perpustakaan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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
            background-image: radial-gradient(circle at top right, rgba(20, 184, 166, 0.08), transparent 45%),
                              radial-gradient(circle at bottom left, rgba(15, 118, 110, 0.06), transparent 45%);
            color: var(--lib-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem 1rem;
        }

        .lib-brand-badge {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 20px rgba(15, 118, 110, 0.22);
        }

        .lib-card {
            background-color: var(--lib-surface);
            border: 1px solid var(--lib-border);
            border-radius: 16px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 10px 28px rgba(15, 23, 42, 0.05);
            width: 100%;
            max-width: 440px;
        }

        .btn-lib-primary {
            background-color: var(--lib-primary);
            border-color: var(--lib-primary);
            color: #ffffff;
            font-weight: 600;
            border-radius: 9px;
            padding: 0.6rem 1.15rem;
        }

        .btn-lib-primary:hover,
        .btn-lib-primary:focus {
            background-color: var(--lib-primary-hover);
            border-color: var(--lib-primary-hover);
            color: #ffffff;
        }

        .form-control {
            border-radius: 9px;
            border-color: #cbd5e1;
            padding: 0.6rem 0.85rem;
            font-size: 0.94rem;
        }

        .form-control:focus {
            border-color: var(--lib-primary);
            box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.15);
        }

        .form-check-input:checked {
            background-color: var(--lib-primary);
            border-color: var(--lib-primary);
        }

        .lib-link {
            color: var(--lib-primary);
            text-decoration: none;
            font-weight: 600;
        }

        .lib-link:hover {
            color: var(--lib-primary-hover);
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="text-center mb-4">
        <a href="{{ url('/') }}" class="text-decoration-none d-inline-flex flex-column align-items-center gap-2">
            <span class="lib-brand-badge">
                <i class="bi bi-book-half"></i>
            </span>
            <span class="fs-4 fw-bold text-dark" style="letter-spacing: -0.02em;">
                Pustaka<span style="color: var(--lib-primary);">UKK</span>
            </span>
        </a>
        <div class="text-muted small mt-1">Sistem Informasi Manajemen Perpustakaan</div>
    </div>

    <div class="lib-card p-4 p-sm-5">
        {{ $slot }}
    </div>

    <div class="mt-4 text-center">
        <a href="{{ url('/') }}" class="text-muted small text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
