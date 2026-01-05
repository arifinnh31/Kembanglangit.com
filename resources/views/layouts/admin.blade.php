<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Admin Panel - Desa Kembanglangit</title>
    <meta name="robots" content="noindex, nofollow">

    <!-- Favicons -->
    <link href="{{ asset('assets/img/logo.png') }}" rel="icon">
    <link href="{{ asset('assets/img/logo.png') }}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Questrial:wght@400&display=swap"
        rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 275px;
            --accent-color: #347433;
        }

        body {
            background-color: #f4f6f9;
        }

        .admin-topbar {
            height: 60px;
            background-color: #ffffff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, .08);
            z-index: 998;
        }

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #ffffff;
            border-right: 1px solid #dee2e6;
            z-index: 1000;
            transition: left 0.3s ease;
        }

        .sidebar-brand {
            height: 60px;
            color: #212529;
            display: flex;
            align-items: center;
            padding: 0 1.5rem;
            font-size: 1.1rem;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
        }

        .sidebar-brand img {
            max-height: 32px;
        }

        .sidebar .nav-link {
            color: #495057;
            padding: .75rem 1.5rem;
            display: flex;
            align-items: center;
            white-space: nowrap;
            border-left: 3px solid transparent;
            transition: all 0.2s ease;
        }

        .sidebar .nav-link i {
            font-size: 1.1rem;
            margin-right: 1rem;
            width: 20px;
            text-align: center;
            color: #6c757d;
            transition: color 0.2s ease;
        }

        .sidebar .nav-link:hover {
            color: #212529;
            background-color: #f8f9fa;
        }

        .sidebar .nav-link:hover i {
            color: var(--accent-color);
        }

        .sidebar .nav-link.active {
            color: var(--accent-color);
            font-weight: 600;
            background-color: #e9f5ff;
            border-left-color: var(--accent-color);
        }

        .sidebar .nav-link.active i {
            color: var(--accent-color);
        }

        .sidebar-heading {
            padding: .75rem 1.5rem;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05rem;
            color: #6c757d;
            white-space: nowrap;
        }

        .main-content {
            padding-top: 20px;
            padding-left: calc(var(--sidebar-width) + 20px);
            padding-right: 20px;
            transition: padding-left 0.3s ease;
        }

        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(-1 * var(--sidebar-width));
            }

            body.sidebar-mobile-show .sidebar {
                left: 0;
            }

            .main-content {
                padding-left: 20px;
            }

            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 999;
                display: none;
            }

            body.sidebar-mobile-show .sidebar-overlay {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    {{-- Sidebar --}}
    <aside class="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
            <span class="ms-2">Desa Kembanglangit</span>
        </a>

        <ul class="nav flex-column mt-3">
            <li class="sidebar-heading"><span>Utama</span></li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                </a>
            </li>

            <li class="sidebar-heading mt-3"><span>Manajemen Website</span></li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.tentang.*') ? 'active' : '' }}"
                    href="{{ route('admin.tentang.edit') }}">
                    <i class="bi bi-info-circle"></i><span>Tentang</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.potensi.*') ? 'active' : '' }}"
                    href="{{ route('admin.potensi.index') }}">
                    <i class="bi bi-lightbulb"></i><span>Potensi</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.wisata.*') ? 'active' : '' }}"
                    href="{{ route('admin.wisata.index') }}">
                    <i class="bi bi-map"></i><span>Wisata</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.artikel.*') ? 'active' : '' }}"
                    href="{{ route('admin.artikel.index') }}">
                    <i class="bi bi-newspaper"></i><span>Artikel</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.produk.*') ? 'active' : '' }}"
                    href="{{ route('admin.produk.index') }}">
                    <i class="bi bi-box-seam"></i><span>Produk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Route::is('admin.galeri.*') ? 'active' : '' }}"
                    href="{{ route('admin.galeri.index') }}">
                    <i class="bi bi-images"></i><span>Galeri</span>
                </a>
            </li>
            @if (Auth::user()->role === 'superadmin')
                <li class="sidebar-heading mt-3"><span>Administrasi</span></li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.users.*') ? 'active' : '' }}"
                        href="{{ route('admin.users.index') }}">
                        <i class="bi bi-people"></i><span>Manajemen Admin</span>
                    </a>
                </li>
            @endif
        </ul>
    </aside>

    {{-- Overlay untuk Mobile --}}
    <div class="sidebar-overlay" id="sidebar-overlay"></div>

    {{-- Topbar & Konten Utama --}}
    <div class="main-wrapper">
        <header class="admin-topbar sticky-top d-flex align-items-center px-3">
            <button class="btn d-lg-none me-3" id="sidebar-toggle-mobile"><i class="bi bi-list"></i></button>
            <h5 class="d-none d-lg-block mb-0">Desa Kembanglangit</h5>

            <div class="ms-auto d-flex align-items-center">
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary me-3">
                    <i class="bi bi-globe"></i> <span class="d-none d-sm-inline ms-1">Lihat Website</span>
                </a>
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        <span>{{ Auth::user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form-admin').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                            <form id="logout-form-admin" action="{{ route('logout') }}" method="POST"
                                style="display: none;"> @csrf </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileToggle = document.getElementById('sidebar-toggle-mobile');
            const overlay = document.getElementById('sidebar-overlay');
            if (mobileToggle) {
                mobileToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.body.classList.add('sidebar-mobile-show');
                });
            }
            if (overlay) {
                overlay.addEventListener('click', function(e) {
                    e.preventDefault();
                    document.body.classList.remove('sidebar-mobile-show');
                });
            }
        });
    </script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
