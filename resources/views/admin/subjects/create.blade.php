@extends('layouts.app-siredi')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h2"><i class="fas fa-tag-plus"></i> Tambah Subjek Baru</h1>
        <p class="text-muted">Buat kategori subjek/topik dokumen baru</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.subjects.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Subjek *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Sistem Informasi">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="code" class="form-label">Kode Subjek</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" placeholder="Contoh: SI001">
                            <small class="text-muted d-block mt-1">Opsional - gunakan untuk referensi internal</small>
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Penjelasan singkat tentang subjek ini">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">
                                    Aktifkan subjek ini
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Subjek
                            </button>
                            <a href="{{ route('admin.subjects.index') }}" class="btn btn-outline-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm bg-light">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Panduan</h6>
                </div>
                <div class="card-body small">
                    <p><strong>Nama Subjek:</strong> Nama yang mudah dipahami untuk topik/kategori ini.</p>
                    <p><strong>Kode:</strong> Kode unik untuk identifikasi internal (opsional).</p>
                    <p><strong>Deskripsi:</strong> Penjelasan detail tentang subjek ini.</p>
                    <div class="alert alert-info mb-0">
                        <strong>Tips:</strong> Gunakan nama yang spesifik dan konsisten untuk memudahkan pengguna mencari dokumen berdasarkan topik.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
