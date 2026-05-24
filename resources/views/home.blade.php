@extends('layouts.app')

@section('title', 'Beranda - SIREDI')

@section('content')
<!-- Hero Section -->
<div class="row mb-5">
    <div class="col-lg-12">
        <div class="bg-light p-5 rounded-lg shadow-sm" style="background: linear-gradient(135deg, #0b5345 0%, #20c997 100%); color: white;">
            <h1 class="display-4 fw-bold mb-3">SIREDI</h1>
            <p class="lead mb-4">Sistem Informasi Repositori Digital<br>Universitas Muhammadiyah Lampung</p>
            
            <!-- Search Form -->
            <form method="GET" action="{{ route('home') }}" class="mb-0">
                <div class="input-group input-group-lg">
                    <input type="text" class="form-control" name="search" placeholder="Cari judul, penulis, atau topik..." 
                        value="{{ request('search') }}" aria-label="Search documents">
                    <button class="btn btn-light" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="row">
    <!-- Sidebar Filter -->
    <div class="col-lg-3 mb-4">
        <div class="sidebar">
            <h5 class="mb-4">
                <i class="fas fa-filter"></i> Filter
            </h5>

            <!-- Category Filter -->
            <div class="mb-4">
                <h6 class="fw-bold">Kategori</h6>
                <form method="GET" action="{{ route('home') }}">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="year" value="{{ request('year') }}">
                    @forelse($categories as $category)
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="category" 
                                id="category_{{ $category->id }}" value="{{ $category->id }}"
                                @if(request('category') == $category->id) checked @endif
                                onchange="this.form.submit()">
                            <label class="form-check-label" for="category_{{ $category->id }}">
                                {{ $category->name }}
                                <span class="badge bg-secondary">{{ $category->documents_count }}</span>
                            </label>
                        </div>
                    @empty
                        <p class="text-muted">Tidak ada kategori</p>
                    @endforelse
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="radio" name="category" id="category_all" 
                            value="" @if(!request('category')) checked @endif onchange="this.form.submit()">
                        <label class="form-check-label" for="category_all">
                            Semua Kategori
                        </label>
                    </div>
                </form>
            </div>

            <!-- Top Keywords -->
            <div class="mb-4">
                <h6 class="fw-bold">Top Keywords</h6>
                <div class="d-flex flex-wrap gap-2">
                    @forelse($topKeywords as $keyword => $count)
                        <a href="{{ route('home', ['search' => $keyword]) }}" class="badge bg-primary-light text-dark">
                            {{ $keyword }} ({{ $count }})
                        </a>
                    @empty
                        <p class="text-muted">Belum ada keyword</p>
                    @endforelse
                </div>
            </div>

            <!-- Year Filter -->
            <div class="mb-4">
                <h6 class="fw-bold">Tahun Publikasi</h6>
                <form method="GET" action="{{ route('home') }}" class="d-flex gap-2">
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    <input type="number" class="form-control form-control-sm" name="year" 
                        placeholder="YYYY" value="{{ request('year') }}" min="1900" max="{{ now()->year }}">
                    <button type="submit" class="btn btn-sm btn-primary">Go</button>
                </form>
            </div>

            <!-- Reset Filter -->
            <div>
                <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary w-100">
                    <i class="fas fa-redo"></i> Reset Filter
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-9">
        <!-- Results Info -->
        <div class="mb-4">
            <h4>
                @if(request('search'))
                    Hasil pencarian: <strong>"{{ request('search') }}"</strong>
                @else
                    Semua Dokumen
                @endif
                <span class="badge bg-primary">{{ $documents->total() }}</span>
            </h4>
        </div>

        <!-- Documents Grid -->
        <div class="row">
            @forelse($documents as $document)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <span class="badge bg-primary mb-2">{{ $document->category->name }}</span>
                            <h5 class="card-title">
                                <a href="{{ route('documents.show', $document->slug) }}" class="text-decoration-none">
                                    {{ Str::limit($document->title, 80) }}
                                </a>
                            </h5>
                            <p class="card-text text-muted small">
                                <i class="fas fa-user"></i> {{ $document->user->name ?? 'Unknown' }}
                            </p>
                            <p class="card-text small">
                                {{ Str::limit($document->abstract, 120) }}
                            </p>
                            <div class="d-flex justify-content-between align-items-center small text-muted">
                                <span>
                                    <i class="fas fa-calendar"></i> {{ $document->publication_year ?? 'N/A' }}
                                </span>
                                <span>
                                    <i class="fas fa-download"></i> {{ $document->download_count }}
                                </span>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <a href="{{ route('documents.show', $document->slug) }}" class="btn btn-sm btn-primary w-100">
                                <i class="fas fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info" role="alert">
                        <i class="fas fa-info-circle"></i>
                        <strong>Tidak ada dokumen</strong> yang sesuai dengan kriteria pencarian Anda.
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($documents->hasPages())
            <div class="mt-5">
                {{ $documents->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('css')
<style>
    .badge.bg-primary-light {
        background-color: rgba(30, 58, 138, 0.1) !important;
    }
</style>
@endsection
