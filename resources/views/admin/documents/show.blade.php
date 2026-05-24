@extends('layouts.app')

@section('title', 'Detail Dokumen - ' . $document->title)

@section('content')
<div class="row">
    <div class="col-lg-10 mx-auto">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-file-pdf"></i> Detail Dokumen</h4>
            </div>

            <div class="card-body p-4">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Status Badge -->
                <div class="mb-4">
                    @if($document->status === 'published')
                        <span class="badge bg-success"><i class="fas fa-check-circle"></i> Published</span>
                    @elseif($document->status === 'draft')
                        <span class="badge bg-warning"><i class="fas fa-clock"></i> Draft - Pending Approval</span>
                    @else
                        <span class="badge bg-secondary"><i class="fas fa-archive"></i> Archived</span>
                    @endif
                </div>

                <!-- Document Details -->
                <table class="table table-borderless">
                    <tr>
                        <td class="fw-bold" width="25%"><i class="fas fa-heading text-primary"></i> Judul</td>
                        <td>{{ $document->title }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="fas fa-folder text-primary"></i> Kategori</td>
                        <td>
                            <span class="badge bg-info">{{ $document->category->name ?? 'N/A' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="fas fa-user text-primary"></i> Penulis</td>
                        <td>{{ $document->authors ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="fas fa-calendar text-primary"></i> Tahun Publikasi</td>
                        <td>{{ $document->publication_year ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="fas fa-tags text-primary"></i> Keywords</td>
                        <td>
                            @if($document->keywords)
                                @foreach(explode(',', $document->keywords) as $keyword)
                                    <span class="badge bg-secondary">{{ trim($keyword) }}</span>
                                @endforeach
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="fas fa-align-left text-primary"></i> Abstrak</td>
                        <td>
                            @if($document->abstract)
                                <p class="text-muted">{{ Str::limit($document->abstract, 300) }}</p>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="fas fa-file text-primary"></i> File</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-file-pdf text-danger"></i>
                                <span>{{ $document->file_name }} ({{ number_format($document->file_size / 1024, 2) }} KB)</span>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="fas fa-user-circle text-primary"></i> Uploader</td>
                        <td>{{ $document->user->name ?? 'System' }} ({{ $document->user->email ?? 'N/A' }})</td>
                    </tr>
                    <tr>
                        <td class="fw-bold"><i class="fas fa-clock text-primary"></i> Tanggal Upload</td>
                        <td>{{ $document->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    @if($document->published_at)
                    <tr>
                        <td class="fw-bold"><i class="fas fa-check-circle text-success"></i> Dipublikasikan</td>
                        <td>{{ $document->published_at->format('d M Y H:i') }}</td>
                    </tr>
                    @endif
                </table>

                <hr class="my-4">

                <!-- Action Buttons -->
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.documents.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>

                    @if($document->user_id === auth()->id() || auth()->user()->hasRole('admin'))
                        <a href="{{ route('admin.documents.edit', $document) }}" class="btn btn-primary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                    @endif

                    @if(auth()->user()->hasRole('admin') && $document->status === 'draft')
                        <form action="{{ route('admin.documents.update', $document) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="status" value="published">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-check"></i> Publikasikan
                            </button>
                        </form>
                    @endif

                    @if($document->user_id === auth()->id() || auth()->user()->hasRole('admin'))
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    @endif

                    <a href="{{ route('documents.download', $document) }}" class="btn btn-info ms-auto">
                        <i class="fas fa-download"></i> Download
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Penghapusan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Apakah Anda yakin ingin menghapus dokumen ini? Tindakan ini tidak dapat dibatalkan.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('admin.documents.destroy', $document) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Dokumen</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
