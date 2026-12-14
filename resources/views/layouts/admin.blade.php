<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - Admin RumahKu</title>

    @include('partials.theme-init')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <style>
        /* ---------- Tema ---------- */
        :root {
            --page: #f3f4f9;
            --surface: #ffffff;
            --brand: #4f46e5;
            --brand-dark: #3730a3;
            --sidebar-bg: #1f2437;
            --sidebar-width: 250px;
        }

        [data-bs-theme="dark"] {
            --page: #0f1220;
            --surface: #1a1e30;
        }

        body {
            background: var(--page);
            font-family: 'Segoe UI', sans-serif;
            transition: background .25s, color .25s;
        }

        /* ---------- Komponen umum ---------- */
        .card {
            --bs-card-bg: var(--surface);
            border: 0;
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, .08);
        }

        .table thead th {
            background: var(--bs-tertiary-bg) !important;
        }

        .btn-brand {
            background: var(--brand);
            border-color: var(--brand);
            color: #fff;
        }

        .btn-brand:hover {
            background: var(--brand-dark);
            border-color: var(--brand-dark);
            color: #fff;
        }

        .thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        [data-bs-theme="dark"] .thumb {
            border-color: #343a55;
        }

        [data-bs-theme="dark"] .dataTables_wrapper .page-link {
            background: var(--surface);
        }

        /* ---------- Sidebar ---------- */
        #sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1040;
            transition: transform .25s;
        }

        #sidebar .brand {
            color: #fff;
            font-weight: 700;
            font-size: 1.15rem;
            padding: 1.1rem 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        #sidebar .nav-link {
            color: #aab0c6;
            padding: .75rem 1.25rem;
            border-radius: 0;
        }

        #sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255, 255, 255, .05);
        }

        #sidebar .nav-link.active {
            color: #fff;
            background: var(--brand);
        }

        /* ---------- Konten utama ---------- */
        #main {
            margin-left: var(--sidebar-width);
        }

        .topbar {
            background: var(--surface);
            box-shadow: 0 1px 6px rgba(0, 0, 0, .12);
        }

        /* ---------- Responsive ---------- */
        @media (max-width: 991px) {
            #sidebar {
                transform: translateX(-100%);
            }

            #sidebar.show {
                transform: translateX(0);
            }

            #main {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    @php
    // [nama route, pola route aktif, ikon, label]
    $menu = [
    ['admin.dashboard', 'admin.dashboard', 'bi-speedometer2', 'Dashboard'],
    ['admin.perabot.index', 'admin.perabot.*', 'bi-lamp', 'Data Perabot'],
    ['admin.about.edit', 'admin.about.*', 'bi-info-circle', 'Tentang'],
    ];
    @endphp

    {{-- ===== Sidebar ===== --}}
    <aside id="sidebar">
        <div class="brand"><i class="bi bi-house-heart-fill me-2"></i>RUMAHKU ADMIN</div>

        <ul class="nav flex-column mt-2">
            @foreach ($menu as [$route, $pattern, $icon, $label])
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">
                    <i class="bi {{ $icon }} me-2"></i>{{ $label }}
                </a>
            </li>
            @endforeach

            <li class="nav-item">
                <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">
                    <i class="bi bi-globe me-2"></i>Lihat Website
                </a>
            </li>
        </ul>
    </aside>

    {{-- ===== Konten ===== --}}
    <div id="main">
        <div class="topbar d-flex align-items-center justify-content-between px-3 px-md-4 py-2">
            <button class="btn btn-outline-secondary d-lg-none" id="toggleSidebar">
                <i class="bi bi-list fs-5"></i>
            </button>

            <div class="d-none d-lg-block fw-semibold text-secondary">@yield('title', 'Dashboard')</div>

            <div class="d-flex align-items-center gap-3">
                @include('partials.theme-toggle')

                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none text-body dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-4 me-2"></i>
                        <span>{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <main class="p-3 p-md-4">
            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </main>

        <footer class="text-center text-secondary small py-3">
            &copy; {{ date('Y') }} Prodi Sistem Informasi &mdash; Universitas Pamulang
        </footer>
    </div>

    {{-- ===== Script ===== --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $('#toggleSidebar').on('click', () => $('#sidebar').toggleClass('show'));
    </script>

    @include('partials.theme-script')
    @stack('scripts')
</body>

</html>