<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Latihan UKK')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container">
            <a class="navbar-brand" >Latihan UKK</a>
            <div class="navbar-nav me-auto">
                <a class="nav-link {{ request()->route('dashboard') ? 'active' : '' }}" href="/dashboard">Dashboard</a>
                @if (auth()->user()->role === 'admin')
                   <a class="nav-link {{ request()->routeIs('siswa.*') ? 'active' : '' }}" href="{{ route('siswa.index') }}">Siswa</a>
                   <a class="nav-link {{ request()->routeIs('buku*') ? 'active' : '' }}" href="{{ route('buku.index') }}">Buku</a>
                @endif
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-light small">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                </form>
                <a href="{{ route('profile.edit') }}" class="btn btn-outline-light btn-sm">
                    {{ Auth::user()->name }} (Profile)
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
