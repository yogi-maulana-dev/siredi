@extends('layouts.app-siredi')

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 mb-4">
            <div class="list-group list-group-flush">
                <a href="{{ route('profile.show') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-user"></i> Profil Saya
                </a>
                <a href="{{ route('settings.security') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-lock"></i> Keamanan
                </a>
                <a href="{{ route('settings.privacy') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-eye-slash"></i> Privasi
                </a>
                <a href="{{ route('profile.activities') }}" class="list-group-item list-group-item-action active">
                    <i class="fas fa-history"></i> Aktivitas
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Aktivitas</h5>
                </div>

                <div class="card-body">
                    @if($activities->count() > 0)
                        <div class="timeline">
                            @foreach($activities as $activity)
                            <div class="timeline-item mb-4 d-flex">
                                <div class="timeline-marker">
                                    <div class="marker bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        @switch($activity->action)
                                            @case('login')
                                                <i class="fas fa-sign-in-alt"></i>
                                                @break
                                            @case('logout')
                                                <i class="fas fa-sign-out-alt"></i>
                                                @break
                                            @case('upload')
                                                <i class="fas fa-upload"></i>
                                                @break
                                            @case('download')
                                                <i class="fas fa-download"></i>
                                                @break
                                            @case('view')
                                                <i class="fas fa-eye"></i>
                                                @break
                                            @default
                                                <i class="fas fa-circle"></i>
                                        @endswitch
                                    </div>
                                </div>
                                <div class="timeline-content ms-3 flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="mb-1">
                                                @switch($activity->action)
                                                    @case('login')
                                                        Masuk ke Sistem
                                                    @break
                                                    @case('logout')
                                                        Keluar dari Sistem
                                                    @break
                                                    @case('upload')
                                                        Upload Dokumen
                                                    @break
                                                    @case('download')
                                                        Download Dokumen
                                                    @break
                                                    @case('view')
                                                        Melihat Dokumen
                                                    @break
                                                    @default
                                                        {{ ucfirst($activity->action) }}
                                                @endswitch
                                            </h6>
                                            <p class="text-muted mb-2">
                                                <i class="fas fa-map-marker-alt"></i> 
                                                {{ $activity->ip_address }}
                                            </p>
                                            @if($activity->description)
                                                <small class="text-muted">{{ $activity->description }}</small>
                                            @endif
                                        </div>
                                        <span class="badge bg-light text-dark">
                                            {{ $activity->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>

                        <!-- Pagination -->
                        @if($activities->hasPages())
                        <nav aria-label="Page navigation" class="mt-4">
                            {{ $activities->links('pagination::bootstrap-4') }}
                        </nav>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada aktivitas</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Activity Summary -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Total Aktivitas</h6>
                            <h3 class="mb-0">{{ $user->accessLogs()->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Total Login</h6>
                            <h3 class="mb-0">{{ $user->accessLogs()->where('action', 'login')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <h6 class="text-muted mb-2">Total Download</h6>
                            <h3 class="mb-0">{{ $user->accessLogs()->where('action', 'download')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.list-group-item {
    border-left: 3px solid transparent;
    transition: all 0.3s ease;
}

.list-group-item:hover {
    background-color: #f8f9fa;
    border-left-color: #667eea;
}

.list-group-item.active {
    border-left-color: #667eea;
    background-color: #f0f4ff;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.timeline-item {
    position: relative;
    padding-left: 50px;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
}

.marker {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #667eea;
}
</style>
@endsection
