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
                <a href="{{ route('settings.privacy') }}" class="list-group-item list-group-item-action active">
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

            <!-- Privacy Settings -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-eye-slash"></i> Pengaturan Privasi</h5>
                </div>

                <div class="card-body">
                    <p class="text-muted mb-4">Kelola bagaimana profil dan data Anda ditampilkan kepada pengguna lain.</p>

                    <form action="{{ route('settings.update-privacy') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="card mb-3 border">
                            <div class="card-body">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="showProfile" name="show_profile" value="1" checked>
                                    <label class="form-check-label" for="showProfile">
                                        <strong>Tampilkan Profil Saya</strong>
                                        <small class="d-block text-muted">Izinkan pengguna lain melihat profil Anda</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-3 border">
                            <div class="card-body">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="showDocuments" name="show_documents" value="1" checked>
                                    <label class="form-check-label" for="showDocuments">
                                        <strong>Tampilkan Dokumen Saya</strong>
                                        <small class="d-block text-muted">Izinkan pengguna lain melihat dokumen yang Anda upload</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4 border">
                            <div class="card-body">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="showEmail" name="show_email" value="1">
                                    <label class="form-check-label" for="showEmail">
                                        <strong>Tampilkan Email Saya</strong>
                                        <small class="d-block text-muted">Izinkan pengguna lain melihat alamat email Anda</small>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Pengaturan
                        </button>
                    </form>
                </div>
            </div>

            <!-- Data & Privacy Info -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Data</h6>
                </div>

                <div class="card-body">
                    <div class="alert alert-info mb-3">
                        <i class="fas fa-shield-alt"></i> 
                        <strong>Keamanan Data Anda</strong><br>
                        Data pribadi Anda dilindungi dengan enkripsi tingkat enterprise dan tidak akan pernah dibagikan tanpa persetujuan Anda.
                    </div>

                    <h6 class="mb-3">Data yang Kami Kumpulkan:</h6>
                    <ul>
                        <li>Informasi profil (nama, email, nomor telepon)</li>
                        <li>Dokumen yang Anda upload</li>
                        <li>Riwayat aktivitas dan login</li>
                        <li>Preferensi sistem</li>
                    </ul>

                    <h6 class="mb-3 mt-4">Bagaimana Kami Menggunakan Data:</h6>
                    <ul>
                        <li>Menyediakan layanan repositori digital</li>
                        <li>Meningkatkan pengalaman pengguna</li>
                        <li>Keamanan dan pencegahan penyalahgunaan</li>
                        <li>Compliance dengan regulasi</li>
                    </ul>

                    <div class="mt-4">
                        <strong>Ingin Menghapus Akun?</strong>
                        <p class="text-muted">Hubungi administrator untuk memproses penghapusan akun Anda.</p>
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

.form-check-label {
    cursor: pointer;
    user-select: none;
}
</style>
@endsection
