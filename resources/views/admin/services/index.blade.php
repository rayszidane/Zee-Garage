@extends('layouts.admin')

@section('title', 'Produk & Layanan - Admin Zee Garage')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
    <div>
        <h3 class="text-white fw-bold mb-1">Produk &amp; Layanan {{ $companyProfile->nama_perusahaan ?? 'Zee Garage' }}</h3>
        <p class="text-secondary small mb-0">
            Kelola paket servis bengkel, tarif harga, dan fasilitas layanan Zee Garage.
        </p>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn btn-garage d-inline-flex align-items-center gap-1">
        <i class="bi bi-plus-lg"></i> Tambah Layanan
    </a>
</div>

<div class="card-garage p-4">
    <form method="GET" action="{{ route('admin.services.index') }}" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-garage" placeholder="Cari layanan atau fasilitas...">
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-garage d-inline-flex align-items-center gap-1">
                <i class="bi bi-search"></i> Cari
            </button>
            @if(request('q'))
                <a href="{{ route('admin.services.index') }}" class="btn btn-outline-secondary ms-1">Reset</a>
            @endif
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-garage table-hover">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 85px;">Gambar</th>
                    <th>Nama Layanan</th>
                    <th>Jenis</th>
                    <th>Tarif / Harga</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th style="width: 145px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $index => $service)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            <img src="{{ $service->gambar_url ?? asset('images/seed/cabang-1.jpg') }}" alt="{{ $service->nama_layanan }}" class="rounded" style="width: 68px; height: 46px; object-fit: cover;">
                        </td>
                        <td class="fw-bold text-white">{{ $service->nama_layanan }}</td>
                        <td>
                            <span class="badge bg-dark border border-warning border-opacity-50 text-yellow">
                                {{ $service->jenis }}
                            </span>
                        </td>
                        <td class="text-yellow fw-bold text-nowrap">{{ $service->harga_formatted }}</td>
                        <td class="text-secondary small">{{ $service->fasilitas }}</td>
                        <td>
                            <span class="badge {{ $service->status === 'Aktif' ? 'bg-success' : 'bg-secondary' }}">
                                {{ $service->status }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.services.edit', $service->id) }}" class="btn btn-warning btn-sm fw-semibold text-dark">Edit</a>
                                <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Hapus layanan {{ $service->nama_layanan }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-secondary py-4">Belum ada layanan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
