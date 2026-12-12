@extends('layouts.app')

@section('title', 'Daftar Lokasi Cabang - Zee Garage')

@section('content')
    <!-- Header Banner -->
    <section class="py-5">
        <div class="container">
            <div class="hero-card p-4 p-md-5 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-yellow text-dark mb-2 px-3 py-1 rounded-pill">
                        <i class="bi bi-geo-alt-fill me-1"></i> Branch Catalog
                    </span>
                    <h1 class="fw-bold text-white mb-1">
                        Daftar Lokasi <span class="text-yellow">{{ $companyProfile->nama_perusahaan ?? 'Zee Garage' }}</span>
                    </h1>
                    <p class="text-secondary small mb-0">
                        Daftar seluruh cabang bengkel resmi lengkap dengan alamat, jam operasional, dan spesialisasi layanan.
                    </p>
                </div>
                <div>
                    <span class="badge bg-dark border border-warning border-opacity-75 text-yellow px-3 py-2 fs-6">
                        <i class="bi bi-building-check me-1"></i> Total: {{ $garages->count() }} Cabang Ready
                    </span>
                </div>
            </div>

            <!-- Grid Daftar Lokasi -->
            <div class="row g-4">
                @forelse($garages as $garage)
                    <div class="col-md-6 col-lg-4">
                        <div class="card-garage h-100 d-flex flex-column overflow-hidden">
                            <div class="position-relative">
                                <img src="{{ $garage->gambar_url }}" alt="{{ $garage->nama_cabang }}" class="garage-thumb" loading="lazy">
                                <span class="position-absolute top-0 end-0 m-3 badge bg-dark border border-warning border-opacity-75 text-yellow">
                                    {{ $garage->kota }}
                                </span>
                            </div>

                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <h5 class="fw-bold text-white mb-2">
                                    <a href="{{ route('lokasi.show', $garage->id) }}" class="text-white text-decoration-none">
                                        {{ $garage->nama_cabang }}
                                    </a>
                                </h5>

                                <p class="text-secondary small mb-2">
                                    <i class="bi bi-geo-alt-fill text-yellow me-1"></i> {{ $garage->alamat }}
                                </p>

                                <div class="text-secondary small mb-3">
                                    <div class="mb-1">
                                        <i class="bi bi-telephone-fill text-yellow me-1"></i> {{ $garage->telepon }}
                                    </div>
                                    <div>
                                        <i class="bi bi-clock-fill text-yellow me-1"></i> {{ $garage->jam_operasional }}
                                    </div>
                                </div>

                                <div class="p-2 rounded small mt-auto mb-3" style="background-color: var(--zg-dark-2); border: 1px solid var(--zg-border);">
                                    <span class="text-secondary d-block" style="font-size: 0.75rem;">Layanan Spesialisasi:</span>
                                    <span class="text-yellow fw-bold">{{ $garage->spesialisasi }}</span>
                                </div>

                                <a href="{{ route('lokasi.show', $garage->id) }}" class="btn btn-garage btn-sm w-100">
                                    <i class="bi bi-eye me-1"></i> Lihat Detail Cabang
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-secondary py-5">
                        <p>Belum ada data cabang yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
