@extends('layouts.app')

@section('title', $document->title)

@section('content')
<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-body">
                <!-- Breadcrumb -->
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('home', ['category' => $document->category_id]) }}">
                                {{ $document->category->name }}
                            </a>
                        </li>
                        <li class="breadcrumb-item active">{{ Str::limit($document->title, 50) }}</li>
                    </ol>
                </nav>

                <!-- Document Title -->
                <h1 class="mb-3">{{ $document->title }}</h1>

                <!-- Document Info -->
                <div class="row mb-4 text-muted small">
                    <div class="col-md-6">
                        <p>
                            <i class="fas fa-user"></i>
                            <strong>Penulis:</strong> {{ $document->authors ?? 'N/A' }}
                        </p>
                        <p>
                            <i class="fas fa-user-circle"></i>
                            <strong>Pembuat:</strong> {{ $document->user->name }}
                        </p>
                        <p>
                            <i class="fas fa-calendar"></i>
                            <strong>Tahun Publikasi:</strong> {{ $document->publication_year ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p>
                            <i class="fas fa-folder"></i>
                            <strong>Kategori:</strong>
                            <a href="{{ route('home', ['category' => $document->category_id]) }}">
                                {{ $document->category->name }}
                            </a>
                        </p>
                        <p>
                            <i class="fas fa-file"></i>
                            <strong>Tipe File:</strong> {{ strtoupper($document->file_type) }}
                        </p>
                        <p>
                            <i class="fas fa-download"></i>
                            <strong>Total Download:</strong> {{ $document->download_count }}
                        </p>
                    </div>
                </div>

                <hr>

                <!-- Keywords -->
                @if($document->keywords)
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Keywords</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach(explode(',', $document->keywords) as $keyword)
                                <a href="{{ route('home', ['search' => trim($keyword)]) }}" class="badge bg-secondary">
                                    {{ trim($keyword) }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Abstract -->
                <div class="mb-4">
                    <h5 class="fw-bold mb-3">Abstrak</h5>
                    <p class="lead">{{ $document->abstract ?? 'Tidak ada abstrak tersedia' }}</p>
                </div>

                <!-- Metadata -->
                <div class="alert alert-light" role="alert">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i>
                        Dipublikasikan pada {{ $document->published_at->format('d M Y H:i') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Download Card -->
        <div class="card mb-4 border-success">
            <div class="card-body text-center">
                <h5 class="card-title mb-3">
                    <i class="fas fa-file-{{ $document->file_type === 'pdf' ? 'pdf' : 'archive' }}"></i>
                    {{ strtoupper($document->file_type) }} Document
                </h5>

                <p class="text-muted mb-3">
                    Ukuran File: <strong>{{ number_format($document->file_size / 1024 / 1024, 2) }} MB</strong>
                </p>

                @auth
                    <a href="{{ route('documents.download', $document->uuid) }}" 
                        class="btn btn-success btn-lg w-100 mb-2">
                        <i class="fas fa-download"></i> Download Dokumen
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-success btn-lg w-100 mb-2">
                        <i class="fas fa-sign-in-alt"></i> Login untuk Download
                    </a>
                @endauth

                <small class="text-muted d-block">
                    <i class="fas fa-lock"></i> File dienkripsi dan aman
                </small>
            </div>
        </div>

        <!-- Creator Card -->
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-user"></i> Informasi Pembuat</h6>
            </div>
            <div class="card-body">
                <p class="fw-bold">{{ $document->user->name }}</p>
                <p class="text-muted small">
                    <i class="fas fa-envelope"></i> {{ $document->user->email }}
                </p>
                @if($document->user->phone)
                    <p class="text-muted small">
                        <i class="fas fa-phone"></i> {{ $document->user->phone }}
                    </p>
                @endif
            </div>
        </div>

        <!-- Related Documents -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-link"></i> Dokumen Terkait</h6>
            </div>
            <div class="card-body">
                @php
                    $relatedDocs = \App\Models\Document::published()
                        ->where('category_id', $document->category_id)
                        ->where('id', '!=', $document->id)
                        ->limit(5)
                        ->get();
                @endphp

                @forelse($relatedDocs as $related)
                    <div class="mb-3 pb-3 border-bottom">
                        <a href="{{ route('documents.show', $related->slug) }}" class="text-decoration-none">
                            <strong>{{ Str::limit($related->title, 60) }}</strong>
                        </a>
                        <p class="small text-muted mb-0">{{ $related->authors ?? 'Unknown' }}</p>
                    </div>
                @empty
                    <p class="text-muted small">Tidak ada dokumen terkait</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
