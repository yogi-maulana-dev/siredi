@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card mt-5">
            <div class="card-header bg-light">
                <h4 class="mb-0">
                    <i class="fas fa-sign-in-alt"></i> Login SIREDI
                </h4>
            </div>
            <div class="card-body">
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Login Gagal!</strong>
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                               id="email" name="email" placeholder="admin@repository.local"
                               value="{{ old('email') }}" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                               id="password" name="password" placeholder="••••••••"
                               required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">
                                Ingat saya
                            </label>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </button>
                </form>

                <!-- Test Accounts Info -->
                <div class="alert alert-info alert-sm mt-4" role="alert">
                    <strong><i class="fas fa-info-circle"></i> Test Accounts:</strong>
                    <ul class="mb-0 mt-2">
                        <li><strong>Admin:</strong> admin@repository.local</li>
                        <li><strong>Lecturer:</strong> budi.santoso@uml.ac.id</li>
                        <li><strong>Visitor:</strong> visitor@repository.local</li>
                        <li><strong>Password:</strong> password123</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <small class="text-muted">© 2026 SIREDI - Universitas Muhammadiyah Lampung</small>
        </div>
    </div>
</div>

<style>
    .alert-sm {
        font-size: 0.875rem;
        padding: 0.75rem;
    }
</style>
@endsection
