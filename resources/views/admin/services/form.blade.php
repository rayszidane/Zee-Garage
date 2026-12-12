@extends('layouts.admin')

@section('title', ($service->exists ? 'Edit' : 'Tambah') . ' Layanan - Admin Zee Garage')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">{{ $service->exists ? 'Edit Produk / Layanan' : 'Tambah Produk / Layanan' }}</h3>
        <p class="text-secondary small mb-0">Lengkapi nama layanan, tarif, dan daftar fasilitas servis.</p>
    </div>
    <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="card-garage p-4">
    @if($errors->any())
        <div class="alert alert-danger py-2 small mb-4">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $service->exists ? route('admin.services.update', $service->id) : route('admin.services.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($service->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Nama Layanan <span class="text-yellow">*</span></label>
                <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $service->nama_layanan) }}" class="form-control form-control-garage" placeholder="Contoh: Tune-Up & Carbon Clean" required>
            </div>

            <div class="col-md-3">
                <label class="form-label text-white small fw-semibold">Jenis Layanan <span class="text-yellow">*</span></label>
                <input type="text" name="jenis" value="{{ old('jenis', $service->jenis) }}" class="form-control form-control-garage" placeholder="Contoh: Perawatan Berkala" required>
            </div>

            <div class="col-md-3">
                <label class="form-label text-white small fw-semibold">Status <span class="text-yellow">*</span></label>
                <select name="status" class="form-select form-select-garage" required>
                    <option value="Aktif" {{ old('status', $service->status ?? 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status', $service->status) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Tarif / Harga (Rp) <span class="text-yellow">*</span></label>
                <input type="number" name="harga" min="0" value="{{ old('harga', $service->harga) }}" class="form-control form-control-garage" placeholder="Contoh: 650000" required>
            </div>

            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Gambar Layanan (Opsional)</label>
                <input type="file" name="gambar" class="form-control form-control-garage" accept="image/*">
            </div>

            <div class="col-12">
                <label class="form-label text-white small fw-semibold">Fasilitas & Cakupan Pengerjaan <span class="text-yellow">*</span></label>
                <textarea name="fasilitas" rows="3" class="form-control form-control-garage" placeholder="Contoh: Oli Full Sintetik, Filter Oli OEM, Scan OBD-II..." required>{{ old('fasilitas', $service->fasilitas) }}</textarea>
            </div>

            @if($service->gambar_url)
                <div class="col-12">
                    <label class="form-label text-secondary small d-block">Gambar Saat Ini:</label>
                    <img src="{{ $service->gambar_url }}" alt="{{ $service->nama_layanan }}" class="rounded border border-secondary border-opacity-50" style="height: 100px; object-fit: cover;">
                </div>
            @endif

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-garage px-4">
                    <i class="bi bi-save me-1"></i> {{ $service->exists ? 'Simpan Perubahan' : 'Simpan Layanan' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
