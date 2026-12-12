<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Login Admin - Zee Garage')</title>

    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/theme-garage.css') }}?v={{ filemtime(public_path('css/theme-garage.css')) }}">
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">

    <div class="card login-card p-4 p-md-5">
        <div class="card-body p-0">
            <!-- Brand Logo -->
            <div class="text-center mb-4">
                <div class="d-inline-flex align-items-center gap-2 mb-3">
                    <div class="brand-badge fs-5">
                        <i class="bi bi-gear-wide-connected"></i> ZEE
                    </div>
                    <span class="fw-bold text-white fs-4">
                        GARAGE<span class="text-yellow">.</span>
                    </span>
                </div>
                <h4 class="text-white fw-bold mb-1">Login Admin</h4>
                <p class="text-secondary small mb-0">
                    Masuk untuk mengelola panel {{ $companyProfile->nama_perusahaan ?? 'Zee Garage' }}
                </p>
            </div>

            <!-- Flash Error / Success -->
            @if(session('error'))
                <div class="alert alert-danger py-2 small d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-warning py-2 small d-flex align-items-center gap-2 bg-dark text-white border-yellow">
                    <i class="bi bi-check-circle-fill text-yellow"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger py-2 small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Card Form Login Session -->
            <div class="p-3 p-sm-4 rounded-3 mb-3" style="background-color: var(--zg-dark-2); border: 1px solid var(--zg-border);">
                <form action="{{ route('login.process') }}" method="POST">
                    @csrf

                    <!-- Email Admin -->
                    <div class="mb-3">
                        <label for="email" class="form-label text-white small fw-semibold">Email Admin</label>
                        <div class="input-group input-group-garage">
                            <span class="input-group-text">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="form-control form-control-garage"
                                placeholder="Masukkan email"
                                required
                                autofocus
                            >
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label text-white small fw-semibold">Password</label>
                        <div class="input-group input-group-garage">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control form-control-garage"
                                placeholder="Masukkan password"
                                required
                            >
                            <button
                                type="button"
                                class="btn btn-outline-secondary border-secondary border-opacity-50 text-light"
                                onclick="togglePassword()"
                                title="Tampilkan / Sembunyikan Password"
                            >
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Back to Home Link -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-white small">
                            <i class="bi bi-shield-lock text-yellow me-1"></i> Session Auth
                        </span>
                        <a href="{{ route('home') }}" class="text-yellow small text-decoration-none fw-semibold">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-garage w-100 py-2 d-flex justify-content-center align-items-center gap-2">
                        <i class="bi bi-box-arrow-in-right"></i> Masuk ke Admin
                    </button>
                </form>
            </div>

            <!-- Dummy Account Helper -->
            <div class="dummy-account-box p-3 text-center small">
                <div class="text-white fw-semibold mb-1">
                    <i class="bi bi-info-circle text-yellow me-1"></i> Akun Demo Admin
                </div>
                <div class="text-secondary">
                    Email: <code class="text-yellow">admin@zeegarage.com</code> &nbsp;|&nbsp;
                    Password: <code class="text-yellow">password123</code>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon = document.getElementById('toggleIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>
