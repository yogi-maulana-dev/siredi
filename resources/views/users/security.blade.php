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
                <a href="{{ route('settings.security') }}" class="list-group-item list-group-item-action active">
                    <i class="fas fa-lock"></i> Keamanan
                </a>
                <a href="{{ route('settings.privacy') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-eye-slash"></i> Privasi
                </a>
                <a href="{{ route('profile.activities') }}" class="list-group-item list-group-item-action">
                    <i class="fas fa-history"></i> Aktivitas
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9">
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

            <!-- Change Password -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-key"></i> Ubah Password</h5>
                </div>

                <div class="card-body">
                    <form action="{{ route('settings.update-password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" id="current_password" name="current_password" required>
                            @error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                                @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                <small class="text-muted d-block mt-2">
                                    Minimal 8 karakter, kombinasi huruf besar, kecil, angka, dan simbol
                                </small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                                <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required>
                                @error('password_confirmation')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check"></i> Ubah Password
                        </button>
                    </form>
                </div>
            </div>

            <!-- Two-Factor Authentication -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-shield-alt"></i> Autentikasi Dua Faktor (2FA)</h5>
                </div>

                <div class="card-body">
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-info-circle"></i> 
                        <strong>Keamanan Tambahan</strong><br>
                        Aktifkan 2FA untuk menambah lapisan keamanan ke akun Anda. Anda akan diminta untuk memasukkan kode verifikasi dari aplikasi authenticator saat login.
                    </div>

                    @if($user->two_factor_enabled)
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Autentikasi dua faktor <strong>sudah aktif</strong>
                        </div>

                        <form action="{{ route('settings.disable-2fa') }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="password" class="form-label">Masukkan Password untuk Menonaktifkan</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" required>
                                @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menonaktifkan 2FA?')">
                                <i class="fas fa-times"></i> Nonaktifkan 2FA
                            </button>
                        </form>
                    @else
                        <p class="text-muted">Autentikasi dua faktor saat ini <strong>belum aktif</strong>.</p>

                        <a href="{{ route('admin.documents.create') }}" class="btn btn-primary">
                            <i class="fas fa-qrcode"></i> Aktifkan 2FA
                        </a>
                    @endif
                </div>
            </div>

            <!-- Active Sessions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-desktop"></i> Sesi Aktif</h6>
                </div>

                <div class="card-body">
                    @if($lastLogin)
                        <div class="d-flex justify-content-between align-items-center p-3 border rounded mb-3">
                            <div>
                                <strong>Sesi Saat Ini</strong>
                                <p class="text-muted mb-0 small">
                                    <i class="fas fa-map-marker-alt"></i> {{ request()->ip() }}
                                </p>
                            </div>
                            <span class="badge bg-success">Aktif</span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center p-3 border rounded">
                            <div>
                                <strong>Login Terakhir</strong>
                                <p class="text-muted mb-0 small">
                                    <i class="fas fa-clock"></i> {{ $lastLogin->created_at->format('d M Y, H:i') }}
                                </p>
                            </div>
                            <span class="badge bg-secondary">Sebelumnya</span>
                        </div>
                    @else
                        <p class="text-muted">Belum ada data sesi login.</p>
                    @endif
                </div>
            </div>

            <!-- Login Activity -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-history"></i> Riwayat Login (5 Terakhir)</h6>
                </div>

                <div class="card-body p-0">
                    @php
                        $loginHistory = $user->accessLogs()
                            ->where('action', 'login')
                            ->orderBy('created_at', 'desc')
                            ->limit(5)
                            ->get();
                    @endphp

                    @if($loginHistory->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 table-sm">
                                <thead class="table-light">
                                    <tr>
                                        <th>Waktu</th>
                                        <th>IP Address</th>
                                        <th>Device</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($loginHistory as $log)
                                    <tr>
                                        <td>{{ $log->created_at->format('d M Y, H:i') }}</td>
                                        <td><code class="small">{{ $log->ip_address }}</code></td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $log->user_agent ? substr($log->user_agent, 0, 50) . '...' : 'Unknown' }}
                                            </small>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 text-center text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <p>Belum ada riwayat login</p>
                        </div>
                    @endif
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
</style>
@endsection
