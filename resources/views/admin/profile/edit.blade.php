@extends('layouts.admin')

@section('title', 'Profil Perusahaan - Admin Zee Garage')

@section('content')
<div class="mb-4">
    <h3 class="text-white fw-bold mb-1">Profil Perusahaan {{ $profile->nama_perusahaan ?? 'Zee Garage' }}</h3>
    <p class="text-secondary small mb-0">
        Kelola informasi identitas, visi misi, dan kontak resmi perusahaan.
    </p>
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

    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Nama Perusahaan <span class="text-yellow">*</span></label>
                <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $profile->nama_perusahaan) }}" class="form-control form-control-garage" required>
            </div>

            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Tagline <span class="text-yellow">*</span></label>
                <input type="text" name="tagline" value="{{ old('tagline', $profile->tagline) }}" class="form-control form-control-garage" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-white small fw-semibold">Telepon / WhatsApp <span class="text-yellow">*</span></label>
                <input type="text" name="telepon" value="{{ old('telepon', $profile->telepon) }}" class="form-control form-control-garage" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-white small fw-semibold">Email Resmi <span class="text-yellow">*</span></label>
                <input type="email" name="email" value="{{ old('email', $profile->email) }}" class="form-control form-control-garage" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-white small fw-semibold">Logo Perusahaan (Opsional)</label>
                <input type="file" name="logo" class="form-control form-control-garage" accept="image/*">
            </div>

            @if($profile->logo_url)
                <div class="col-12">
                    <label class="form-label text-secondary small d-block">Logo Saat Ini:</label>
                    <img src="{{ $profile->logo_url }}" alt="Logo Perusahaan" class="rounded bg-dark p-1 border border-secondary border-opacity-50" style="max-height: 64px;">
                </div>
            @endif

            <div class="col-md-8">
                <label class="form-label text-white small fw-semibold">Alamat Kantor Pusat / Workshop Utama <span class="text-yellow">*</span></label>
                <input type="text" name="alamat" value="{{ old('alamat', $profile->alamat) }}" class="form-control form-control-garage" required>
            </div>

            <div class="col-md-4">
                <label class="form-label text-white small fw-semibold">Jam Operasional <span class="text-yellow">*</span></label>
                <input type="text" name="jam_operasional" value="{{ old('jam_operasional', $profile->jam_operasional) }}" class="form-control form-control-garage" required>
            </div>

            <div class="col-12">
                <label class="form-label text-white small fw-semibold">Tentang Perusahaan <span class="text-yellow">*</span></label>
                <textarea name="tentang" rows="4" class="form-control form-control-garage" required>{{ old('tentang', $profile->tentang) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Visi <span class="text-yellow">*</span></label>
                <textarea name="visi" rows="4" class="form-control form-control-garage" required>{{ old('visi', $profile->visi) }}</textarea>
            </div>

            <div class="col-md-6">
                <label class="form-label text-white small fw-semibold">Misi <span class="text-yellow">*</span></label>
                <textarea name="misi" rows="4" class="form-control form-control-garage" placeholder="Pisahkan setiap poin misi dengan baris baru..." required>{{ old('misi', $profile->misi) }}</textarea>
            </div>

            <div class="col-12 pt-2">
                <button type="submit" class="btn btn-garage px-4">
                    <i class="bi bi-check-circle me-1"></i> Simpan Profil Perusahaan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
