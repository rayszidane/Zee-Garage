@extends('layouts.admin')

@section('title', 'Data Cabang - Admin Zee Garage')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="text-white fw-bold mb-1">Data Cabang & Lokasi {{ $companyProfile->nama_perusahaan ?? 'Zee Garage' }}</h3>
        <p class="text-secondary small mb-0">
            Kelola daftar lokasi cabang bengkel, spesialisasi, dan cetak laporan PDF.
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.garages.export-pdf') }}" target="_blank" class="btn btn-outline-garage d-inline-flex align-items-center gap-1">
            <i class="bi bi-file-earmark-pdf-fill"></i> Export PDF
        </a>
        <a href="{{ route('admin.garages.create') }}" class="btn btn-garage d-inline-flex align-items-center gap-1">
            <i class="bi bi-plus-lg"></i> Tambah Cabang
        </a>
    </div>
</div>

<div class="card-garage p-4">
    <!-- Pencarian -->
    <form method="GET" action="{{ route('admin.garages.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-garage" placeholder="Cari cabang, kota, atau spesialisasi...">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-garage d-inline-flex align-items-center gap-1">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('q'))
                <a href="{{ route('admin.garages.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-garage table-hover">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 90px;">Gambar</th>
                    <th>Nama Cabang</th>
                    <th>Kota & Telepon</th>
                    <th>Spesialisasi</th>
                    <th>Status</th>
                    <th style="width: 150px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($garages as $index => $garage)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <img src="{{ $garage->gambar_url ?: asset('images/seed/cabang-1.jpg') }}" alt="{{ $garage->nama_cabang }}" class="rounded" style="width: 72px; height: 48px; object-fit: cover;">
                        </td>
                        <td>
                            <div class="fw-bold text-white">{{ $garage->nama_cabang }}</div>
                            <small class="text-secondary">{{ Str::limit($garage->alamat, 50) }}</small>
                        </td>
                        <td>
                            <span class="badge bg-dark border border-warning border-opacity-50 text-yellow mb-1">{{ $garage->kota }}</span>
                            <div class="small text-secondary">{{ $garage->telepon }}</div>
                        </td>
                        <td>
                            <span class="text-white small">{{ $garage->spesialisasi }}</span>
                            <div class="text-secondary" style="font-size: 0.78rem;">{{ $garage->jam_operasional }}</div>
                        </td>
                        <td>
                            <span class="badge {{ $garage->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $garage->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.garages.edit', $garage->id) }}" class="btn btn-warning btn-sm fw-semibold text-dark">
                                    Edit
                                </a>
                                <form action="{{ route('admin.garages.destroy', $garage->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus cabang {{ $garage->nama_cabang }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary py-4">Belum ada data cabang.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
