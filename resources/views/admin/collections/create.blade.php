@extends('layouts.app-siredi')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h2"><i class="fas fa-folder-plus"></i> Tambah Koleksi Baru</h1>
        <p class="text-muted">Buat kategori koleksi dokumen baru</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.collections.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Koleksi *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Tugas Akhir">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Penjelasan singkat tentang koleksi ini">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="icon" class="form-label">Ikon Font Awesome</label>
                                <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', 'fas fa-folder') }}" placeholder="Contoh: fas fa-book">
                                <small class="text-muted d-block mt-1">Gunakan Font Awesome classes</small>
                                @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="color" class="form-label">Warna</label>
                                <input type="color" class="form-control form-control-color @error('color') is-invalid @enderror" id="color" name="color" value="{{ old('color', '#667eea') }}">
                                @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" checked>
                                <label class="form-check-label" for="is_active">
                                    Aktifkan koleksi ini
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Koleksi
                            </button>
                            <a href="{{ route('admin.collections.index') }}" class="btn btn-outline-secondary">Batal</a>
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
                    <p><strong>Nama Koleksi:</strong> Nama yang mudah dipahami untuk kategori dokumen ini.</p>
                    <p><strong>Deskripsi:</strong> Penjelasan singkat tentang jenis dokumen dalam koleksi ini.</p>
                    <p><strong>Ikon:</strong> Pilih ikon dari Font Awesome untuk visual yang lebih menarik.</p>
                    <p><strong>Warna:</strong> Pilih warna yang sesuai untuk identitas koleksi.</p>
                    <div class="alert alert-info mb-0">
                        <strong>Tips:</strong> Gunakan nama yang konsisten dan deskriptif untuk memudahkan pengguna menemukan dokumen.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
