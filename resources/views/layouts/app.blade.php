
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'RochaSportEvent')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --navy: #101d35;
            --navy-light: #192d4d;
            --blue: #2459b5;
            --blue-light: #4b91e8;
            --accent: #f5a623;
            --bg: #f3f6fb;
            --text: #17243a;
            --muted: #718096;
            --white: #ffffff;
            --radius: 18px;
            --shadow: 0 12px 35px rgba(16, 29, 53, .07);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        a {
            text-decoration: none;
        }

        .main-content-grow {
            flex: 1;
        }

        /* NAVBAR */

        .main-navbar {
            background: rgba(16, 29, 53, .97);
            padding: 14px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
            backdrop-filter: blur(14px);
            box-shadow: 0 5px 25px rgba(16, 29, 53, .12);
            transition: .3s ease;
        }

        .navbar-brand {
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: -.5px;
            color: white !important;
        }

        .brand-dot {
            color: var(--accent);
        }

        .main-navbar .nav-link {
            color: #cbd5e1;
            font-size: .9rem;
            font-weight: 600;
            padding: 9px 13px !important;
            border-radius: 9px;
            transition: .25s ease;
        }

        .main-navbar .nav-link:hover,
        .main-navbar .nav-link.active {
            color: white;
            background: rgba(255,255,255,.1);
        }

        .btn-login {
            background: var(--accent);
            color: var(--navy);
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 700;
            transition: .25s ease;
        }

        .btn-login:hover {
            background: #ffc04d;
            color: var(--navy);
            transform: translateY(-2px);
        }

        /* HERO */

        .hero-banner {
            position: relative;
            overflow: hidden;
            background: linear-gradient(125deg, #101d35 0%, #17478e 55%, #286bd0 100%);
            color: white;
            border-radius: 24px;
            padding: 48px 36px;
            box-shadow: 0 18px 40px rgba(23, 71, 142, .18);
        }

        .hero-banner::before {
            content: "";
            position: absolute;
            width: 320px;
            height: 320px;
            border: 1px solid rgba(255,255,255,.12);
            border-radius: 50%;
            right: -100px;
            top: -150px;
            box-shadow: 0 0 0 35px rgba(255,255,255,.035),
                        0 0 0 70px rgba(255,255,255,.025);
        }

        .hero-banner > * {
            position: relative;
            z-index: 1;
        }

        .hero-banner .text-muted {
            color: #d4e2f7 !important;
        }

        .hero-label {
            display: inline-block;
            background: rgba(245,166,35,.16);
            color: #ffd27a;
            border: 1px solid rgba(245,166,35,.4);
            padding: 7px 13px;
            border-radius: 30px;
            font-size: .78rem;
            font-weight: 700;
            margin-bottom: 16px;
        }

        /* EVENT CARD */

        .event-card {
            border: 1px solid #e8edf5;
            border-radius: var(--radius);
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 18px rgba(16,29,53,.035);
            transition: transform .35s ease, box-shadow .35s ease;
        }

        .event-card:hover {
            transform: translateY(-7px);
            box-shadow: 0 18px 35px rgba(16,29,53,.12);
        }

        .card-img-event {
            height: 225px;
            width: 100%;
            object-fit: cover;
            transition: transform .5s ease;
        }

        .event-card:hover .card-img-event {
            transform: scale(1.045);
        }

        .event-image-wrapper {
            overflow: hidden;
            position: relative;
        }

        .event-thumb {
            width: 72px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }

        /* GENERAL CARD */

        .card {
            border-radius: var(--radius);
        }

        .card:not(.event-card) {
            border-color: #e8edf5;
        }

        .shadow-sm {
            box-shadow: var(--shadow) !important;
        }

        .btn {
            border-radius: 9px;
            font-weight: 600;
            transition: all .25s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
        }

        .btn-primary {
            background: var(--blue);
            border-color: var(--blue);
        }

        .btn-primary:hover {
            background: #19458f;
            border-color: #19458f;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border-color: #dce4ef;
            padding: 11px 13px;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--blue-light);
            box-shadow: 0 0 0 .2rem rgba(75,145,232,.13);
        }

        /* ADMIN */

        .admin-wrapper {
            display: flex;
            min-height: 100vh;
            background: var(--bg);
        }

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 245px;
            background-color: #0b192c;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 14px;
            overflow-y: auto;
            z-index: 1020;
        }

        .admin-content {
            flex-grow: 1;
            min-width: 0;
            margin-left: 245px;
            padding: 30px;
        }

        .admin-brand {
            font-size: 1.25rem;
            font-weight: 800;
            text-align: center;
            margin-bottom: 35px;
            color: white;
            display: block;
        }

        .admin-menu-label {
            color: #8498b7;
            font-size: .7rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 0 13px;
            margin-bottom: 12px;
        }

        .admin-sidebar a.nav-link-item {
            color: #c3cee0;
            display: block;
            padding: 12px 14px;
            border-radius: 10px;
            margin-bottom: 7px;
            font-size: .9rem;
            font-weight: 500;
            transition: .25s ease;
        }

        .admin-sidebar a.nav-link-item:hover,
        .admin-sidebar a.nav-link-item.active {
            background: rgba(75,145,232,.2);
            color: white;
            transform: translateX(3px);
        }

        .admin-sidebar a.nav-link-item.active {
            border-left: 3px solid var(--accent);
        }

        .admin-content {
            flex-grow: 1;
            min-width: 0;
            padding: 30px;
        }

        /* FOOTER */

        .site-footer {
            position: relative;
            overflow: hidden;
            background: var(--navy);
            color: #c2cde0;
            padding: 55px 0 20px;
            margin-top: 65px;
            border-top: 4px solid var(--blue-light);
            flex-shrink: 0;
        }

        .footer-brand {
            color: white;
            font-size: 1.45rem;
            font-weight: 800;
            margin-bottom: 14px;
        }

        .footer-description {
            color: #9cabc3;
            font-size: .88rem;
            line-height: 1.8;
            max-width: 340px;
        }

        .footer-title {
            color: white;
            font-size: .95rem;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 11px;
        }

        .footer-links a {
            color: #9cabc3;
            font-size: .86rem;
            transition: .25s ease;
        }

        .footer-links a:hover {
            color: white;
            padding-left: 5px;
        }

        .footer-divider {
            border-color: rgba(255,255,255,.12);
            margin: 35px 0 18px;
        }

        .footer-bottom {
            color: #8495af;
            font-size: .8rem;
        }

        .footer-credit {
            color: #d7e2f4;
        }

        /* ANIMATION */

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(22px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade {
            animation: fadeUp .7s ease both;
        }

        .event-card {
            animation: fadeUp .65s ease both;
        }

        .event-card:nth-child(2) {
            animation-delay: .1s;
        }

        .event-card:nth-child(3) {
            animation-delay: .2s;
        }

        /* TOAST */

        .toast-container-custom {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1080;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 360px;
        }

        .custom-toast {
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,.18);
            overflow: hidden;
        }

        /* RESPONSIVE */

        @media (max-width: 991px) {
            .admin-sidebar {
                width: 220px;
            }

            .admin-content {
                margin-left: 220px;
                padding: 20px;
            }
        }

        @media (max-width: 767.98px) {
            .admin-wrapper {
                flex-direction: column;
            }

            .admin-sidebar {
                position: static;
                width: 100%;
                height: auto;
                bottom: auto;
            }

            .admin-content {
                margin-left: 0;
                padding: 18px 14px;
            }

            .hero-banner {
                padding: 32px 23px;
                border-radius: 18px;
            }

            .site-footer {
                padding-top: 38px;
            }

            .admin-content {
                padding: 18px 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                scroll-behavior: auto !important;
                animation-duration: .01ms !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>

<body>

@unless(request()->routeIs('login'))

    @if(auth()->check() && request()->is('admin*'))

        <div class="admin-wrapper">
            <aside class="admin-sidebar">
                <div>
                    <a href="{{ route('admin.dashboard') }}" class="admin-brand">
                        ROCHA<span style="color:#f5a623">.</span>ADMIN
                    </a>

                    <div class="admin-menu-label">MENU UTAMA</div>

                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-link-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('events.index') }}"
                       class="nav-link-item {{ request()->routeIs('events.index', 'events.show', 'events.edit') ? 'active' : '' }}">
                        Kelola Event
                    </a>

                    <a href="{{ route('events.create') }}"
                       class="nav-link-item {{ request()->routeIs('events.create') ? 'active' : '' }}">
                        Tambah Event
                    </a>

                    <a href="{{ route('events.exportPdf') }}"
                       class="nav-link-item" target="_blank">
                        Export Laporan PDF
                    </a>

                    <div class="admin-menu-label mt-4">WEBSITE</div>

                    <a href="{{ route('home') }}" class="nav-link-item">
                        Lihat Halaman Publik
                    </a>
                </div>

                <div class="pt-3 border-top border-secondary">
                    <div class="small text-white-50 mb-3 px-2">
                        Login sebagai
                        <div class="text-white fw-semibold mt-1">
                            {{ auth()->user()->name ?? auth()->user()->username }}
                        </div>
                    </div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <main class="admin-content animate-fade">
                @yield('content')
            </main>
        </div>

    @else

        <nav class="navbar navbar-expand-lg navbar-dark main-navbar">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                    ROCHA<span class="brand-dot">.</span>SPORT
                </a>

                <button class="navbar-toggler" type="button"
                        data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center me-lg-3">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
                               href="{{ route('home') }}">Beranda</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('public.events') ? 'active' : '' }}"
                               href="{{ route('public.events') }}">Data Event</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}"
                               href="{{ route('about') }}">Tentang</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}"
                               href="{{ route('contact') }}">Kontak</a>
                        </li>
                    </ul>

                    @auth
                        <div class="d-flex gap-2 py-2 py-lg-0">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-primary btn-sm px-3">
                                Dashboard
                            </a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-login btn-sm">
                            Login Admin
                        </a>
                    @endauth
                </div>
            </div>
        </nav>

        <main class="container py-4 main-content-grow animate-fade">
            @yield('content')
        </main>

    @endif

