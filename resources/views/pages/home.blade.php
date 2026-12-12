@extends('layouts.app')

@section('title', 'Beranda - ' . ($profile->nama_perusahaan ?? 'Zee Garage'))

@section('content')
    <!-- 1. HERO BANNER UTAMA -->
    <section class="py-5">
        <div class="container">
            <div class="hero-card p-4 p-md-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <span class="badge bg-yellow text-dark mb-3 px-3 py-2 rounded-pill">
                            <i class="bi bi-shield-check me-1"></i> Official Company Profile {{ $profile->nama_perusahaan ?? 'Zee Garage' }}
                        </span>
                        <h1 class="display-5 fw-bold text-white mb-3">
                            Perawatan &amp; Performa Terbaik <br>
                            Bersama <span class="text-yellow">{{ $profile->nama_perusahaan ?? 'Zee Garage' }}</span>
                        </h1>
                        <p class="text-secondary mb-4 fs-6" style="max-width: 640px;">
                            {{ $profile->tagline ?? 'Performa Maksimal, Perawatan Total untuk Kendaraan Anda' }} — didukung teknisi bersertifikasi, fasilitas diagnostik modern, serta jaringan {{ $totalCabang }} cabang resmi.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('lokasi.index') }}" class="btn btn-garage px-4 py-2 d-inline-flex align-items-center gap-2">
                                <i class="bi bi-geo-alt-fill"></i> Lihat Daftar Lokasi
                            </a>
                            <a href="{{ route('contact') }}" class="btn btn-outline-garage px-4 py-2 d-inline-flex align-items-center gap-2">
                                <i class="bi bi-headset"></i> Hubungi Kami
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card-garage p-4 text-center" style="border: 1px solid var(--zg-border-yellow);">
                            <div class="text-yellow fw-bold display-5 mb-1">{{ $totalCabang }}+</div>
                            <div class="text-white fw-semibold mb-2">Cabang Bengkel Resmi</div>
                            <p class="text-secondary small mb-3">Siap melayani perawatan berkala, tuning, kaki-kaki, dan detailing.</p>
                            <a href="{{ route('about') }}" class="btn btn-outline-garage btn-sm w-100">
                                <i class="bi bi-info-circle me-1"></i> Tentang Perusahaan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. PRODUK & LAYANAN UNGGULAN (DINAMIS DARI ADMIN) -->
    @if($services->isNotEmpty())
        <section class="py-5" style="background-color: var(--zg-dark-1); border-top: 1px solid var(--zg-border); border-bottom: 1px solid var(--zg-border);">
            <div class="container">
                <div class="text-center mb-4">
                    <span class="badge bg-dark border border-warning border-opacity-50 text-yellow mb-2 px-3 py-1">Produk &amp; Layanan</span>
                    <h2 class="text-white fw-bold mb-1">Paket Layanan <span class="text-yellow">{{ $profile->nama_perusahaan ?? 'Zee Garage' }}</span></h2>
                    <p class="text-secondary small mb-0">Layanan bengkel resmi yang dapat dikelola secara dinamis melalui Panel Admin.</p>
                </div>

                <div class="row g-4">
                    @foreach($services as $service)
                        <div class="col-md-6 col-lg-3">
                            <div class="card-garage h-100 d-flex flex-column overflow-hidden">
                                <img src="{{ $service->gambar_url ?? asset('images/seed/cabang-1.jpg') }}" alt="{{ $service->nama_layanan }}" style="height: 150px; width: 100%; object-fit: cover;" loading="lazy">
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="mb-2">
                                        <span class="badge bg-dark border border-warning border-opacity-50 text-yellow">{{ $service->jenis }}</span>
                                    </div>
                                    <h6 class="text-white fw-bold mb-2">{{ $service->nama_layanan }}</h6>
                                    <div class="text-yellow fw-bold fs-5 mb-2">{{ $service->harga_formatted }}</div>
                                    <p class="text-secondary small mb-0 flex-grow-1">{{ $service->fasilitas }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 3. ARTIKEL & BERITA TERBARU (DINAMIS DARI ADMIN) -->
    @if($articles->isNotEmpty())
        <section class="py-5">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-end mb-4">
                    <div>
                        <div class="section-subtitle mb-1">Berita &amp; Edukasi Otomotif</div>
                        <h2 class="text-white fw-bold mb-0">Artikel Terbaru</h2>
                    </div>
                </div>

                <div class="row g-4">
                    @foreach($articles as $article)
                        <div class="col-md-4">
                            <div class="card-garage h-100 d-flex flex-column overflow-hidden">
                                @if($article->gambar_url)
                                    <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}" class="garage-thumb" loading="lazy">
                                @endif
                                <div class="p-4 d-flex flex-column flex-grow-1">
                                    <div class="mb-2">
                                        <span class="badge bg-yellow text-dark">{{ $article->kategori }}</span>
                                    </div>
                                    <h5 class="text-white fw-bold mb-2">{{ $article->judul }}</h5>
                                    <p class="text-secondary small mb-3 flex-grow-1">{{ Str::limit($article->ringkasan, 110) }}</p>
                                    <a href="{{ route('article.show', $article->slug) }}" class="btn btn-outline-garage btn-sm mt-auto">
                                        Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- 4. GALERI WORKSHOP (DINAMIS DARI ADMIN) -->
    @if($galleries->isNotEmpty())
        <section class="py-5" style="background-color: var(--zg-dark-1); border-top: 1px solid var(--zg-border);">
            <div class="container">
                <div class="text-center mb-4">
                    <div class="section-subtitle mb-1">Dokumentasi Bengkel</div>
                    <h2 class="text-white fw-bold mb-0">Galeri <span class="text-yellow">{{ $profile->nama_perusahaan ?? 'Zee Garage' }}</span></h2>
                </div>

                <div class="row g-4">
                    @foreach($galleries as $photo)
                        <div class="col-md-6 col-lg-3">
                            <div class="card-garage h-100 overflow-hidden d-flex flex-column">
                                <img src="{{ $photo->gambar_url }}" alt="{{ $photo->judul }}" style="height: 180px; width: 100%; object-fit: cover;" loading="lazy">
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <span class="badge bg-dark border border-warning border-opacity-50 text-yellow align-self-start mb-2">{{ $photo->kategori }}</span>
                                    <h6 class="text-white fw-bold mb-1">{{ $photo->judul }}</h6>
                                    <p class="text-secondary small mb-0">{{ Str::limit($photo->deskripsi, 80) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
