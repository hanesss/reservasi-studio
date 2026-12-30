<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', auth()->check() ? 'Admin - Sistem Reservasi Studio Musik' : 'Sistem Reservasi Studio Musik')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="{{ asset('css/layout.css') }}" rel="stylesheet">
    @stack('styles')
</head>

<body class="bg-light d-flex flex-column min-vh-100"
      @if (session('success')) data-flash-success="{{ session('success') }}" @endif
      @if (session('error')) data-flash-error="{{ session('error') }}" @endif>

    {{-- Navbar Sticky Clean --}}
    <nav class="navbar navbar-expand-lg sticky-top app-navbar py-2">
        <div class="container">
            {{-- Logo Brand --}}
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="{{ url('/') }}">
                <span class="brand-mark">
                    <i class="bi bi-soundwave"></i>
                </span>
                <span class="brand-text">Studio<span class="brand-accent">Ku</span></span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                @auth
                    {{-- Menu Khusus Admin (muncul setelah login) --}}
                    <ul class="navbar-nav me-auto ms-lg-3 gap-1 mt-3 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link app-nav-link {{ request()->is('studios*') ? 'active' : '' }}" href="{{ url('/studios') }}">
                                <i class="bi bi-music-player me-1"></i> Studio
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link app-nav-link {{ request()->is('pelanggans*') ? 'active' : '' }}" href="{{ url('/pelanggans') }}">
                                <i class="bi bi-people me-1"></i> Pelanggan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link app-nav-link {{ request()->is('reservasis*') ? 'active' : '' }}" href="{{ url('/reservasis') }}">
                                <i class="bi bi-calendar-check me-1"></i> Reservasi
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2 mt-3 mt-lg-0">
                        <a href="{{ url('/') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Web Publik
                        </a>
                        <form action="{{ url('/logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    </div>
                @else
                    {{-- Menu Publik Pelanggan  --}}
                    <ul class="navbar-nav ms-auto align-items-lg-center gap-1 mt-3 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link app-nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                                Beranda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link app-nav-link" href="{{ url('/#daftar-studio') }}">
                                Daftar Studio
                            </a>
                        </li>
                        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                            <a href="{{ url('/booking') }}" class="btn btn-nav-cta rounded-pill px-4 py-2 w-100">
                                Booking Sekarang
                            </a>
                        </li>
                    </ul>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="container py-4 pb-5 flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer Minimalis + Akses Portal Admin --}}
    <footer class="border-top bg-white mt-auto py-3">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span class="text-muted small">
                &copy; {{ date('Y') }} <strong>StudioMusik</strong> &mdash; Sistem Reservasi Studio Musik
            </span>

            @guest
                <a href="{{ url('/login') }}" class="admin-portal-link">
                    <i class="bi bi-lock-fill me-1"></i> Portal Admin
                </a>
            @else
                <span class="badge bg-light text-secondary border rounded-pill px-2 py-1 small">
                    <i class="bi bi-person-badge me-1"></i> Mode Admin
                </span>
            @endguest
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/layout.js') }}"></script>
    @stack('scripts')
</body>
</html>