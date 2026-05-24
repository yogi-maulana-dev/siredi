@extends('layouts.app')

@section('title', 'Upload Dokumen Baru')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-plus"></i> Upload Dokumen Baru</h4>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Title -->
                    <div class="mb-3">
                        <label for="title" class="form-label fw-bold">
                            <i class="fas fa-heading"></i> Judul Dokumen *
                        </label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                            id="title" name="title" placeholder="Masukkan judul dokumen" 
                            value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Hanya karakter alfanumerik dan tanda baca khusus diizinkan</small>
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
                                <option value="{{ $category->id }}" @if(old('category_id') == $category->id) selected @endif>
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
                            value="{{ old('authors') }}">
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
                            value="{{ old('publication_year', now()->year) }}" min="1900" max="{{ now()->year }}">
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
                            value="{{ old('keywords') }}">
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
                            maxlength="5000">{{ old('abstract') }}</textarea>
                        <small class="text-muted">Maksimal 5000 karakter</small>
                        @error('abstract')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">

                    <!-- File Upload -->
                    <div class="mb-3">
                        <label for="file" class="form-label fw-bold">
                            <i class="fas fa-file"></i> File Dokumen (PDF/EPUB) *
                        </label>
                        <div class="input-group mb-2">
                            <input type="file" class="form-control @error('file') is-invalid @enderror" 
                                id="file" name="file" accept=".pdf,.epub" required>
                            <span class="input-group-text" id="file-info">
                                <i class="fas fa-info-circle"></i>
                            </span>
                        </div>
                        @error('file')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                        <div class="alert alert-info mt-3" role="alert">
                            <h6 class="alert-heading">Persyaratan File:</h6>
                            <ul class="mb-0">
                                <li>Format: <strong>PDF atau EPUB</strong></li>
                                <li>Ukuran maksimal: <strong>50 MB</strong></li>
                                <li>File harus valid dan bebas dari malware</li>
                                <li>Format file akan diverifikasi secara ketat</li>
                            </ul>
                        </div>
                    </div>

                    <!-- File Size Display -->
                    <div id="file-size-display" class="mb-3" style="display: none;">
                        <div class="progress" style="height: 25px;">
                            <div class="progress-bar" role="progressbar" style="width: 0%" id="file-progress">
                                <span id="file-size-text"></span>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Dokumen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Real-time file size display
    document.getElementById('file').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const sizeInMB = (file.size / 1024 / 1024).toFixed(2);
            const maxSizeInMB = 50;
            const percentage = Math.min((sizeInMB / maxSizeInMB) * 100, 100);
            
            document.getElementById('file-size-display').style.display = 'block';
            document.getElementById('file-progress').style.width = percentage + '%';
            document.getElementById('file-size-text').textContent = sizeInMB + ' MB / 50 MB';
            
            if (sizeInMB > maxSizeInMB) {
                document.getElementById('file-progress').classList.add('bg-danger');
                this.classList.add('is-invalid');
            } else {
                document.getElementById('file-progress').classList.remove('bg-danger');
                this.classList.remove('is-invalid');
            }
        }
    });
</script>
@endsection
