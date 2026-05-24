<!-- ========================================
     HALAMAN ABOUT (TENTANG KAMI)
     Dengan Sidebar & Konten Informasi Profesional
     ======================================== -->

@extends('layouts.app')

@section('title', 'About | SIREDI UML')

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
                        <i class="fas fa-info-circle me-2"></i>About
                    </li>
                </ol>
            </nav>

            <!-- PAGE TITLE -->
            <div class="mb-5">
                <h1 class="display-5 fw-bold mb-3" style="color: #1B5E20;">
                    <i class="fas fa-book-open me-3" style="color: #2E7D32;"></i>Tentang SIREDI UML
                </h1>
                <p class="lead text-muted">
                    Sistem Informasi Repositori Digital Universitas Muhammadiyah Lampung
                </p>
            </div>

            <!-- SECTION 1: PENGENALAN SISTEM -->
            <section class="about-section mb-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h3 class="card-title fw-bold mb-3" style="color: #2E7D32;">
                            <i class="fas fa-cube me-2"></i>Apa itu SIREDI?
                        </h3>
                        <p class="card-text text-justify mb-3">
                            <strong>SIREDI (Sistem Informasi Repositori Digital)</strong> adalah platform digital terintegrasi 
                            yang dikelola oleh Universitas Muhammadiyah Lampung untuk menyimpan, mengelola, dan mendistribusikan 
                            hasil karya akademik dan ilmiah. Sistem ini dirancang untuk memudahkan pencarian, akses, dan pemanfaatan 
                            sumber daya informasi digital yang berkualitas tinggi.
                        </p>
                        <p class="card-text text-justify">
                            SIREDI menjadi wadah sentral untuk mengumpulkan hasil penelitian, publikasi akademik, tesis, skripsi, 
                            dan berbagai karya ilmiah lainnya dari sivitas akademika Universitas Muhammadiyah Lampung. Dengan dukungan 
                            teknologi terkini, SIREDI memastikan setiap dokumen dapat diakses dengan mudah oleh seluruh komunitas akademik 
                            dan masyarakat luas.
                        </p>
                    </div>
                </div>
            </section>

            <!-- SECTION 2: VISI & MISI -->
            <section class="about-section mb-5">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #2E7D32;">
                            <div class="card-body p-4">
                                <h4 class="card-title fw-bold mb-3" style="color: #2E7D32;">
                                    <i class="fas fa-eye me-2"></i>Visi
                                </h4>
                                <p class="card-text text-justify">
                                    Menjadi sistem repositori digital yang terdepan, terpercaya, dan mudah diakses dalam mendukung 
                                    akselerasi penyebaran pengetahuan dan inovasi di Universitas Muhammadiyah Lampung serta berkontribusi 
                                    pada pengembangan ilmu pengetahuan nasional dan global.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #2E7D32;">
                            <div class="card-body p-4">
                                <h4 class="card-title fw-bold mb-3" style="color: #2E7D32;">
                                    <i class="fas fa-bullseye me-2"></i>Misi
                                </h4>
                                <ul class="mb-0 ps-3">
                                    <li class="mb-2">Menyediakan platform terpadu untuk manajemen konten digital akademik</li>
                                    <li class="mb-2">Memfasilitasi kolaborasi penelitian dan berbagi pengetahuan</li>
                                    <li class="mb-2">Meningkatkan visibility dan aksesibilitas karya ilmiah</li>
                                    <li>Mendukung standar internasional dalam pengorganisasian informasi digital</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 3: FITUR & KEUNGGULAN -->
            <section class="about-section mb-5">
                <h3 class="fw-bold mb-4" style="color: #2E7D32;">
                    <i class="fas fa-star me-2"></i>Fitur & Keunggulan
                </h3>
                
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="feature-card p-3 rounded-3 border" style="background: linear-gradient(135deg, rgba(46, 125, 50, 0.05) 0%, rgba(27, 94, 32, 0.05) 100%);">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" 
                                         style="width: 45px; height: 45px; background: #2E7D32; color: white;">
                                        <i class="fas fa-search fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-bold mb-2" style="color: #1B5E20;">Pencarian Canggih</h5>
                                    <p class="text-muted small mb-0">
                                        Fitur pencarian full-text dan filter mendalam untuk menemukan dokumen dengan cepat dan akurat.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card p-3 rounded-3 border" style="background: linear-gradient(135deg, rgba(46, 125, 50, 0.05) 0%, rgba(27, 94, 32, 0.05) 100%);">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" 
                                         style="width: 45px; height: 45px; background: #2E7D32; color: white;">
                                        <i class="fas fa-lock fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-bold mb-2" style="color: #1B5E20;">Keamanan Tinggi</h5>
                                    <p class="text-muted small mb-0">
                                        Enkripsi data, kontrol akses berbasis peran, dan audit trail komprehensif untuk keamanan maksimal.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card p-3 rounded-3 border" style="background: linear-gradient(135deg, rgba(46, 125, 50, 0.05) 0%, rgba(27, 94, 32, 0.05) 100%);">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" 
                                         style="width: 45px; height: 45px; background: #2E7D32; color: white;">
                                        <i class="fas fa-share-alt fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-bold mb-2" style="color: #1B5E20;">Interoperabilitas Global</h5>
                                    <p class="text-muted small mb-0">
                                        Kompatibel dengan OAI-PMH, Dublin Core, dan standar internasional lainnya untuk jangkauan maksimal.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card p-3 rounded-3 border" style="background: linear-gradient(135deg, rgba(46, 125, 50, 0.05) 0%, rgba(27, 94, 32, 0.05) 100%);">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" 
                                         style="width: 45px; height: 45px; background: #2E7D32; color: white;">
                                        <i class="fas fa-mobile-alt fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-bold mb-2" style="color: #1B5E20;">Mobile Friendly</h5>
                                    <p class="text-muted small mb-0">
                                        Desain responsif yang sempurna di semua perangkat untuk aksesibilitas maksimal.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card p-3 rounded-3 border" style="background: linear-gradient(135deg, rgba(46, 125, 50, 0.05) 0%, rgba(27, 94, 32, 0.05) 100%);">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" 
                                         style="width: 45px; height: 45px; background: #2E7D32; color: white;">
                                        <i class="fas fa-chart-line fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-bold mb-2" style="color: #1B5E20;">Analitik & Statistik</h5>
                                    <p class="text-muted small mb-0">
                                        Dashboard komprehensif untuk monitoring dan analisis penggunaan repositori.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="feature-card p-3 rounded-3 border" style="background: linear-gradient(135deg, rgba(46, 125, 50, 0.05) 0%, rgba(27, 94, 32, 0.05) 100%);">
                            <div class="d-flex align-items-start mb-3">
                                <div class="flex-shrink-0">
                                    <div class="d-flex align-items-center justify-content-center rounded-circle" 
                                         style="width: 45px; height: 45px; background: #2E7D32; color: white;">
                                        <i class="fas fa-sync-alt fa-lg"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h5 class="fw-bold mb-2" style="color: #1B5E20;">Sinkronisasi Otomatis</h5>
                                    <p class="text-muted small mb-0">
                                        Integrasi seamless dengan sistem indexing eksternal seperti Google Scholar, SINTA, dan GARUDA.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 4: JENIS KOLEKSI -->
            <section class="about-section mb-5">
                <h3 class="fw-bold mb-4" style="color: #2E7D32;">
                    <i class="fas fa-folder-open me-2"></i>Jenis Koleksi
                </h3>

                <div class="table-responsive">
                    <table class="table table-hover border">
                        <thead style="background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%); color: white;">
                            <tr>
                                <th><i class="fas fa-file-alt me-2"></i>Tipe Dokumen</th>
                                <th><i class="fas fa-align-left me-2"></i>Deskripsi</th>
                                <th class="text-end"><i class="fas fa-box me-2"></i>Jumlah</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Jurnal & Artikel</strong></td>
                                <td>Publikasi ilmiah dan artikel penelitian dari dosen dan peneliti</td>
                                <td class="text-end"><span class="badge bg-success">245</span></td>
                            </tr>
                            <tr>
                                <td><strong>Tesis & Disertasi</strong></td>
                                <td>Karya tulis mahasiswa program magister dan doktor</td>
                                <td class="text-end"><span class="badge bg-success">156</span></td>
                            </tr>
                            <tr>
                                <td><strong>Skripsi</strong></td>
                                <td>Tugas akhir mahasiswa program sarjana</td>
                                <td class="text-end"><span class="badge bg-success">834</span></td>
                            </tr>
                            <tr>
                                <td><strong>Buku & Textbook</strong></td>
                                <td>Buku ajar dan referensi akademik</td>
                                <td class="text-end"><span class="badge bg-success">67</span></td>
                            </tr>
                            <tr>
                                <td><strong>Prosiding</strong></td>
                                <td>Kumpulan makalah dari konferensi dan seminar</td>
                                <td class="text-end"><span class="badge bg-success">89</span></td>
                            </tr>
                            <tr style="background: rgba(46, 125, 50, 0.05);">
                                <td><strong>Total Dokumen</strong></td>
                                <td colspan="1"></td>
                                <td class="text-end"><strong style="color: #2E7D32; font-size: 1.1rem;">1,391</strong></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- SECTION 5: KONTAK PERPUSTAKAAN -->
            <section class="about-section mb-5">
                <h3 class="fw-bold mb-4" style="color: #2E7D32;">
                    <i class="fas fa-phone-alt me-2"></i>Hubungi Kami
                </h3>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3" style="color: #2E7D32;">
                                    <i class="fas fa-map-marker-alt me-2"></i>Lokasi
                                </h5>
                                <p class="mb-3 text-muted">
                                    Perpustakaan Universitas Muhammadiyah Lampung<br>
                                    Jl. Perintis Kemerdekaan, No. 33<br>
                                    Bandar Lampung 35142<br>
                                    Lampung, Indonesia
                                </p>

                                <h5 class="fw-bold mb-3" style="color: #2E7D32;">
                                    <i class="fas fa-clock me-2"></i>Jam Operasional
                                </h5>
                                <ul class="list-unstyled text-muted">
                                    <li><strong>Senin - Jumat:</strong> 08:00 - 17:00</li>
                                    <li><strong>Sabtu:</strong> 08:00 - 13:00</li>
                                    <li><strong>Minggu & Hari Libur:</strong> Tutup</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4">
                                <h5 class="fw-bold mb-3" style="color: #2E7D32;">
                                    <i class="fas fa-envelope me-2"></i>Kontak
                                </h5>
                                <ul class="list-unstyled mb-4">
                                    <li class="mb-3">
                                        <a href="tel:+62721701170" class="text-decoration-none" style="color: #2E7D32;">
                                            <i class="fas fa-phone me-2"></i>+62 721 701 170
                                        </a>
                                    </li>
                                    <li class="mb-3">
                                        <a href="tel:+62721784825" class="text-decoration-none" style="color: #2E7D32;">
                                            <i class="fas fa-fax me-2"></i>+62 721 784 825 (Fax)
                                        </a>
                                    </li>
                                    <li class="mb-3">
                                        <a href="mailto:perpustakaan@uml.ac.id" class="text-decoration-none" style="color: #2E7D32;">
                                            <i class="fas fa-at me-2"></i>perpustakaan@uml.ac.id
                                        </a>
                                    </li>
                                </ul>

                                <h5 class="fw-bold mb-3" style="color: #2E7D32;">
                                    <i class="fas fa-share-alt me-2"></i>Ikuti Kami
                                </h5>
                                <div class="d-flex gap-2">
                                    <a href="#" class="btn btn-sm rounded-circle" style="background: #3b5998; color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fab fa-facebook-f"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-circle" style="background: #1da1f2; color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fab fa-twitter"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-circle" style="background: #e1306c; color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fab fa-instagram"></i>
                                    </a>
                                    <a href="#" class="btn btn-sm rounded-circle" style="background: #0077b5; color: white; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <i class="fab fa-linkedin-in"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SECTION 6: FAQ -->
            <section class="about-section mb-5">
                <h3 class="fw-bold mb-4" style="color: #2E7D32;">
                    <i class="fas fa-question-circle me-2"></i>Pertanyaan Umum (FAQ)
                </h3>

                <div class="accordion" id="accordionFAQ">
                    <div class="accordion-item border mb-2 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                <i class="fas fa-question-circle me-2" style="color: #2E7D32;"></i>Apakah gratis menggunakan SIREDI?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body bg-light">
                                Ya, SIREDI dapat digunakan gratis oleh semua sivitas akademika Universitas Muhammadiyah Lampung dan 
                                masyarakat umum. Tidak ada biaya apapun untuk mengakses, membaca, atau mengunduh dokumen dari repositori.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border mb-2 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                <i class="fas fa-question-circle me-2" style="color: #2E7D32;"></i>Bagaimana cara mengunggah dokumen ke SIREDI?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body bg-light">
                                Anda dapat mengunggah dokumen melalui dashboard admin SIREDI dengan login terlebih dahulu. 
                                Dokumen akan melalui proses validasi dan persetujuan sebelum dipublikasikan di platform kami.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border mb-2 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                <i class="fas fa-question-circle me-2" style="color: #2E7D32;"></i>Format file apa saja yang didukung?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body bg-light">
                                SIREDI mendukung berbagai format dokumen seperti PDF, EPUB, DOC, DOCX, dan format lainnya. 
                                Untuk hasil terbaik, kami merekomendasikan format PDF untuk publikasi akhir.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item border mb-2 rounded-3">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                <i class="fas fa-question-circle me-2" style="color: #2E7D32;"></i>Bagaimana cara mengutip dokumen dari SIREDI?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionFAQ">
                            <div class="accordion-body bg-light">
                                Setiap dokumen di SIREDI dilengkapi dengan informasi metadata lengkap termasuk penulis, tanggal publikasi, 
                                dan identifikasi unik (URI). Anda dapat menggunakan informasi ini untuk membuat kutipan akademik yang proper 
                                sesuai format yang Anda gunakan (APA, Chicago, IEEE, dll).
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- DIVIDER -->
            <hr class="my-5">

            <!-- FOOTER CTA -->
            <div class="text-center py-4">
                <h4 class="fw-bold mb-3">Siap untuk Menjelajahi?</h4>
                <p class="text-muted mb-4">
                    Kunjungi perpustakaan digital kami dan temukan ribuan dokumen akademik berkualitas tinggi.
                </p>
                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="{{ route('ebook') }}" class="btn btn-lg" 
                       style="background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%); color: white;">
                        <i class="fas fa-book me-2"></i>Jelajahi E-Book
                    </a>
                    <a href="#" class="btn btn-lg btn-outline-success">
                        <i class="fas fa-envelope me-2"></i>Hubungi Perpustakaan
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- ===== CSS KHUSUS HALAMAN ABOUT ===== -->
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

    .about-section {
        animation: fadeInUp 0.6s ease;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        box-shadow: 0 8px 20px rgba(46, 125, 50, 0.15) !important;
        transform: translateY(-2px);
    }

    .feature-card {
        transition: all 0.2s ease;
    }

    .feature-card:hover {
        background: linear-gradient(135deg, rgba(46, 125, 50, 0.1) 0%, rgba(27, 94, 32, 0.1) 100%) !important;
        border-color: #2E7D32 !important;
        transform: translateX(4px);
    }

    .table {
        margin-bottom: 0;
    }

    .table thead {
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    .table tbody tr {
        border-color: #e9ecef;
    }

    .table tbody tr:hover {
        background-color: rgba(46, 125, 50, 0.03);
    }

    .btn-lg {
        padding: 0.75rem 2rem;
        font-weight: 600;
        letter-spacing: 0.5px;
        border-radius: 0.5rem;
        transition: all 0.3s ease;
    }

    .btn-lg:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    }

    .btn-outline-success {
        border: 2px solid #2E7D32;
        color: #2E7D32;
    }

    .btn-outline-success:hover {
        background-color: #2E7D32;
        color: white;
        border-color: #2E7D32;
    }

    .accordion-button {
        background-color: transparent;
        color: #212529;
        border-bottom: 1px solid #e9ecef;
        transition: all 0.2s ease;
    }

    .accordion-button:not(.collapsed) {
        background-color: rgba(46, 125, 50, 0.05);
        color: #2E7D32;
    }

    .accordion-button:focus {
        box-shadow: none;
        border-color: #2E7D32;
    }

    .accordion-body {
        line-height: 1.8;
        color: #495057;
    }

    .display-5 {
        letter-spacing: 0.5px;
    }

    /* Responsive */
    @media (max-width: 991px) {
        .col-lg-9 {
            padding: 1.5rem;
        }

        .display-5 {
            font-size: 2rem;
        }

        .btn-lg {
            padding: 0.6rem 1.5rem;
            font-size: 0.95rem;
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

        .display-5 {
            font-size: 1.5rem;
        }

        .table {
            font-size: 0.85rem;
        }

        .btn-lg {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            width: 100%;
        }

        .d-flex {
            flex-direction: column;
        }
    }
</style>

@endsection
