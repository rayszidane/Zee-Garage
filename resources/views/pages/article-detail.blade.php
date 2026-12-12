@extends('layouts.app')

@section('title', $article->judul . ' - Zee Garage')

@section('content')
<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card-garage overflow-hidden">
                @if($article->gambar_url)
                    <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}" class="w-100" style="max-height: 380px; object-fit: cover;">
                @endif
                <div class="p-4 p-md-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-yellow text-dark">{{ $article->kategori }}</span>
                        <span class="text-secondary small">{{ $article->created_at->format('d M Y') }}</span>
                    </div>
                    <h2 class="text-white fw-bold mb-3">{{ $article->judul }}</h2>
                    <p class="text-yellow small fw-semibold mb-4">{{ $article->ringkasan }}</p>
                    <div class="text-secondary" style="line-height: 1.8; white-space: pre-line;">
                        {{ $article->konten }}
                    </div>

                    <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
                        <a href="{{ route('home') }}" class="btn btn-outline-garage btn-sm">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card-garage p-4">
                <h5 class="text-white fw-bold mb-3">Artikel Lainnya</h5>
                <div class="d-flex flex-column gap-3">
                    @forelse($otherArticles as $item)
                        <a href="{{ route('article.show', $item->slug) }}" class="text-decoration-none p-2 rounded" style="background: var(--zg-dark-2); border: 1px solid var(--zg-border);">
                            <span class="badge bg-dark text-yellow mb-1">{{ $item->kategori }}</span>
                            <div class="text-white fw-semibold small">{{ $item->judul }}</div>
                        </a>
                    @empty
                        <p class="text-secondary small mb-0">Belum ada artikel lainnya.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
