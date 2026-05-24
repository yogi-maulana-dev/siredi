<!-- ========================================
     HALAMAN E-BOOK (E-BOOK PAGE)
     Dengan Sidebar & Responsive Layout
     ======================================== -->

@extends('layouts.app')

@section('title', 'E-Book | SIREDI UML')

@section('content')
<div class="container-fluid">
    <div class="row g-0 min-vh-100">

        <!-- SIDEBAR (kiri) -->
        <div class="col-lg-3 d-lg-block" style="background: #f8f9fa; border-right: 1px solid #dee2e6;">
            @include('layouts.sidebar')
        </div>

        <!-- KONTEN UTAMA (kanan) -->
        <div class="col-lg-9 p-4">

            <!-- BREADCRUMB -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb bg-light rounded-3 px-3 py-2">
                    <li class="breadcrumb-item">
                        <a href="{{ route('home') }}" class="text-decoration-none" style="color: #2E7D32;">
                            <i class="fas fa-home me-2"></i>Home
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <i class="fas fa-book me-2"></i>E-Book
                    </li>
                </ol>
            </nav>

            <!-- SEARCH BAR -->
            <div class="mb-5">
                <div class="input-group input-group-lg shadow-sm rounded-3" style="overflow: hidden;">
                    <span class="input-group-text border-0 bg-white" style="color: #2E7D32;">
                        <i class="fas fa-search"></i>
                    </span>
                    <input type="text"
                           class="form-control border-0"
                           placeholder="Search book title, author, or keyword..."
                           id="ebookSearchInput"
                           style="font-size: 1rem;">
                    <button class="btn btn-lg" 
                            type="button"
                            style="background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%); color: white; border: none;">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <!-- FILTER TAGS (Optional) -->
            <div class="mb-4 d-flex align-items-center gap-2 flex-wrap">
                <span class="text-muted small">Filter aktif:</span>
                <span class="badge bg-success text-white py-2 px-3">
                    <i class="fas fa-times-circle me-1"></i>Teknik Informatika
                </span>
                <span class="badge bg-success text-white py-2 px-3">
                    <i class="fas fa-times-circle me-1"></i>2025
                </span>
                <a href="#" class="text-decoration-none small" style="color: #2E7D32;">Clear all</a>
            </div>

            <!-- RESULTS COUNTER -->
            <div class="mb-4">
                <p class="text-muted">
                    Menampilkan <strong>12</strong> dari <strong>156</strong> e-book
                    <a href="#" class="ms-2 text-decoration-none" style="color: #2E7D32;">
                        <i class="fas fa-sort me-1"></i>Urutkan: Terbaru
                    </a>
                </p>
            </div>

            <!-- GRID E-BOOK CARDS -->
            <div class="row g-4" id="ebookGrid">

                <!-- CARD 1 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden hover-card">
                        <div class="card-category-header" style="background: linear-gradient(135deg, #1a3a3a 0%, #2E7D32 100%); padding: 12px 15px;">
                            <span class="text-white fw-bold small" style="letter-spacing: 0.5px;">
                                <i class="fas fa-code me-2"></i>FTIK - TEKNIK INFORMATIKA
                            </span>
                        </div>
                        <div class="card-img-container position-relative" style="height: 250px; background: linear-gradient(135deg, #f5f5f5 0%, #e9e9e9 100%); display: flex; align-items: center; justify-content: center;">
                            <img src="https://via.placeholder.com/250x350?text=Algoritma+dan+Struktur+Data"
                                 alt="Book Cover"
                                 class="img-fluid"
                                 style="max-height: 100%; object-fit: cover;">
                            <div class="badge bg-danger position-absolute top-0 end-0 m-3">
                                <i class="fas fa-star me-1"></i>Populer
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2 text-truncate" title="Algoritma dan Struktur Data">
                                Algoritma dan Struktur Data
                            </h6>
                            <p class="card-text text-muted small mb-3">
                                <i class="fas fa-user me-2"></i>Dr. Ahmad Heryanto
                            </p>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-sm btn-outline-success flex-grow-1">
                                    <i class="fas fa-eye me-1"></i>Lihat
                                </a>
                                <a href="#" class="btn btn-sm btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-top p-2 text-center">
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>234 views
                                <span class="mx-2">•</span>
                                <i class="fas fa-download me-1"></i>45 downloads
                            </small>
                        </div>
                    </div>
                </div>

                <!-- CARD 2 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden hover-card">
                        <div class="card-category-header" style="background: linear-gradient(135deg, #1a3a3a 0%, #2E7D32 100%); padding: 12px 15px;">
                            <span class="text-white fw-bold small" style="letter-spacing: 0.5px;">
                                <i class="fas fa-database me-2"></i>FTIK - SISTEM INFORMASI
                            </span>
                        </div>
                        <div class="card-img-container position-relative" style="height: 250px; background: linear-gradient(135deg, #f5f5f5 0%, #e9e9e9 100%); display: flex; align-items: center; justify-content: center;">
                            <img src="https://via.placeholder.com/250x350?text=Database+Design"
                                 alt="Book Cover"
                                 class="img-fluid"
                                 style="max-height: 100%; object-fit: cover;">
                            <div class="badge bg-info position-absolute top-0 end-0 m-3">
                                <i class="fas fa-crown me-1"></i>Best Seller
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2 text-truncate" title="Desain Database Relasional">
                                Desain Database Relasional
                            </h6>
                            <p class="card-text text-muted small mb-3">
                                <i class="fas fa-user me-2"></i>Prof. Bambang Sutejo
                            </p>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-sm btn-outline-success flex-grow-1">
                                    <i class="fas fa-eye me-1"></i>Lihat
                                </a>
                                <a href="#" class="btn btn-sm btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-top p-2 text-center">
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>512 views
                                <span class="mx-2">•</span>
                                <i class="fas fa-download me-1"></i>128 downloads
                            </small>
                        </div>
                    </div>
                </div>

                <!-- CARD 3 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden hover-card">
                        <div class="card-category-header" style="background: linear-gradient(135deg, #1a3a3a 0%, #2E7D32 100%); padding: 12px 15px;">
                            <span class="text-white fw-bold small" style="letter-spacing: 0.5px;">
                                <i class="fas fa-cloud me-2"></i>FTIK - WEB ENGINEERING
                            </span>
                        </div>
                        <div class="card-img-container position-relative" style="height: 250px; background: linear-gradient(135deg, #f5f5f5 0%, #e9e9e9 100%); display: flex; align-items: center; justify-content: center;">
                            <img src="https://via.placeholder.com/250x350?text=Web+Development"
                                 alt="Book Cover"
                                 class="img-fluid"
                                 style="max-height: 100%; object-fit: cover;">
                            <div class="badge bg-warning text-dark position-absolute top-0 end-0 m-3">
                                <i class="fas fa-certificate me-1"></i>Premium
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2 text-truncate" title="Full-Stack Web Development dengan Laravel">
                                Full-Stack Web Development
                            </h6>
                            <p class="card-text text-muted small mb-3">
                                <i class="fas fa-user me-2"></i>Dr. Siti Nurhaliza
                            </p>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-sm btn-outline-success flex-grow-1">
                                    <i class="fas fa-eye me-1"></i>Lihat
                                </a>
                                <a href="#" class="btn btn-sm btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-top p-2 text-center">
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>189 views
                                <span class="mx-2">•</span>
                                <i class="fas fa-download me-1"></i>67 downloads
                            </small>
                        </div>
                    </div>
                </div>

                <!-- CARD 4 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden hover-card">
                        <div class="card-category-header" style="background: linear-gradient(135deg, #1a3a3a 0%, #2E7D32 100%); padding: 12px 15px;">
                            <span class="text-white fw-bold small" style="letter-spacing: 0.5px;">
                                <i class="fas fa-brain me-2"></i>FTIK - ARTIFICIAL INTELLIGENCE
                            </span>
                        </div>
                        <div class="card-img-container position-relative" style="height: 250px; background: linear-gradient(135deg, #f5f5f5 0%, #e9e9e9 100%); display: flex; align-items: center; justify-content: center;">
                            <img src="https://via.placeholder.com/250x350?text=Machine+Learning"
                                 alt="Book Cover"
                                 class="img-fluid"
                                 style="max-height: 100%; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2 text-truncate" title="Machine Learning: Konsep dan Implementasi">
                                Machine Learning: Konsep & Implementasi
                            </h6>
                            <p class="card-text text-muted small mb-3">
                                <i class="fas fa-user me-2"></i>Dr. Rudi Hartono
                            </p>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-sm btn-outline-success flex-grow-1">
                                    <i class="fas fa-eye me-1"></i>Lihat
                                </a>
                                <a href="#" class="btn btn-sm btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-top p-2 text-center">
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>378 views
                                <span class="mx-2">•</span>
                                <i class="fas fa-download me-1"></i>92 downloads
                            </small>
                        </div>
                    </div>
                </div>

                <!-- CARD 5 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden hover-card">
                        <div class="card-category-header" style="background: linear-gradient(135deg, #1a3a3a 0%, #2E7D32 100%); padding: 12px 15px;">
                            <span class="text-white fw-bold small" style="letter-spacing: 0.5px;">
                                <i class="fas fa-shield-alt me-2"></i>FTIK - SECURITY
                            </span>
                        </div>
                        <div class="card-img-container position-relative" style="height: 250px; background: linear-gradient(135deg, #f5f5f5 0%, #e9e9e9 100%); display: flex; align-items: center; justify-content: center;">
                            <img src="https://via.placeholder.com/250x350?text=Cybersecurity"
                                 alt="Book Cover"
                                 class="img-fluid"
                                 style="max-height: 100%; object-fit: cover;">
                            <div class="badge bg-danger position-absolute top-0 end-0 m-3">
                                <i class="fas fa-lock me-1"></i>Secure
                            </div>
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2 text-truncate" title="Keamanan Siber dan Enkripsi Data">
                                Keamanan Siber & Enkripsi Data
                            </h6>
                            <p class="card-text text-muted small mb-3">
                                <i class="fas fa-user me-2"></i>Prof. Ari Wirawan
                            </p>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-sm btn-outline-success flex-grow-1">
                                    <i class="fas fa-eye me-1"></i>Lihat
                                </a>
                                <a href="#" class="btn btn-sm btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-top p-2 text-center">
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>445 views
                                <span class="mx-2">•</span>
                                <i class="fas fa-download me-1"></i>134 downloads
                            </small>
                        </div>
                    </div>
                </div>

                <!-- CARD 6 -->
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0 overflow-hidden hover-card">
                        <div class="card-category-header" style="background: linear-gradient(135deg, #1a3a3a 0%, #2E7D32 100%); padding: 12px 15px;">
                            <span class="text-white fw-bold small" style="letter-spacing: 0.5px;">
                                <i class="fas fa-project-diagram me-2"></i>FTIK - NETWORK
                            </span>
                        </div>
                        <div class="card-img-container position-relative" style="height: 250px; background: linear-gradient(135deg, #f5f5f5 0%, #e9e9e9 100%); display: flex; align-items: center; justify-content: center;">
                            <img src="https://via.placeholder.com/250x350?text=Computer+Network"
                                 alt="Book Cover"
                                 class="img-fluid"
                                 style="max-height: 100%; object-fit: cover;">
                        </div>
                        <div class="card-body">
                            <h6 class="card-title fw-bold mb-2 text-truncate" title="Jaringan Komputer dan Telekomunikasi">
                                Jaringan Komputer & Telekomunikasi
                            </h6>
                            <p class="card-text text-muted small mb-3">
                                <i class="fas fa-user me-2"></i>Dr. Hendra Gunawan
                            </p>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-sm btn-outline-success flex-grow-1">
                                    <i class="fas fa-eye me-1"></i>Lihat
                                </a>
                                <a href="#" class="btn btn-sm btn-success flex-grow-1">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                        </div>
                        <div class="card-footer bg-light border-top p-2 text-center">
                            <small class="text-muted">
                                <i class="fas fa-eye me-1"></i>267 views
                                <span class="mx-2">•</span>
                                <i class="fas fa-download me-1"></i>78 downloads
                            </small>
                        </div>
                    </div>
                </div>

            </div>

            <!-- PAGINATION -->
            <nav aria-label="Page navigation" class="mt-5">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link" href="#" tabindex="-1">
                            <i class="fas fa-chevron-left me-2"></i>Sebelumnya
                        </a>
                    </li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                    <li class="page-item"><a class="page-link" href="#">5</a></li>
                    <li class="page-item">
                        <a class="page-link" href="#">
                            Berikutnya
                            <i class="fas fa-chevron-right ms-2"></i>
                        </a>
                    </li>
                </ul>
            </nav>

        </div>

    </div>
