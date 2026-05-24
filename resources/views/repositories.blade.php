@extends('layouts.app-siredi')

@section('title', 'Repositori Digital - Universitas Muhammadiyah Lampung')

@section('content')
<div class="row mb-4">
    <div class="col">
        <h2><i class="fas fa-file-archive"></i> Repositori Dokumen</h2>
        <p class="text-muted">Jelajahi koleksi dokumentasi akademik kami</p>
    </div>
</div>

<!-- Documents Grid -->
<div class="row g-4">
    @forelse($documents ?? \App\Models\Document::where('status', 'published')->latest()->paginate(12) as $document)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm" style="border-top: 4px solid #2E7D32;">
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge bg-success">{{ $document->category->name ?? 'N/A' }}</span>
                        @if($document->subjects->count() > 0)
                            <span class="badge bg-info">{{ $document->subjects->first()->name }}</span>
                        @endif
                    </div>
                    
                    <h5 class="card-title" style="color: #2E7D32;">
                        <a href="{{ route('admin.documents.show', $document) }}" class="text-decoration-none" style="color: #2E7D32;">
                            {{ $document->title }}
                        </a>
                    </h5>
                    
                    <p class="card-text text-muted small">
                        <i class="fas fa-user"></i> {{ $document->authors ?? 'Tidak ada' }}<br>
                        <i class="fas fa-calendar"></i> {{ $document->publication_year ?? 'N/A' }}
                    </p>
                    
                    @if($document->abstract)
                        <p class="card-text small">{{ Str::limit($document->abstract, 100) }}</p>
                    @endif
                    
                    @if($document->keywords)
                        <div class="mb-3">
                            @foreach(explode(',', $document->keywords) as $keyword)
                                <small class="badge bg-light text-dark">{{ trim($keyword) }}</small>
                            @endforeach
                        </div>
                    @endif
                </div>
                
                <div class="card-footer bg-light border-top-0">
                    <a href="{{ route('admin.documents.show', $document) }}" class="btn btn-sm btn-outline-danger w-100">
                        <i class="fas fa-eye"></i> Lihat Detail
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Belum ada dokumen yang dipublikasikan
            </div>
        </div>
    @endforelse
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-5">
    @if(isset($documents))
        {{ $documents->links() }}
    @endif
</div>
@endsection
