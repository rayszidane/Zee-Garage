@extends('layouts.app')

@section('title', 'Kontak - ' . ($profile->nama_perusahaan ?? 'Zee Garage'))

@section('content')
<section class="py-5">
    <div class="container">
        <!-- Header Banner -->
        <div class="hero-card p-4 p-md-5 text-center mb-4">
            <span class="badge bg-dark border border-warning border-opacity-50 text-yellow mb-2 px-3 py-1 rounded-pill">
                <i class="bi bi-headset me-1"></i> Customer Care
            </span>
            <h1 class="fw-bold text-white mb-2">
                Pusat Layanan &amp; <span class="text-yellow">Kontak Kami</span>
            </h1>
            <p class="text-secondary mx-auto small mb-0" style="max-width: 580px;">
                Hubungi tim resmi {{ $profile->nama_perusahaan ?? 'Zee Garage' }} untuk informasi perawatan kendaraan, estimasi biaya, atau booking jadwal servis.
            </p>
        </div>

        <div class="row g-4">
            <!-- Formulir Kontak -->
            <div class="col-lg-7">
                <div class="card-garage p-4 h-100">
                    <h5 class="text-white fw-bold mb-1">
                        <i class="bi bi-envelope-fill text-yellow me-1"></i> Kirim Pesan Langsung
                    </h5>
                    <p class="text-secondary small mb-4">Tinggalkan pesan Anda, tim kami akan merespons secepatnya.</p>

                    @if ($errors->any())
                        <div class="alert alert-danger py-2 small mb-3">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-white small mb-1">Nama Lengkap</label>
                                <input type="text" name="nama" value="{{ old('nama') }}" class="form-control form-control-garage" placeholder="Nama Anda" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-white small mb-1">Nomor WhatsApp / HP</label>
                                <input type="text" name="telepon" value="{{ old('telepon') }}" class="form-control form-control-garage" placeholder="08xxxxxxxxxx" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-white small mb-1">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-garage" placeholder="nama@email.com" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label text-white small mb-1">Cabang Tujuan</label>
                                <select name="cabang_tujuan" class="form-select form-select-garage" required>
                                    <option value="" disabled selected>Pilih cabang...</option>
                                    @foreach($cabangs as $c)
                                        <option value="{{ $c->nama_cabang }}" {{ old('cabang_tujuan') == $c->nama_cabang ? 'selected' : '' }}>
                                            {{ $c->nama_cabang }} ({{ $c->kota }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-white small mb-1">Pesan / Pertanyaan Anda</label>
                                <textarea name="pesan" rows="4" class="form-control form-control-garage" placeholder="Tuliskan pesan Anda..." required>{{ old('pesan') }}</textarea>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-garage w-100 py-2">
                                    <i class="bi bi-send-fill me-1"></i> Kirim Pesan Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Informasi Kantor Pusat (Dinamis dari Profil Perusahaan) -->
            <div class="col-lg-5">
                <div class="card-garage p-4 h-100" style="border: 1px solid var(--zg-yellow);">
                    <h5 class="text-white fw-bold mb-4">
                        <i class="bi bi-geo-alt-fill text-yellow me-1"></i> Kantor Pusat {{ $profile->nama_perusahaan ?? 'Zee Garage' }}
                    </h5>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex gap-3">
                            <i class="bi bi-building text-yellow fs-5"></i>
                            <div>
                                <small class="text-white fw-semibold d-block">Alamat Workshop Utama:</small>
                                <span class="text-secondary small">{{ $profile->alamat ?? 'Jl. BSD Grand Boulevard Kav. Commercial No. 01, BSD City, Tangerang Selatan' }}</span>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <i class="bi bi-telephone-fill text-yellow fs-5"></i>
                            <div>
                                <small class="text-white fw-semibold d-block">Telepon / Call Center:</small>
                                <span class="text-yellow small fw-bold">{{ $profile->telepon ?? '+62 811-9876-001' }}</span>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <i class="bi bi-envelope-fill text-yellow fs-5"></i>
                            <div>
                                <small class="text-white fw-semibold d-block">Email Resmi Perusahaan:</small>
                                <span class="text-secondary small">{{ $profile->email ?? 'cs@zeegarage.co.id' }}</span>
                            </div>
                        </div>

                        <div class="d-flex gap-3">
                            <i class="bi bi-clock-fill text-yellow fs-5"></i>
                            <div>
                                <small class="text-white fw-semibold d-block">Jam Operasional:</small>
                                <span class="text-secondary small">{{ $profile->jam_operasional ?? 'Senin - Sabtu: 08.00 - 18.00 WIB' }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="p-3 rounded text-center mt-auto" style="background: var(--zg-dark-2); border: 1px solid var(--zg-border);">
                        <span class="badge bg-success me-2">Online</span>
                        <span class="text-secondary small">Layanan Customer Service {{ $profile->nama_perusahaan ?? 'Zee Garage' }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
