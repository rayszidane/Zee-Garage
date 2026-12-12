<nav class="navbar navbar-expand-lg navbar-garage sticky-top" data-bs-theme="dark">
    <div class="container">
        <!-- Logo Brand Zee Garage -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            @if(!empty($companyProfile?->logo_url))
                <img src="{{ $companyProfile->logo_url }}" alt="{{ $companyProfile->nama_perusahaan }}" class="rounded" style="height: 34px; width: auto; object-fit: contain;">
            @else
                <div class="brand-badge fs-6">
                    <i class="bi bi-gear-wide-connected"></i> ZEE
                </div>
            @endif
            <span class="fw-bold tracking-wide text-white fs-5">
                {{ strtoupper($companyProfile->nama_perusahaan ?? 'ZEE GARAGE') }}<span class="text-yellow">.</span>
            </span>
        </a>

        <!-- Hamburger Toggle Button -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu Navigasi Utama + Admin -->
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="bi bi-house-door me-1"></i> Beranda
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('about') ? 'active' : '' }}" href="{{ route('about') }}">
                        <i class="bi bi-info-circle me-1"></i> Tentang Kami
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('lokasi.*') ? 'active' : '' }}" href="{{ route('lokasi.index') }}">
                        <i class="bi bi-geo-alt-fill me-1"></i> Daftar Lokasi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        <i class="bi bi-headset me-1"></i> Kontak Kami
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('login') || Route::is('admin.*') ? 'active' : '' }}" href="{{ session('admin_logged_in') ? route('admin.dashboard') : route('login') }}">
                        <i class="bi bi-shield-lock me-1"></i> Admin
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
