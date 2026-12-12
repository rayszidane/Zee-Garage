@extends('layouts.admin')

@section('title', 'Galeri - Admin Zee Garage')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="text-white fw-bold mb-1">Galeri {{ $companyProfile->nama_perusahaan ?? 'Zee Garage' }}</h3>
        <p class="text-secondary small mb-0">
            Kelola dokumentasi foto workshop, proses dyno tuning, dan layanan bengkel.
        </p>
    </div>
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-garage d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> Tambah Foto
    </a>
</div>

<div class="card-garage p-4">
    <form method="GET" action="{{ route('admin.galleries.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-garage" placeholder="Cari judul atau kategori galeri...">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-garage d-inline-flex align-items-center gap-1">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('q'))
                <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
            @endif
        </div>
    </form>

    <div class="row g-3">
        @forelse($galleries as $item)
            <div class="col-md-6 col-lg-3">
                <div class="card-garage h-100 d-flex flex-column overflow-hidden">
                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" style="height: 170px; width: 100%; object-fit: cover;">
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="mb-2">
                            <span class="badge bg-dark border border-warning border-opacity-50 text-yellow">{{ $item->kategori }}</span>
                        </div>
                        <h6 class="text-white fw-bold mb-1">{{ $item->judul }}</h6>
                        <p class="text-secondary small mb-3 flex-grow-1">
                            {{ Str::limit($item->deskripsi, 80) }}
                        </p>
                        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25">
                            <span class="badge {{ $item->status === 'Tampil' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $item->status }}
                            </span>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.galleries.edit', $item->id) }}" class="btn btn-warning btn-sm fw-semibold text-dark">Edit</a>
                                <form action="{{ route('admin.galleries.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center text-secondary py-5">
                Belum ada foto di galeri.
            </div>
        @endforelse
    </div>
</div>
@endsection
