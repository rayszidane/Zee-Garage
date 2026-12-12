@extends('layouts.admin')

@section('title', 'Dashboard Admin - Zee Garage')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="text-white fw-bold mb-1">Dashboard Admin {{ $profile->nama_perusahaan ?? 'Zee Garage' }}</h3>
        <p class="text-secondary small mb-0">
            Ringkasan jumlah data sistem Company Profile {{ $profile->nama_perusahaan ?? 'Zee Garage' }}.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.garages.export-pdf') }}" target="_blank" class="btn btn-outline-garage btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-file-earmark-pdf-fill"></i> Cetak Report PDF
        </a>
        <a href="{{ route('admin.garages.create') }}" class="btn btn-garage btn-sm d-inline-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i> Tambah Cabang
        </a>
    </div>
</div>

<!-- Ringkasan Jumlah Data -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card-garage p-3 h-100" style="border-left: 4px solid var(--zg-yellow);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-white small fw-semibold">Data Cabang / Lokasi</div>
                    <div class="display-6 fw-bold text-yellow mt-1">{{ $stats['garages'] }}</div>
                </div>
                <span class="p-2 rounded bg-yellow text-dark"><i class="bi bi-geo-alt-fill fs-5"></i></span>
            </div>
            <a href="{{ route('admin.garages.index') }}" class="text-yellow small text-decoration-none d-inline-block mt-2 fw-semibold">
                Kelola Cabang <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card-garage p-3 h-100" style="border-left: 4px solid var(--zg-yellow);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-white small fw-semibold">Artikel / Berita</div>
                    <div class="display-6 fw-bold text-yellow mt-1">{{ $stats['articles'] }}</div>
                </div>
                <span class="p-2 rounded bg-yellow text-dark"><i class="bi bi-newspaper fs-5"></i></span>
            </div>
            <a href="{{ route('admin.articles.index') }}" class="text-yellow small text-decoration-none d-inline-block mt-2 fw-semibold">
                Kelola Artikel <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card-garage p-3 h-100" style="border-left: 4px solid var(--zg-yellow);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-white small fw-semibold">Produk / Layanan</div>
                    <div class="display-6 fw-bold text-yellow mt-1">{{ $stats['services'] }}</div>
                </div>
                <span class="p-2 rounded bg-yellow text-dark"><i class="bi bi-grid-fill fs-5"></i></span>
            </div>
            <a href="{{ route('admin.services.index') }}" class="text-yellow small text-decoration-none d-inline-block mt-2 fw-semibold">
                Kelola Layanan <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card-garage p-3 h-100" style="border-left: 4px solid var(--zg-yellow);">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="text-white small fw-semibold">Foto Galeri</div>
                    <div class="display-6 fw-bold text-yellow mt-1">{{ $stats['galleries'] }}</div>
                </div>
                <span class="p-2 rounded bg-yellow text-dark"><i class="bi bi-images fs-5"></i></span>
            </div>
            <a href="{{ route('admin.galleries.index') }}" class="text-yellow small text-decoration-none d-inline-block mt-2 fw-semibold">
                Kelola Galeri <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<!-- Data Cabang Terbaru (Simpel & Jelas) -->
<div class="card-garage p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="text-white fw-bold mb-0">Data Cabang Terbaru</h5>
        <a href="{{ route('admin.garages.index') }}" class="btn btn-outline-garage btn-sm">Lihat Semua</a>
    </div>
    <div class="table-responsive">
        <table class="table table-garage table-hover mb-0">
            <thead>
                <tr>
                    <th style="width: 85px;">Gambar</th>
                    <th>Nama Cabang</th>
                    <th>Kota</th>
                    <th>Spesialisasi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentGarages as $g)
                    <tr>
                        <td>
                            <img src="{{ $g->gambar_url }}" alt="{{ $g->nama_cabang }}" class="rounded" style="width: 64px; height: 42px; object-fit: cover;">
                        </td>
                        <td class="fw-bold text-white">{{ $g->nama_cabang }}</td>
                        <td class="text-light">{{ $g->kota }}</td>
                        <td class="text-yellow fw-semibold">{{ $g->spesialisasi }}</td>
                        <td>
                            <span class="badge {{ $g->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $g->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-secondary py-3">Belum ada data cabang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
