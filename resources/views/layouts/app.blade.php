<!DOCTYPE html>
<html lang="sr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Apoteka USI') — Sistem za upravljanje apotekom</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --pharmacy-primary: #0f766e;
            --pharmacy-primary-dark: #0d5c56;
            --pharmacy-accent: #14b8a6;
        }

        body {
            background-color: #f4f7f6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .navbar-pharmacy {
            background: linear-gradient(135deg, var(--pharmacy-primary-dark), var(--pharmacy-primary));
        }

        .navbar-pharmacy .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            border-radius: 0.5rem;
            padding: 0.5rem 0.9rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .navbar-pharmacy .nav-link:hover,
        .navbar-pharmacy .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.16);
        }

        .btn-pharmacy {
            background-color: var(--pharmacy-primary);
            border-color: var(--pharmacy-primary);
            color: #ffffff;
        }

        .btn-pharmacy:hover,
        .btn-pharmacy:focus {
            background-color: var(--pharmacy-primary-dark);
            border-color: var(--pharmacy-primary-dark);
            color: #ffffff;
        }

        .text-pharmacy {
            color: var(--pharmacy-primary);
        }

        .bg-pharmacy-subtle {
            background-color: #e6f4f1;
        }

        .card {
            border: 0;
            border-radius: 0.75rem;
        }

        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.06);
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
        }

        .table thead th {
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #6c757d;
            font-weight: 600;
            border-bottom-width: 1px;
        }

        .hover-card {
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .hover-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.08) !important;
        }

        footer {
            margin-top: auto;
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-pharmacy shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ url('/') }}">
                <span class="bg-white text-pharmacy rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                    <i class="bi bi-capsule"></i>
                </span>
                <span>Apoteka USI</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Prikaži navigaciju">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav ms-auto gap-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="bi bi-house-door me-1"></i> Početna
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('robas.*') ? 'active' : '' }}" href="{{ route('robas.index') }}">
                            <i class="bi bi-box-seam me-1"></i> Roba
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('magacins.*') ? 'active' : '' }}" href="{{ route('magacins.index') }}">
                            <i class="bi bi-building me-1"></i> Magacini
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transakcijas.*') ? 'active' : '' }}" href="{{ route('transakcijas.index') }}">
                            <i class="bi bi-arrow-left-right me-1"></i> Transakcije
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('izvestajs.*') ? 'active' : '' }}" href="{{ route('izvestajs.index') }}">
                            <i class="bi bi-file-earmark-text me-1"></i> Izveštaji
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        @if (session('transakcija.id'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>
                    Transakcija <strong>#{{ session('transakcija.id') }}</strong> je uspešno evidentirana.
                    <a href="{{ route('transakcijas.show', session('transakcija.id')) }}" class="alert-link ms-1">Prikaži detalje</a>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Zatvori"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-top py-3 mt-4">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 text-muted small">
            <span>&copy; {{ date('Y') }} Apoteka USI — Informacioni sistem za upravljanje apotekom</span>
            <span>Laravel {{ app()->version() }} &middot; Bootstrap 5.3</span>
        </div>
    </footer>

    <!-- Bootstrap 5.3 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
