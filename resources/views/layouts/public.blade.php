<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog Perabot Rumah Tangga')</title>
    @include('partials.theme-init')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        /* ===== Tema ===== */
        :root {
            --brand: #cde546;
            --brand-dark: #8a9148;
            --brand-contrast: #1a1e30;
            --page: #f8f9fc;
            --surface: #ffffff;
            --hero: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 45%, #c7d2fe 100%);
            --hero-circle: rgba(79, 70, 229, .12);
            --shadow: rgba(79, 70, 229, .10);
        }

        [data-bs-theme="dark"] {
            --brand: #21c8c8;
            --brand-dark: #31c2c4;
            --brand-contrast: #ffffff;
            --page: #0f1220;
            --surface: #1a1e30;
            --hero: linear-gradient(135deg, #14172b 0%, #1c2046 45%, #2a2f6b 100%);
            --hero-circle: rgba(129, 140, 248, .15);
            --shadow: rgba(0, 0, 0, .35);
        }

        /* ===== Dasar ===== */
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: var(--page);
            transition: background .25s, color .25s;
        }

        .navbar {
            background: color-mix(in srgb, var(--surface) 90%, transparent);
            backdrop-filter: blur(8px);
        }

        .surface {
            background: var(--surface);
        }

        .text-brand {
            color: var(--brand) !important;
        }

        /* ===== Tombol ===== */
        .btn-brand {
            background: var(--brand);
            border-color: var(--brand);
            color: var(--brand-contrast);
        }

        .btn-brand:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            color: var(--brand-contrast);
        }

        .btn-ghost {
            background: transparent;
            border: 1px solid var(--bs-border-color);
            color: var(--bs-body-color);
        }

        .btn-ghost:hover {
            background: var(--brand);
            border-color: var(--brand);
            color: var(--brand-contrast);
        }

        /* ===== Hero ===== */
        .hero {
            background: var(--hero);
            position: relative;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            right: -120px;
            top: -120px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: var(--hero-circle);
        }

        .stat-box {
            background: var(--surface);
            border-radius: 16px;
            box-shadow: 0 6px 20px var(--shadow);
        }

        /* ===== Produk ===== */
        .card {
            --bs-card-bg: var(--surface);
        }

        .product-card {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            transition: transform .2s, box-shadow .2s;
            cursor: pointer;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, .18) !important;
        }

        .product-card img {
            height: 200px;
            object-fit: cover;
        }

        .price {
            font-weight: 700;
            color: var(--brand);
        }

        .modal-content {
            background: var(--surface);
        }

        /* ===== Sosial media (bagian Tentang) ===== */
        .social-section {
            margin-top: 3rem;
            padding: 1rem;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .social-btn {
            display: inline-flex;
            align-items: center;
            gap: .6rem;
            padding: .75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            color: #fff;
            text-decoration: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .12);
            transition: transform .2s, box-shadow .2s;
        }

        .social-btn i {
            font-size: 1.3rem;
        }

        .social-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(0, 0, 0, .18);
            color: #fff;
        }

        .social-btn.instagram {
            background: linear-gradient(45deg, #f09433, #dc2743, #bc1888);
        }

        .social-btn.tiktok {
            background: #111;
        }

        /* ===== Footer ===== */
        footer {
            background: #1e1b4b;
            color: #c7d2fe;
        }
    </style>
</head>

<body>
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-brand" href="{{ route('home') }}">
                <i class="bi bi-house-heart-fill me-2"></i>Javezoo Perabot
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#katalog">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang</a></li>
                    <li class="nav-item">@include('partials.theme-toggle')</li>
                    <li class="nav-item">
                        @auth
                        <a class="btn btn-brand btn-sm px-3" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                        @else
                        <a class="btn btn-brand btn-sm px-3" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login Admin
                        </a>
                        @endauth
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer class="py-4 mt-5">
        <div class="container d-flex flex-column flex-md-row justify-content-between small">
            <span>&copy; {{ date('Y') }} Javezoo Perabot &mdash; UAS Rekayasa Web, Sistem Informasi UNPAM</span>
            <span>Dibuat dengan Laravel {{ app()->version() }}</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @include('partials.theme-script')
    @stack('scripts')
</body>

</html>