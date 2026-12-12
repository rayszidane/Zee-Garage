@extends('layouts.app')

@section('title', 'Tentang Kami - ' . ($profile->nama_perusahaan ?? 'Zee Garage'))

@section('content')
    <!-- Header Profil Perusahaan -->
    <section class="py-5">
        <div class="container">
            <div class="hero-card p-4 p-md-5 mb-4">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-yellow text-dark mb-3 px-3 py-2 rounded-pill">
                            <i class="bi bi-building me-1"></i> Profil Perusahaan Otomotif
                        </span>
                        <h1 class="display-6 fw-bold text-white mb-3">
                            Mengenal Lebih Dekat <span class="text-yellow">{{ $profile->nama_perusahaan ?? 'Zee Garage' }}</span>
                        </h1>
                        <p class="text-secondary mb-0" style="line-height: 1.75;">
                            {{ $profile->tentang ?? 'Zee Garage hadir sebagai jaringan bengkel otomotif modern yang mengutamakan presisi diagnostik, transparansi biaya, dan kualitas pengerjaan.' }}
                        </p>
                    </div>
                    <div class="col-lg-4">
                        <div class="card-garage p-4 text-center" style="border: 1px solid var(--zg-border-yellow);">
                            <img src="{{ $profile?->logo_url ?? asset('images/seed/cabang-1.jpg') }}" alt="{{ $profile->nama_perusahaan ?? 'Zee Garage' }}" class="mb-3 rounded w-100" style="height: 120px; object-fit: cover;">
                            <h5 class="text-white fw-bold mb-1">{{ $profile->nama_perusahaan ?? 'Zee Garage' }}</h5>
                            <p class="text-secondary small mb-2">{{ $profile->alamat ?? 'Tangerang Selatan' }}</p>
                            <span class="badge bg-dark border border-warning border-opacity-50 text-yellow">
                                {{ $totalCabang }} Cabang Resmi Aktif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visi & Misi Perusahaan -->
            <div class="text-center mb-4 pt-2">
                <div class="section-subtitle mb-1">Arah Pandang Kami</div>
                <h3 class="text-white fw-bold">Visi &amp; Misi</h3>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card-garage h-100 p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="p-2 rounded-2 bg-yellow text-dark">
                                <i class="bi bi-eye-fill fs-5"></i>
                            </div>
                            <h5 class="text-white fw-bold mb-0">Visi Perusahaan</h5>
                        </div>
                        <p class="text-secondary small mb-0" style="line-height: 1.7;">
                            {{ $profile->visi ?? 'Menjadi jaringan bengkel modern dan pusat performance tuning terpercaya di Indonesia.' }}
                        </p>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card-garage h-100 p-4">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <div class="p-2 rounded-2 bg-yellow text-dark">
                                <i class="bi bi-bullseye fs-5"></i>
                            </div>
                            <h5 class="text-white fw-bold mb-0">Misi Perusahaan</h5>
                        </div>
                        @php
                            $defaultMisi = "Menyediakan servis standar dealer resmi dengan biaya transparan.\nMenjamin kualitas teknisi melalui sertifikasi berkala.\nMenjamin ketersediaan suku cadang 100% asli.";
                            $misiLines = explode("\n", $profile->misi ?? $defaultMisi);
                        @endphp
                        <ul class="list-unstyled d-flex flex-column gap-2 text-secondary small mb-0">
                            @foreach($misiLines as $misiItem)
                                @if(trim($misiItem) !== '')
                                    <li class="d-flex align-items-start gap-2">
                                        <i class="bi bi-check-circle-fill text-yellow mt-1"></i>
                                        <span>{{ trim($misiItem) }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
