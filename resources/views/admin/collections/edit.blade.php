@extends('layouts.app-siredi')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h2"><i class="fas fa-folder-edit"></i> Edit Koleksi</h1>
        <p class="text-muted">Perbarui informasi koleksi</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.collections.update', $collection->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Koleksi *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $collection->name) }}" required placeholder="Contoh: Tugas Akhir">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Penjelasan singkat tentang koleksi ini">{{ old('description', $collection->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="icon" class="form-label">Ikon Font Awesome</label>
                                <input type="text" class="form-control @error('icon') is-invalid @enderror" id="icon" name="icon" value="{{ old('icon', $collection->icon) }}" placeholder="Contoh: fas fa-book">
                                <small class="text-muted d-block mt-1">Gunakan Font Awesome classes</small>
                                @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="color" class="form-label">Warna</label>
                                <input type="color" class="form-control form-control-color @error('color') is-invalid @enderror" id="color" name="color" value="{{ old('color', $collection->color ?? '#667eea') }}">
                                @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $collection->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Aktifkan koleksi ini
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Perbarui Koleksi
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
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi</h6>
                </div>
                <div class="card-body small">
                    <p><strong>Dibuat:</strong> {{ $collection->created_at->format('d F Y') }}</p>
                    <p><strong>Diperbarui:</strong> {{ $collection->updated_at->format('d F Y H:i') }}</p>
                    <p><strong>Total Dokumen:</strong> <span class="badge bg-primary">{{ $collection->documents_count ?? 0 }}</span></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
