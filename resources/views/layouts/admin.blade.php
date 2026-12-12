<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - Zee Garage')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-garage.css') }}?v={{ filemtime(public_path('css/theme-garage.css')) }}">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Top Bar Kuning -->
    <header class="admin-topbar px-3 px-md-4 d-flex align-items-center justify-content-between sticky-top">
        <div class="d-flex align-items-center gap-2">
            <button class="btn btn-dark btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileMenu" aria-label="Menu">
                <i class="bi bi-list"></i>
            </button>
            <a href="{{ route('admin.dashboard') }}" class="topbar-brand text-decoration-none fw-bold d-flex align-items-center gap-2 fs-5">
                <span class="badge bg-dark text-yellow px-2 py-1"><i class="bi bi-gear-wide-connected"></i></span>
                <span>{{ $companyProfile->nama_perusahaan ?? 'Zee Garage' }} — Admin</span>
            </a>
        </div>

        <div class="d-flex align-items-center gap-2">
            <span class="topbar-user d-none d-md-inline small fw-semibold me-2">
                <i class="bi bi-person-circle me-1"></i> {{ session('admin_name', 'Admin') }}
            </span>
            <a href="{{ route('home') }}" class="btn btn-dark btn-sm d-inline-flex align-items-center gap-1 fw-semibold">
                <i class="bi bi-house-door"></i>
                <span class="d-none d-sm-inline">Beranda</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-dark btn-sm fw-semibold d-inline-flex align-items-center gap-1">
                    <i class="bi bi-box-arrow-right text-yellow"></i>
                    <span class="d-none d-sm-inline">Logout</span>
                </button>
            </form>
        </div>
    </header>

    <div class="container-fluid flex-grow-1">
        <div class="row">
            <!-- Sidebar Desktop -->
            <aside class="col-lg-2 d-none d-lg-block admin-sidebar py-4 px-3">
                <div class="admin-sidebar-profile p-2 px-3 mb-4">
                    <div class="text-yellow fw-bold small">{{ session('admin_name', 'Admin') }}</div>
                    <div class="text-secondary" style="font-size: 0.75rem;">Administrator Panel</div>
                </div>

                <div class="menu-heading">Menu Admin</div>
                <nav class="nav flex-column gap-1">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
                    </a>
                    <a href="{{ route('admin.garages.index') }}" class="nav-link {{ Route::is('admin.garages.*') ? 'active' : '' }}">
                        <i class="bi bi-geo-alt-fill"></i> <span>Data Cabang</span>
                    </a>
                    <a href="{{ route('admin.articles.index') }}" class="nav-link {{ Route::is('admin.articles.*') ? 'active' : '' }}">
                        <i class="bi bi-newspaper"></i> <span>Artikel / Berita</span>
                    </a>
                    <a href="{{ route('admin.profile.edit') }}" class="nav-link {{ Route::is('admin.profile.*') ? 'active' : '' }}">
                        <i class="bi bi-building"></i> <span>Profil Perusahaan</span>
                    </a>
                    <a href="{{ route('admin.services.index') }}" class="nav-link {{ Route::is('admin.services.*') ? 'active' : '' }}">
                        <i class="bi bi-grid-fill"></i> <span>Produk / Layanan</span>
                    </a>
                    <a href="{{ route('admin.galleries.index') }}" class="nav-link {{ Route::is('admin.galleries.*') ? 'active' : '' }}">
                        <i class="bi bi-images"></i> <span>Galeri</span>
                    </a>
                </nav>
            </aside>

            <!-- Offcanvas Mobile Sidebar -->
            <div class="offcanvas offcanvas-start bg-dark text-white d-lg-none" tabindex="-1" id="adminMobileMenu">
                <div class="offcanvas-header border-bottom border-secondary border-opacity-25">
                    <h5 class="offcanvas-title text-yellow fw-bold">Menu Admin</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
                </div>
                <div class="offcanvas-body admin-sidebar border-0">
                    <nav class="nav flex-column gap-1">
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                            <i class="bi bi-speedometer2"></i> <span>Dashboard</span>
                        </a>
                        <a href="{{ route('admin.garages.index') }}" class="nav-link {{ Route::is('admin.garages.*') ? 'active' : '' }}">
                            <i class="bi bi-geo-alt-fill"></i> <span>Data Cabang</span>
                        </a>
                        <a href="{{ route('admin.articles.index') }}" class="nav-link {{ Route::is('admin.articles.*') ? 'active' : '' }}">
                            <i class="bi bi-newspaper"></i> <span>Artikel / Berita</span>
                        </a>
                        <a href="{{ route('admin.profile.edit') }}" class="nav-link {{ Route::is('admin.profile.*') ? 'active' : '' }}">
                            <i class="bi bi-building"></i> <span>Profil Perusahaan</span>
                        </a>
                        <a href="{{ route('admin.services.index') }}" class="nav-link {{ Route::is('admin.services.*') ? 'active' : '' }}">
                            <i class="bi bi-grid-fill"></i> <span>Produk / Layanan</span>
                        </a>
                        <a href="{{ route('admin.galleries.index') }}" class="nav-link {{ Route::is('admin.galleries.*') ? 'active' : '' }}">
                            <i class="bi bi-images"></i> <span>Galeri</span>
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-lg-10 py-4 px-3 px-md-4">
                @if(session('success'))
                    <div class="alert alert-warning alert-dismissible fade show border-yellow bg-dark text-white d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-check-circle-fill text-yellow fs-5"></i>
                        <div><strong class="text-yellow">Sukses!</strong> {{ session('success') }}</div>
                        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                        <div>{{ session('error') }}</div>
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
