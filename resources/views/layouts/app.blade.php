<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pet Hotel') - Pet Hotel & Grooming</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-success shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">🐾 Pet Hotel</a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#nav"
            aria-controls="nav"
            aria-expanded="false"
            aria-label="Buka menu"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}"
                        href="{{ route('dashboard') }}"
                    >
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('pemilik.*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('pemilik.index') }}"
                    >
                        Pemilik
                    </a>
                </li>
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('hewan.*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('hewan.index') }}"
                    >
                        Hewan
                    </a>
                </li>
                <li class="nav-item">
                    <a
                        class="nav-link {{ request()->routeIs('reservasi.*') ? 'active fw-semibold' : '' }}"
                        href="{{ route('reservasi.index') }}"
                    >
                        Reservasi
                    </a>
                </li>
            </ul>

            <form method="POST" action="{{ route('logout') }}" class="d-flex align-items-center gap-2">
                @csrf
                <span class="text-white small">
                    {{ auth()->user()->name }}
                    @php
                        $badgeClass = auth()->user()->isAdmin() ? 'text-bg-warning' : 'text-bg-light';
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ auth()->user()->role }}</span>
                </span>
                <button type="submit" class="btn btn-sm btn-outline-light">Keluar</button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @yield('content')
</main>

<footer class="text-center text-muted small py-3 border-top bg-white">
    © {{ date('Y') }} Pet Hotel & Grooming
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>