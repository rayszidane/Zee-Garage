@extends('layouts.admin')

@section('title', ($garage->exists ? 'Edit' : 'Tambah') . ' Cabang - Admin Zee Garage')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">{{ $garage->exists ? 'Edit Data Cabang' : 'Tambah Data Cabang' }}</h3>
        <p class="text-secondary small mb-0">Lengkapi informasi lokasi cabang bengkel Zee Garage.</p>
    </div>
    <a href="{{ route('admin.garages.index') }}" class="btn btn-outline-secondary btn-sm">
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

    <form action="{{ $garage->exists ? route('admin.garages.update', $garage->id) : route('admin.garages.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($garage->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Nama Cabang <span class="text-yellow">*</span></label>
                <input type="text" name="nama_cabang" value="{{ old('nama_cabang', $garage->nama_cabang) }}" class="form-control form-control-garage" placeholder="Contoh: Zee Garage BSD City" required>
            </div>

            <div class="col-md-3">
                <label class="form-label text-white small fw-semibold">Kota / Wilayah <span class="text-yellow">*</span></label>
                <input type="text" name="kota" value="{{ old('kota', $garage->kota) }}" class="form-control form-control-garage" placeholder="Contoh: Tangerang Selatan" required>
            </div>

            <div class="col-md-3">
                <label class="form-label text-white small fw-semibold">Status Operasional <span class="text-yellow">*</span></label>
                <select name="status" class="form-select form-select-garage" required>
                    <option value="Aktif" {{ old('status', $garage->status ?? 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Nonaktif" {{ old('status', $garage->status) === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label text-white small fw-semibold">Nomor Telepon / WA <span class="text-yellow">*</span></label>
                <input type="text" name="telepon" value="{{ old('telepon', $garage->telepon) }}" class="form-control form-control-garage" placeholder="0811-9876-001" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-white small fw-semibold">Jam Operasional <span class="text-yellow">*</span></label>
                <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $garage->jam_operasional) }}" class="form-control form-control-garage" placeholder="08.00 - 18.00 WIB" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-white small fw-semibold">Spesialisasi Layanan <span class="text-yellow">*</span></label>
                <input type="text" name="spesialisasi" value="{{ old('spesialisasi', $garage->spesialisasi) }}" class="form-control form-control-garage" placeholder="Contoh: Supercar & ECU Remapping" required>
            </div>

            <div class="col-12">
                <label class="form-label text-white small fw-semibold">Alamat Lengkap <span class="text-yellow">*</span></label>
                <textarea name="alamat" rows="2" class="form-control form-control-garage" placeholder="Alamat lengkap cabang..." required>{{ old('alamat', $garage->alamat) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">
                    Upload Foto Cabang {{ $garage->exists ? '(Opsional jika tidak diganti)' : '*' }}
                </label>
                <input type="file" name="gambar" class="form-control form-control-garage" accept="image/*" {{ $garage->exists ? '' : 'required' }}>
                <small class="text-secondary">Format: JPG, PNG, WEBP. Maksimal 2MB.</small>
            </div>

            @if($garage->gambar_url)
                <div class="col-md-6">
                    <label class="form-label text-secondary small d-block">Foto Saat Ini:</label>
                    <img src="{{ $garage->gambar_url }}" alt="{{ $garage->nama_cabang }}" class="rounded border border-secondary border-opacity-50" style="height: 110px; object-fit: cover;">
                </div>
            @endif

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-garage px-4">
                    <i class="bi bi-save me-1"></i> {{ $garage->exists ? 'Simpan Perubahan' : 'Simpan Cabang' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
