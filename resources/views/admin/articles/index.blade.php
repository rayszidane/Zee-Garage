@extends('layouts.admin')

@section('title', 'Artikel & Berita - Admin Zee Garage')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="text-white fw-bold mb-1">Artikel & Berita {{ $companyProfile->nama_perusahaan ?? 'Zee Garage' }}</h3>
        <p class="text-secondary small mb-0">
            Kelola berita otomotif, tips perawatan kendaraan, dan pengumuman bengkel.
        </p>
    </div>
    <a href="{{ route('admin.articles.create') }}" class="btn btn-garage d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> Tambah Artikel
    </a>
</div>

<div class="card-garage p-4">
    <form method="GET" action="{{ route('admin.articles.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-garage" placeholder="Cari judul atau kategori artikel...">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-garage d-inline-flex align-items-center gap-1">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('q'))
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-garage table-hover">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 85px;">Gambar</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Ringkasan</th>
                    <th>Status</th>
                    <th style="width: 145px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($articles as $index => $article)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <img src="{{ $article->gambar_url ?? asset('images/seed/cabang-2.jpg') }}" alt="{{ $article->judul }}" class="rounded" style="width: 68px; height: 46px; object-fit: cover;">
                        </td>
                        <td class="fw-bold text-white">{{ $article->judul }}</td>
                        <td>
                            <span class="badge bg-dark border border-warning border-opacity-50 text-yellow">
                                {{ $article->kategori }}
                            </span>
                        </td>
                        <td class="text-secondary small">{{ Str::limit($article->ringkasan, 75) }}</td>
                        <td>
                            <span class="badge {{ $article->status === 'Published' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $article->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.articles.edit', $article->id) }}" class="btn btn-warning btn-sm fw-semibold text-dark">Edit</a>
                                <form action="{{ route('admin.articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Belum ada artikel.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