@else

    <main class="main-content-grow">
        @yield('content')
    </main>

@endunless


@unless(request()->routeIs('login') || request()->is('admin*'))

<footer class="site-footer">
    <div class="container">
        <div class="row gy-4">

            <div class="col-lg-5 col-md-6">
                <div class="footer-brand">
                    ROCHA<span style="color:#f5a623">.</span>SPORT
                </div>

                <p class="footer-description">
                    Portal informasi kegiatan olahraga yang menyajikan
                    jadwal pertandingan, lokasi venue, dan informasi
                    penanggung jawab event.
                </p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title">Navigasi</h6>
                <ul class="footer-links">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('public.events') }}">Data Event</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="footer-title">Informasi Pengembang</h6>
                <ul class="footer-links">
                    <li>Rizky Rocha</li>
                    <li>NIM: 251011700294</li>
                    <li>Sistem Informasi S1</li>
                    <li>Rekayasa Web - UNPAM</li>
                </ul>
            </div>

        </div>

        <hr class="footer-divider">

        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 footer-bottom">
            <div>
                &copy; {{ date('Y') }} RochaSportEvent. All Rights Reserved.
            </div>

            <div class="footer-credit">
                Developed by Rizky Rocha
            </div>
        </div>
    </div>
</footer>

@endunless


<div class="toast-container-custom" id="toastContainer">

    @if(session('success'))
        <div class="toast custom-toast show text-bg-success border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body fw-medium">
                    &#10003; {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="toast custom-toast show text-bg-danger border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body fw-medium">
                    &#9888; {{ session('error') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="toast custom-toast show text-bg-danger border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body fw-medium">
                    &#9888; {{ $errors->first() }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto"
                        data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.custom-toast').forEach(function (toastEl) {
            const toast = new bootstrap.Toast(toastEl, {
                delay: 4000,
                autohide: true
            });

            toast.show();
        });
    });
</script>

@stack('scripts')

</body>
</html>
