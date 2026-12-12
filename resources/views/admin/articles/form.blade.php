@extends('layouts.admin')

@section('title', ($article->exists ? 'Edit' : 'Tambah') . ' Artikel - Admin Zee Garage')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="text-white fw-bold mb-1">{{ $article->exists ? 'Edit Artikel' : 'Tambah Artikel Baru' }}</h3>
        <p class="text-secondary small mb-0">Isi detail berita atau tips perawatan kendaraan.</p>
    </div>
    <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary btn-sm">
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

    <form action="{{ $article->exists ? route('admin.articles.update', $article->id) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if($article->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Judul Artikel <span class="text-yellow">*</span></label>
                <input type="text" name="judul" value="{{ old('judul', $article->judul) }}" class="form-control form-control-garage" placeholder="Masukkan judul artikel..." required>
            </div>

            <div class="col-md-3">
                <label class="form-label text-white small fw-semibold">Kategori <span class="text-yellow">*</span></label>
                <input type="text" name="kategori" value="{{ old('kategori', $article->kategori) }}" class="form-control form-control-garage" placeholder="Contoh: Tips Perawatan" required>
            </div>

            <div class="col-md-3">
                <label class="form-label text-white small fw-semibold">Status <span class="text-yellow">*</span></label>
                <select name="status" class="form-select form-select-garage" required>
                    <option value="Published" {{ old('status', $article->status ?? 'Published') === 'Published' ? 'selected' : '' }}>Published</option>
                    <option value="Draft" {{ old('status', $article->status) === 'Draft' ? 'selected' : '' }}>Draft</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label text-white small fw-semibold">Ringkasan Singkat <span class="text-yellow">*</span></label>
                <textarea name="ringkasan" rows="2" class="form-control form-control-garage" placeholder="Ringkasan singkat artikel..." required>{{ old('ringkasan', $article->ringkasan) }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label text-white small fw-semibold">Isi Artikel Lengkap <span class="text-yellow">*</span></label>
                <textarea name="konten" rows="6" class="form-control form-control-garage" placeholder="Tuliskan konten lengkap artikel..." required>{{ old('konten', $article->konten) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Upload Gambar Artikel (Opsional)</label>
                <input type="file" name="gambar" class="form-control form-control-garage" accept="image/*">
                <small class="text-secondary">Format: JPG, PNG, WEBP. Maksimal 2MB.</small>
            </div>

            @if($article->gambar_url)
                <div class="col-md-6">
                    <label class="form-label text-secondary small d-block">Gambar Saat Ini:</label>
                    <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}" class="rounded border border-secondary border-opacity-50" style="height: 110px; object-fit: cover;">
                </div>
            @endif

            <div class="col-12 pt-3">
                <button type="submit" class="btn btn-garage px-4">
                    <i class="bi bi-save me-1"></i> {{ $article->exists ? 'Simpan Perubahan' : 'Simpan Artikel' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
