@extends('layouts.admin')

@section('title', ($gallery->exists ? 'Edit' : 'Tambah') . ' Foto Galeri - Admin Zee Garage')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">{{ $gallery->exists ? 'Edit Foto Galeri' : 'Tambah Foto Galeri' }}</h3>
        <p class="text-secondary small mb-0">Unggah dokumentasi workshop atau hasil pengerjaan Zee Garage.</p>
    </div>
    <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary btn-sm">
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

    <form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery->id) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($gallery->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Judul Foto <span class="text-yellow">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $gallery->judul) }}" class="form-control form-control-garage" placeholder="Contoh: Ruang Dyno Test BSD" required>
            </div>

            <div class="col-md-3">
                <label class="form-label text-white small fw-semibold">Kategori <span class="text-yellow">*</span></label>
                <input type="text" name="kategori" value="{{ old('kategori', $gallery->kategori) }}" class="form-control form-control-garage" placeholder="Contoh: Workshop" required>
            </div>

            <div class="col-md-3">
                <label class="form-label text-white small fw-semibold">Status <span class="text-yellow">*</span></label>
                <select name="status" class="form-select form-select-garage" required>
                    <option value="Tampil" {{ old('status', $gallery->status ?? 'Tampil') === 'Tampil' ? 'selected' : '' }}>Tampil</option>
                    <option value="Sembunyi" {{ old('status', $gallery->status) === 'Sembunyi' ? 'selected' : '' }}>Sembunyi</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label text-white small fw-semibold">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" class="form-control form-control-garage" placeholder="Keterangan foto...">{{ old('deskripsi', $gallery->deskripsi) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">
                    Upload File Foto {{ $gallery->exists ? '(Opsional jika tidak diganti)' : '*' }}
                </label>
                <input type="file" name="gambar" class="form-control form-control-garage" accept="image/*" {{ $gallery->exists ? '' : 'required' }}>
                <small class="text-secondary">Format: JPG, PNG, WEBP. Maksimal 2MB.</small>
            </div>

            @if($gallery->gambar_url)
                <div class="col-md-6">
                    <label class="form-label text-secondary small d-block">Foto Saat Ini:</label>
                    <img src="{{ $gallery->gambar_url }}" alt="{{ $gallery->judul }}" class="rounded border border-secondary border-opacity-50" style="height: 120px; object-fit: cover;">
                </div>
            @endif

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-garage px-4">
                    <i class="bi bi-save me-1"></i> {{ $gallery->exists ? 'Simpan Perubahan' : 'Simpan Foto' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
