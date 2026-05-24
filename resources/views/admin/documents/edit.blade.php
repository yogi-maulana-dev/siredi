@extends('layouts.app')

@section('title', 'Edit Dokumen - ' . $document->title)

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Dokumen</h4>
            </div>

            <div class="card-body p-4">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Terjadi kesalahan:</strong>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form action="{{ route('admin.documents.update', $document) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold">
                            <i class="fas fa-heading"></i> Judul Dokumen *
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                            id="title" name="title" placeholder="Masukkan judul dokumen" 
                            value="{{ old('title', $document->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label for="category_id" class="form-label fw-bold">
                            <i class="fas fa-folder"></i> Kategori *
                        </label>
                        <select class="form-select @error('category_id') is-invalid @enderror" 
                            id="category_id" name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @if(old('category_id', $document->category_id) == $category->id) selected @endif>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Authors -->
                    <div class="mb-3">
                        <label for="authors" class="form-label fw-bold">
                            <i class="fas fa-user"></i> Penulis
                        </label>
                        <input type="text" class="form-control @error('authors') is-invalid @enderror" 
                            id="authors" name="authors" placeholder="Nama penulis (pisahkan dengan koma)" 
                            value="{{ old('authors', $document->authors) }}">
                        @error('authors')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Publication Year -->
                    <div class="mb-3">
                        <label for="publication_year" class="form-label fw-bold">
                            <i class="fas fa-calendar"></i> Tahun Publikasi
                        </label>
                        <input type="number" class="form-control @error('publication_year') is-invalid @enderror" 
                            id="publication_year" name="publication_year" placeholder="YYYY" 
                            value="{{ old('publication_year', $document->publication_year) }}" min="1900" max="{{ now()->year }}">
                        @error('publication_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Keywords -->
                    <div class="mb-3">
                        <label for="keywords" class="form-label fw-bold">
                            <i class="fas fa-tags"></i> Keywords
                        </label>
                        <input type="text" class="form-control @error('keywords') is-invalid @enderror" 
                            id="keywords" name="keywords" placeholder="Kata kunci (pisahkan dengan koma)" 
                            value="{{ old('keywords', $document->keywords) }}">
                        @error('keywords')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Abstract -->
                    <div class="mb-3">
                        <label for="abstract" class="form-label fw-bold">
                            <i class="fas fa-align-left"></i> Abstrak
                        </label>
                        <textarea class="form-control @error('abstract') is-invalid @enderror" 
                            id="abstract" name="abstract" rows="5" placeholder="Masukkan abstrak dokumen" 
                            maxlength="5000">{{ old('abstract', $document->abstract) }}</textarea>
                        <small class="text-muted">Maksimal 5000 karakter</small>
                        @error('abstract')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <!-- Status (Admin Only) -->
                    @if(auth()->user()->hasRole('admin'))
                    <div class="mb-3">
                        <label for="status" class="form-label fw-bold">
                            <i class="fas fa-info-circle"></i> Status
                        </label>
                        <select class="form-select" id="status" name="status">
                            <option value="draft" @if(old('status', $document->status) === 'draft') selected @endif>Draft</option>
                            <option value="published" @if(old('status', $document->status) === 'published') selected @endif>Published</option>
                            <option value="archived" @if(old('status', $document->status) === 'archived') selected @endif>Archived</option>
                        </select>
                    </div>
                    @endif

                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.documents.show', $document) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
