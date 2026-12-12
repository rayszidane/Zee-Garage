<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Zee Garage - Bengkel Mobil Modern & Performance Tuning')</title>

    <!-- Asset Lokal Bootstrap 5 -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">

    <!-- Asset Lokal Bootstrap Icons -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">

    <!-- Custom Theme: Zee Garage (Hitam dan Kuning) -->
    <link rel="stylesheet" href="{{ asset('css/theme-garage.css') }}?v={{ filemtime(public_path('css/theme-garage.css')) }}">

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    <!-- Header & Navigasi -->
    @include('partials.navbar')

    <!-- Flash Alert Sukses / Error -->
    @if(session('success'))
        <div class="container mt-3">
            <div class="alert alert-warning alert-dismissible fade show border-yellow bg-dark text-white d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill text-yellow fs-5"></i>
                <div>
                    <strong class="text-yellow">Sukses!</strong> {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    @endif

    <!-- Konten Halaman -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    @include('partials.footer')

    <!-- Asset Lokal Bootstrap 5 JS Bundle -->
    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>

    @stack('scripts')
</body>
</html>