</div>

<!-- ===== CSS KHUSUS HALAMAN E-BOOK ===== -->
<style>
    body {
        background-color: #ffffff;
    }

    .container-fluid {
        margin: 0;
        padding: 0;
    }

    .row {
        margin: 0;
    }

    .col-lg-3, .col-lg-9 {
        padding: 0;
    }

    .col-lg-9 {
        padding: 2rem;
    }

    .breadcrumb {
        font-size: 0.95rem;
    }

    .breadcrumb-item + .breadcrumb-item::before {
        content: "/";
        color: #6c757d;
    }

    .breadcrumb-item.active {
        color: #495057;
    }

    .input-group-lg .form-control {
        padding: 0.75rem 1rem;
        font-size: 1rem;
    }

    .input-group-lg .input-group-text {
        padding: 0.75rem 1rem;
        border: 1px solid #dee2e6;
    }

    .input-group-text {
        background: white;
    }

    #ebookSearchInput::placeholder {
        color: #adb5bd;
    }

    .hover-card {
        transition: all 0.3s ease;
    }

    .hover-card:hover {
        box-shadow: 0 8px 20px rgba(46, 125, 50, 0.15) !important;
        transform: translateY(-4px);
    }

    .card-category-header {
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        font-weight: 600;
    }

    .card-img-container {
        border-bottom: 1px solid #e9ecef;
    }

    .card-title {
        color: #212529;
        font-size: 0.95rem;
        line-height: 1.4;
    }

    .card-text {
        font-size: 0.9rem;
    }

    .btn-outline-success {
        border-color: #2E7D32;
        color: #2E7D32;
    }

    .btn-outline-success:hover {
        background-color: #2E7D32;
        color: white;
        border-color: #2E7D32;
    }

    .btn-success {
        background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%);
        border: none;
        color: white;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #1B5E20 0%, #0d3d1a 100%);
        color: white;
    }

    .badge {
        font-size: 0.75rem;
        padding: 4px 8px;
        font-weight: 600;
    }

    .pagination .page-link {
        color: #2E7D32;
        border-color: #dee2e6;
    }

    .pagination .page-item.active .page-link {
        background-color: #2E7D32;
        border-color: #2E7D32;
    }

    .pagination .page-link:hover {
        color: #1B5E20;
        background-color: #e9ecef;
        border-color: #dee2e6;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .col-lg-9 {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 0.85rem;
        }

        .btn-sm {
            font-size: 0.8rem;
            padding: 0.35rem 0.5rem;
        }
    }

    @media (max-width: 576px) {
        .col-lg-9 {
            padding: 1rem;
        }

        .breadcrumb {
            font-size: 0.85rem;
            padding: 0.5rem;
        }

        .input-group-lg {
            gap: 0;
        }

        .input-group-lg .form-control,
        .input-group-lg .input-group-text,
        .input-group-lg .btn {
            padding: 0.5rem;
            font-size: 0.9rem;
        }

        .card-img-container {
            height: 180px !important;
        }

        .btn-sm {
            font-size: 0.75rem;
            padding: 0.25rem 0.4rem;
        }

        .mb-5 {
            margin-bottom: 1.5rem !important;
        }
    }
</style>

<!-- ===== JAVASCRIPT PENCARIAN & FILTER ===== -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('ebookSearchInput');
        
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const cards = document.querySelectorAll('.hover-card');

            cards.forEach(card => {
                const title = card.querySelector('.card-title').textContent.toLowerCase();
                const author = card.querySelector('.card-text').textContent.toLowerCase();
                const category = card.querySelector('.card-category-header span').textContent.toLowerCase();

                if (title.includes(searchTerm) || author.includes(searchTerm) || category.includes(searchTerm)) {
                    card.closest('.col-md-6').style.display = 'block';
                } else {
                    card.closest('.col-md-6').style.display = 'none';
                }
            });
        });
    });
</script>

@endsection
