<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Latihan UKK') — Perpustakaan</title>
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
            font-size: 1.1rem;
            color: var(--lib-text);
            letter-spacing: -0.02em;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
        }

        .lib-brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, #0f766e, #14b8a6);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
        }

        .lib-nav-link {
            color: var(--lib-muted);
            font-weight: 500;
            font-size: 0.92rem;
            padding: 0.45rem 0.9rem !important;
            border-radius: 8px;
            transition: all 0.15s ease;
        }

        .lib-nav-link:hover {
            color: var(--lib-text);
            background-color: #f1f5f9;
        }

        .lib-nav-link.active {
            color: var(--lib-primary) !important;
            background-color: var(--lib-primary-soft);
            font-weight: 600;
        }

        .lib-card {
            background-color: var(--lib-surface);
            border: 1px solid var(--lib-border);
            border-radius: 14px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 4px 12px rgba(15, 23, 42, 0.03);
        }

        .btn-lib-primary {
            background-color: var(--lib-primary);
            border-color: var(--lib-primary);
            color: #ffffff;
            font-weight: 600;
            border-radius: 9px;
            padding: 0.5rem 1rem;
        }

        .btn-lib-primary:hover,
        .btn-lib-primary:focus {
            background-color: var(--lib-primary-hover);
            border-color: var(--lib-primary-hover);
            color: #ffffff;
        }

        .lib-table thead th {
            background-color: #f8fafc;
            color: var(--lib-muted);
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--lib-border);
            padding: 0.85rem 1rem;
            white-space: nowrap;
        }

        .lib-table tbody td {
            padding: 0.9rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }

        .lib-table tbody tr:last-child td {
            border-bottom: none;
        }

        .lib-table tbody tr:hover {
            background-color: #f8fafc;
        }

        .form-control, .form-select {
            border-radius: 9px;
            border-color: #cbd5e1;
            padding: 0.55rem 0.85rem;
            font-size: 0.94rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--lib-primary);
            box-shadow: 0 0 0 0.2rem rgba(15, 118, 110, 0.15);
        }

        .book-cover-thumb {
            width: 48px;
            height: 64px;
            object-fit: cover;
            border-radius: 7px;
            border: 1px solid var(--lib-border);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        }

        .book-cover-placeholder {
            width: 48px;
            height: 64px;
            border-radius: 7px;
            border: 1px dashed #cbd5e1;
            background-color: #f8fafc;
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg lib-navbar sticky-top">
        <div class="container py-1">
            <a class="lib-brand me-4" href="{{ route('dashboard') }}">
                <span class="lib-brand-icon">
                    <i class="bi bi-book-half"></i>
                </span>
                <span>Pustaka<span class="text-teal" style="color: var(--lib-primary);">UKK</span></span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto gap-1 my-2 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link lib-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="bi bi-grid-1x2 me-1"></i> Dashboard
                        </a>
                    </li>
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="nav-link lib-nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">
                                <i class="bi bi-people me-1"></i> Siswa
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link lib-nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}" href="{{ route('buku.index') }}">
                                <i class="bi bi-journals me-1"></i> Buku
                            </a>
                        </li>
                    @endif
                </ul>

                <div class="d-flex align-items-center gap-2 pt-2 pt-lg-0 border-top border-lg-0">
                    <div class="dropdown">
                        <button class="btn btn-light border btn-sm dropdown-toggle d-flex align-items-center gap-2 px-3 py-2 rounded-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle text-secondary"></i>
                            <span class="fw-semibold">{{ Auth::user()->name }}</span>
                            <span class="badge rounded-pill {{ Auth::user()->role === 'admin' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}" style="font-size: 0.7rem;">
                                {{ ucfirst(Auth::user()->role ?? 'user') }}
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border mt-2 rounded-3">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                    <i class="bi bi-person-gear me-2 text-secondary"></i> Profile
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item py-2 text-danger">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main class="container py-4 flex-grow-1">
        @yield('content')
    </main>

    <footer class="border-top bg-white py-3 mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center text-muted small gap-2">
            <span><i class="bi bi-book me-1"></i> PustakaUKK — Sistem Manajemen Perpustakaan</span>
            <span>Laravel {{ app()->version() }}</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
