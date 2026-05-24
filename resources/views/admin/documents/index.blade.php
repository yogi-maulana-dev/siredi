@extends('layouts.app')

@section('title', 'Manajemen Dokumen')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h2><i class="fas fa-file-alt"></i> Manajemen Dokumen</h2>
    <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Upload Dokumen Baru
    </a>
</div>

<div class="card">
    <div class="card-header bg-light">
        <div class="row">
            <div class="col-md-6">
                <form method="GET" action="{{ route('admin.documents.index') }}" class="d-flex gap-2">
                    <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari dokumen..." value="{{ request('search') }}">
                    <button type="submit" class="btn btn-sm btn-outline-primary">Cari</button>
                </form>
            </div>
            <div class="col-md-6 text-end">
                <small class="text-muted">Total: <strong>{{ $documents->total() }}</strong> dokumen</small>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th><i class="fas fa-heading"></i> Judul</th>
                    <th><i class="fas fa-folder"></i> Kategori</th>
                    <th><i class="fas fa-tag"></i> Status</th>
                    <th><i class="fas fa-download"></i> Downloads</th>
                    <th><i class="fas fa-calendar"></i> Tanggal</th>
                    <th class="text-center"><i class="fas fa-cog"></i> Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($documents as $document)
                    <tr>
                        <td>
                            <strong>
                                <a href="{{ route('documents.show', $document->slug) }}" class="text-decoration-none">
                                    {{ Str::limit($document->title, 60) }}
                                </a>
                            </strong>
                            <br>
                            <small class="text-muted">{{ $document->user->name }}</small>
                        </td>
                        <td>{{ $document->category->name }}</td>
                        <td>
                            @if($document->status === 'published')
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle"></i> Published
                                </span>
                            @elseif($document->status === 'draft')
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-edit"></i> Draft
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    <i class="fas fa-archive"></i> Archived
                                </span>
                            @endif
                        </td>
                        <td>{{ $document->download_count }}</td>
                        <td><small>{{ $document->created_at->format('d M Y') }}</small></td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="{{ route('documents.show', $document->slug) }}" class="btn btn-sm btn-info" 
                                    title="Lihat">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="javascript:void(0)" class="btn btn-sm btn-warning" 
                                    data-bs-toggle="modal" data-bs-target="#editModal" 
                                    data-id="{{ $document->id }}" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.documents.destroy', $document) }}" 
                                    style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox"></i> Belum ada dokumen. <a href="{{ route('admin.documents.create') }}">Upload sekarang</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($documents->hasPages())
        <div class="card-footer">
            {{ $documents->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Dokumen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="editForm">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Judul</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Abstrak</label>
                        <textarea name="abstract" class="form-control" rows="4"></textarea>
                    </div>
                    @if(auth()->user()->hasRole('admin'))
                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="draft">Draft</option>
                                <option value="published">Published</option>
                                <option value="archived">Archived</option>
                            </select>
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('show.bs.modal', function(e) {
        if (e.target.id === 'editModal') {
            const button = e.relatedTarget;
            const docId = button.dataset.id;
            document.getElementById('editForm').action = `/admin/documents/${docId}`;
        }
    });
</script>
@endsection
