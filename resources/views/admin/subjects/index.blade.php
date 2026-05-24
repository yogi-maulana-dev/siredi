@extends('layouts.app-siredi')

@section('content')
<div class="container py-5">
    <!-- Page Header -->
    <div class="row align-items-center mb-4">
        <div class="col-md-8">
            <h1 class="h2 mb-1"><i class="fas fa-tags"></i> Kelola Subjek</h1>
            <p class="text-muted">Atur kategori subjek/topik dokumen sistem</p>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Subjek
            </a>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Subjects Table -->
    <div class="card border-0 shadow-sm">
        @if($subjects->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width: 150px;"><i class="fas fa-book"></i> Nama Subjek</th>
                            <th style="min-width: 100px;"><i class="fas fa-code"></i> Kode</th>
                            <th style="min-width: 250px;"><i class="fas fa-align-left"></i> Deskripsi</th>
                            <th style="text-align: center; min-width: 80px;"><i class="fas fa-file-alt"></i> Dokumen</th>
                            <th style="text-align: center; min-width: 100px;"><i class="fas fa-toggle-on"></i> Status</th>
                            <th style="text-align: center; width: 120px;"><i class="fas fa-cog"></i> Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($subjects as $subject)
                        <tr>
                            <td>
                                <strong>{{ $subject->name }}</strong>
                            </td>
                            <td>
                                <code>{{ $subject->code ?? '-' }}</code>
                            </td>
                            <td>
                                <small class="text-muted d-block">
                                    {{ $subject->description ? Str::limit($subject->description, 80) : '-' }}
                                </small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $subject->documents_count ?? 0 }}</span>
                            </td>
                            <td class="text-center">
                                @if($subject->is_active)
                                    <span class="badge bg-success"><i class="fas fa-check"></i> Aktif</span>
                                @else
                                    <span class="badge bg-secondary"><i class="fas fa-times"></i> Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.subjects.edit', $subject->id) }}" class="btn btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Hapus" onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($subjects->hasPages())
            <div class="card-footer bg-white border-top">
                <nav>
                    {{ $subjects->links('pagination::bootstrap-4') }}
                </nav>
            </div>
            @endif
        @else
            <div class="text-center py-5">
                <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                <p class="text-muted mb-3">Belum ada subjek</p>
                <a href="{{ route('admin.subjects.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Buat Subjek Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
