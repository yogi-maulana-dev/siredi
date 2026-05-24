@extends('layouts.app')

@section('title', 'Access Logs & Audit Trail')

@section('content')
<div class="mb-4 d-flex justify-content-between align-items-center">
    <h2><i class="fas fa-history"></i> Access Logs & Audit Trail</h2>
    <a href="{{ route('admin.access-logs.index') }}?export=csv" class="btn btn-secondary">
        <i class="fas fa-download"></i> Export CSV
    </a>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="card-title text-primary">{{ $stats['total_logs'] }}</h3>
                <p class="card-text text-muted">Total Logs</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="card-title text-success">{{ $stats['total_downloads'] }}</h3>
                <p class="card-text text-muted">Downloads</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="card-title text-info">{{ $stats['total_views'] }}</h3>
                <p class="card-text text-muted">Views</p>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card text-center">
            <div class="card-body">
                <h3 class="card-title text-warning">{{ $stats['unique_users'] }}</h3>
                <p class="card-text text-muted">Unique Users</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-header bg-light">
        <form method="GET" action="{{ route('admin.access-logs.index') }}" class="row g-3">
            <div class="col-md-3">
                <select name="action" class="form-select form-select-sm">
                    <option value="">Semua Aksi</option>
                    <option value="download" @if(request('action') === 'download') selected @endif>Download</option>
                    <option value="view" @if(request('action') === 'view') selected @endif>View</option>
                    <option value="search" @if(request('action') === 'search') selected @endif>Search</option>
                </select>
            </div>
            <div class="col-md-3">
                <input type="date" name="from_date" class="form-control form-control-sm" 
                    placeholder="Dari tanggal" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-3">
                <input type="date" name="to_date" class="form-control form-control-sm" 
                    placeholder="Sampai tanggal" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="fas fa-filter"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Logs Table -->
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th><i class="fas fa-calendar"></i> Waktu</th>
                    <th><i class="fas fa-user"></i> User</th>
                    <th><i class="fas fa-globe"></i> IP Address</th>
                    <th><i class="fas fa-file"></i> Dokumen</th>
                    <th><i class="fas fa-link"></i> Aksi</th>
                    <th><i class="fas fa-route"></i> Endpoint</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td>
                            <small>{{ $log->created_at->format('d M Y H:i:s') }}</small>
                        </td>
                        <td>
                            @if($log->user)
                                <strong>{{ $log->user->name }}</strong><br>
                                <small class="text-muted">{{ $log->user->email }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <code>{{ $log->ip_address }}</code>
                        </td>
                        <td>
                            @if($log->document)
                                <a href="{{ route('documents.show', $log->document->slug) }}" 
                                    class="text-decoration-none">
                                    {{ Str::limit($log->document->title, 40) }}
                                </a>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($log->action === 'download')
                                <span class="badge bg-success"><i class="fas fa-download"></i> Download</span>
                            @elseif($log->action === 'view')
                                <span class="badge bg-info"><i class="fas fa-eye"></i> View</span>
                            @elseif($log->action === 'search')
                                <span class="badge bg-warning text-dark"><i class="fas fa-search"></i> Search</span>
                            @else
                                <span class="badge bg-secondary">{{ ucfirst($log->action) }}</span>
                            @endif
                        </td>
                        <td>
                            <code class="small">{{ $log->endpoint }}</code>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox"></i> Tidak ada access logs
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="card-footer">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>

<!-- Security Notice -->
<div class="alert alert-info mt-4" role="alert">
    <i class="fas fa-shield-alt"></i> <strong>Security & Compliance:</strong>
    Access logs disimpan untuk keperluan audit dan keamanan. Data dienkripsi dan hanya dapat diakses oleh admin.
    Logs akan dihapus otomatis setelah 90 hari sesuai kebijakan retensi data.
</div>
@endsection
