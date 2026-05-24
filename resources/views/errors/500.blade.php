@extends('layouts.app')

@section('title', '500 - Server Error')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6 text-center">
        <div class="mb-4">
            <i class="fas fa-exclamation-triangle" style="font-size: 4rem; color: #dc3545;"></i>
        </div>
        <h1 class="display-1 fw-bold">500</h1>
        <h2>Server Error</h2>
        <p class="lead text-muted mb-4">
            Maaf, terjadi kesalahan pada server. Tim kami telah diberitahu dan akan segera memperbaikinya.
        </p>
        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
            <a href="{{ route('home') }}" class="btn btn-primary btn-lg px-4 gap-3">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
            <a href="javascript:history.back()" class="btn btn-outline-secondary btn-lg px-4">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
</div>
@endsection
