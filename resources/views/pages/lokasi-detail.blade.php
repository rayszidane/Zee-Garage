@extends('layouts.app')

@section('title', $garage->nama_cabang . ' - Detail Cabang Zee Garage')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <!-- Foto Cabang -->
        <div class="col-lg-6">
            <div class="card-garage overflow-hidden">
                <img src="{{ $garage->gambar_url }}" alt="{{ $garage->nama_cabang }}" class="img-fluid w-100" style="max-height: 380px; object-fit: cover;">
            </div>
        </div>

        <!-- Informasi Cabang -->
        <div class="col-lg-6">
            <div class="card-garage p-4 h-100">
                <div class="mb-2 d-flex gap-2">
                    <span class="badge bg-yellow text-dark">{{ $garage->kota }}</span>
                    <span class="badge {{ $garage->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">{{ $garage->status }}</span>
                </div>

                <h2 class="text-white fw-bold mb-3">{{ $garage->nama_cabang }}</h2>

                <div class="d-flex flex-column gap-3 mb-4">
                    <div>
                        <small class="text-secondary d-block">Alamat Lengkap:</small>
                        <span class="text-white"><i class="bi bi-geo-alt-fill text-yellow me-1"></i> {{ $garage->alamat }}</span>
                    </div>

                    <div>
                        <small class="text-secondary d-block">Nomor Telepon:</small>
                        <span class="text-yellow fw-bold"><i class="bi bi-telephone-fill text-yellow me-1"></i> {{ $garage->telepon }}</span>
                    </div>

                    <div>
                        <small class="text-secondary d-block">Jam Operasional:</small>
                        <span class="text-white"><i class="bi bi-clock-fill text-yellow me-1"></i> {{ $garage->jam_operasional }}</span>
                    </div>

                    <div class="p-3 rounded" style="background-color: var(--zg-dark-2); border: 1px solid var(--zg-border);">
                        <small class="text-secondary d-block">Layanan Spesialisasi:</small>
                        <span class="text-yellow fw-bold">{{ $garage->spesialisasi }}</span>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="{{ route('lokasi.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Lokasi
                    </a>
                    <a href="{{ route('contact') }}" class="btn btn-garage">
                        <i class="bi bi-chat-dots me-1"></i> Hubungi Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
