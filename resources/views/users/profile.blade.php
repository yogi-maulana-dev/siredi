@extends('layouts.app-siredi')

@section('content')
<div class="container py-4">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-md-3 mb-4">
            <div class="list-group list-group-flush">
                <a href="{{ route('profile.show') }}" class="list-group-item list-group-item-action active">
                    <i class="fas fa-user"></i> Profil Saya
                </a>
                <a href="{{ route('settings.security') }}" class="list-group-item list-group-item-action">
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

            <!-- Profile Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-circle"></i> Profil Pengguna</h5>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-3 text-center">
                            <div class="profile-avatar mb-3">
                                @if($user->avatar_path)
                                    <img src="{{ Storage::url($user->avatar_path) }}" alt="{{ $user->name }}" class="img-fluid rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white" style="width: 150px; height: 150px; font-size: 60px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                @endif
                            </div>
                            <form action="{{ route('profile.upload-avatar') }}" method="POST" enctype="multipart/form-data" id="avatarForm" style="display: none;">
                                @csrf
                                <input type="file" id="avatarInput" name="avatar" accept="image/*" style="display: none;">
                            </form>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="document.getElementById('avatarInput').click()">
                                <i class="fas fa-camera"></i> Ganti Avatar
                            </button>
                        </div>

                        <div class="col-md-9">
                            <!-- Profile Form -->
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Nomor Telepon</label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="role" class="form-label">Role</label>
                                        <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="bio" class="form-label">Biografi</label>
                                    <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="4">{{ old('bio', $user->bio) }}</textarea>
                                    @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save"></i> Simpan Perubahan
                                    </button>
                                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">Batal</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Information -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Akun</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <strong class="text-muted">Status Akun</strong>
                            <p class="mb-0">
                                <span class="badge bg-{{ $user->is_active ? 'success' : 'secondary' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong class="text-muted">2FA Status</strong>
                            <p class="mb-0">
                                <span class="badge bg-{{ $user->two_factor_enabled ? 'success' : 'warning' }}">
                                    {{ $user->two_factor_enabled ? 'Diaktifkan' : 'Dinonaktifkan' }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong class="text-muted">Bergabung Sejak</strong>
                            <p class="mb-0">{{ $user->created_at->format('d F Y') }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <strong class="text-muted">Login Terakhir</strong>
                            <p class="mb-0">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : 'Belum pernah login' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('avatarInput').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = (e) => {
            // Optional: preview avatar
            document.getElementById('avatarForm').submit();
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>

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
