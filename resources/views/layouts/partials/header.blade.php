<header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

        <a href="{{ route('home') }}" class="logo d-flex align-items-center">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo">
            <h1 class="sitename">Desa Kembanglangit</h1>
        </a>

        <nav id="navmenu" class="navmenu">
            <ul>
                <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
                <li><a href="{{ route('tentang') }}"
                        class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a></li>
                <li><a href="{{ route('potensi.index') }}"
                        class="{{ request()->routeIs('potensi.*') ? 'active' : '' }}">Potensi</a></li>
                <li><a href="{{ route('wisata.index') }}"
                        class="{{ request()->routeIs('wisata.*') ? 'active' : '' }}">Wisata</a></li>
                <li><a href="{{ route('artikel.index') }}"
                        class="{{ request()->routeIs('artikel.*') ? 'active' : '' }}">Artikel</a></li>
                <li><a href="{{ route('produk.index') }}"
                        class="{{ request()->routeIs('produk.*') ? 'active' : '' }}">Produk</a></li>
                <li><a href="{{ route('galeri') }}"
                        class="{{ request()->routeIs('galeri') ? 'active' : '' }}">Galeri</a></li>
            </ul>
        </nav>

        <div class="header-actions d-flex align-items-center">

            @auth
                {{-- Tampilan untuk pengguna yang sudah login --}}
                <div class="dropdown">
                    <a href="#" class="btn-login dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i> <span>{{ Str::limit(Auth::user()->name, 10) }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-house-door me-2"></i> <span>Admin Panel</span>
                            </a>
                        </li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                                <i class="bi bi-box-arrow-right me-2"></i> <span>Logout</span>
                            </a>
                            <form id="logout-form-header" action="{{ route('logout') }}" method="POST"
                                style="display: none;">@csrf</form>
                        </li>
                    </ul>
                </div>
            @endauth

            @guest
                {{-- Tampilan untuk pengunjung --}}
                <a href="{{ route('login') }}" class="btn-login">
                    <i class="bi bi-box-arrow-in-right me-2"></i> <span>Login</span>
                </a>
            @endguest

            <i class="mobile-nav-toggle d-xl-none bi bi-list ms-3"></i>

        </div>

    </div>
</header>
