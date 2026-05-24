@extends('layouts.app-siredi')

@section('content')
<div class="container py-4">
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h2"><i class="fas fa-tag-edit"></i> Edit Subjek</h1>
        <p class="text-muted">Perbarui informasi subjek</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Subjek *</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $subject->name) }}" required placeholder="Contoh: Sistem Informasi">
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="code" class="form-label">Kode Subjek</label>
                            <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $subject->code) }}" placeholder="Contoh: SI001">
                            <small class="text-muted d-block mt-1">Opsional - gunakan untuk referensi internal</small>
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4" placeholder="Penjelasan singkat tentang subjek ini">{{ old('description', $subject->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $subject->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Aktifkan subjek ini
                                </label>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Perbarui Subjek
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
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi</h6>
                </div>
                <div class="card-body small">
                    <p><strong>Dibuat:</strong> {{ $subject->created_at->format('d F Y') }}</p>
                    <p><strong>Diperbarui:</strong> {{ $subject->updated_at->format('d F Y H:i') }}</p>
                    <p><strong>Total Dokumen:</strong> <span class="badge bg-primary">{{ $subject->documents_count ?? 0 }}</span></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
