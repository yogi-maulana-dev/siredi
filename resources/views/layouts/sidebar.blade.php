<!-- ========================================
     SIDEBAR FILTER COMPONENT - SIREDI UML
     Responsive & Sticky Sidebar dengan Filter Accordion
     ======================================== -->

<aside class="sidebar-container bg-white sticky-top d-none d-lg-block">
    <!-- SIDEBAR FILTER WRAPPER -->
    <div class="sidebar-wrapper">

        <!-- ===== BLOK ATAS: ALL OF SIREDI UML ===== -->
        <div class="sidebar-block mb-4">
            <div class="sidebar-header bg-danger-light">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-archive me-2"></i>All of SIREDI UML
                </h5>
            </div>

            <nav class="sidebar-menu">
                <!-- Collection Accordion -->
                <div class="sidebar-menu-item border-bottom">
                    <button class="sidebar-toggle w-100 text-start py-3 px-3 bg-transparent border-0 d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" 
                            data-bs-target="#collapseCollection">
                        <span class="menu-text">
                            <i class="fas fa-layer-group me-2 text-muted"></i>Collection
                        </span>
                        <span class="toggle-icon">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </button>
                    <div class="collapse" id="collapseCollection">
                        <div class="submenu-list bg-light ps-5 py-2">
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-bookmark me-2 text-muted"></i>Journal Articles
                                <span class="badge bg-secondary-subtle text-dark ms-2">145</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-bookmark me-2 text-muted"></i>Thesis
                                <span class="badge bg-secondary-subtle text-dark ms-2">87</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-bookmark me-2 text-muted"></i>Textbooks
                                <span class="badge bg-secondary-subtle text-dark ms-2">234</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-bookmark me-2 text-muted"></i>Proceedings
                                <span class="badge bg-secondary-subtle text-dark ms-2">56</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- By Issue Date Accordion -->
                <div class="sidebar-menu-item border-bottom">
                    <button class="sidebar-toggle w-100 text-start py-3 px-3 bg-transparent border-0 d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" 
                            data-bs-target="#collapseIssueDate">
                        <span class="menu-text">
                            <i class="fas fa-calendar me-2 text-muted"></i>By Issue Date
                        </span>
                        <span class="toggle-icon">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </button>
                    <div class="collapse" id="collapseIssueDate">
                        <div class="submenu-list bg-light ps-5 py-2">
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-calendar-alt me-2 text-muted"></i>2026
                                <span class="badge bg-secondary-subtle text-dark ms-2">89</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-calendar-alt me-2 text-muted"></i>2025
                                <span class="badge bg-secondary-subtle text-dark ms-2">156</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-calendar-alt me-2 text-muted"></i>2024
                                <span class="badge bg-secondary-subtle text-dark ms-2">203</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-calendar-alt me-2 text-muted"></i>2023
                                <span class="badge bg-secondary-subtle text-dark ms-2">178</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Authors Accordion -->
                <div class="sidebar-menu-item border-bottom">
                    <button class="sidebar-toggle w-100 text-start py-3 px-3 bg-transparent border-0 d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" 
                            data-bs-target="#collapseAuthors">
                        <span class="menu-text">
                            <i class="fas fa-user-tie me-2 text-muted"></i>Authors
                        </span>
                        <span class="toggle-icon">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </button>
                    <div class="collapse" id="collapseAuthors">
                        <div class="submenu-list bg-light ps-5 py-2">
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-user me-2 text-muted"></i>Dr. Ahmad Heryanto
                                <span class="badge bg-secondary-subtle text-dark ms-2">12</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-user me-2 text-muted"></i>Prof. Bambang Sutejo
                                <span class="badge bg-secondary-subtle text-dark ms-2">8</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-user me-2 text-muted"></i>Dr. Siti Nurhaliza
                                <span class="badge bg-secondary-subtle text-dark ms-2">15</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Titles Link (No Accordion) -->
                <div class="sidebar-menu-item border-bottom">
                    <a href="#" class="py-3 px-3 text-decoration-none text-dark d-flex align-items-center hover-item">
                        <i class="fas fa-heading me-2 text-muted"></i>Titles
                    </a>
                </div>

                <!-- Subjects Accordion -->
                <div class="sidebar-menu-item">
                    <button class="sidebar-toggle w-100 text-start py-3 px-3 bg-transparent border-0 d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" 
                            data-bs-target="#collapseSubjects">
                        <span class="menu-text">
                            <i class="fas fa-tag me-2 text-muted"></i>Subjects
                        </span>
                        <span class="toggle-icon">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                    </button>
                    <div class="collapse" id="collapseSubjects">
                        <div class="submenu-list bg-light ps-5 py-2">
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-tag me-2 text-muted"></i>Teknik Informatika
                                <span class="badge bg-secondary-subtle text-dark ms-2">89</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-tag me-2 text-muted"></i>Sistem Informasi
                                <span class="badge bg-secondary-subtle text-dark ms-2">67</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-tag me-2 text-muted"></i>Teknik Industri
                                <span class="badge bg-secondary-subtle text-dark ms-2">54</span>
                            </a>
                            <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                <i class="fas fa-tag me-2 text-muted"></i>Manajemen
                                <span class="badge bg-secondary-subtle text-dark ms-2">43</span>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <!-- ===== BLOK BAWAH: TOP KEYWORD ===== -->
        <div class="sidebar-block">
            <div class="sidebar-header bg-danger-light">
                <h5 class="mb-0 fw-bold text-dark">
                    <i class="fas fa-fire me-2"></i>Top Keywords
                </h5>
            </div>

            <div class="keyword-list p-3">
                <a href="#" class="keyword-tag d-flex align-items-center justify-content-between mb-2 py-2 px-3 rounded-3 hover-item">
                    <span class="keyword-text">
                        <i class="fas fa-tag me-2 text-muted"></i>
                        <span class="text-truncate">Machine Learning</span>
                    </span>
                    <span class="badge bg-secondary-subtle text-dark">772</span>
                </a>

                <a href="#" class="keyword-tag d-flex align-items-center justify-content-between mb-2 py-2 px-3 rounded-3 hover-item">
                    <span class="keyword-text">
                        <i class="fas fa-tag me-2 text-muted"></i>
                        <span class="text-truncate">Web Development</span>
                    </span>
                    <span class="badge bg-secondary-subtle text-dark">69</span>
                </a>

                <a href="#" class="keyword-tag d-flex align-items-center justify-content-between mb-2 py-2 px-3 rounded-3 hover-item">
                    <span class="keyword-text">
                        <i class="fas fa-tag me-2 text-muted"></i>
                        <span class="text-truncate">Database Design</span>
                    </span>
                    <span class="badge bg-secondary-subtle text-dark">61</span>
                </a>

                <a href="#" class="keyword-tag d-flex align-items-center justify-content-between mb-2 py-2 px-3 rounded-3 hover-item">
                    <span class="keyword-text">
                        <i class="fas fa-tag me-2 text-muted"></i>
                        <span class="text-truncate">Cloud Computing</span>
                    </span>
                    <span class="badge bg-secondary-subtle text-dark">48</span>
                </a>

                <a href="#" class="keyword-tag d-flex align-items-center justify-content-between mb-2 py-2 px-3 rounded-3 hover-item">
                    <span class="keyword-text">
                        <i class="fas fa-tag me-2 text-muted"></i>
                        <span class="text-truncate">Artificial Intelligence</span>
                    </span>
                    <span class="badge bg-secondary-subtle text-dark">156</span>
                </a>

                <a href="#" class="keyword-tag d-flex align-items-center justify-content-between mb-2 py-2 px-3 rounded-3 hover-item">
                    <span class="keyword-text">
                        <i class="fas fa-tag me-2 text-muted"></i>
                        <span class="text-truncate">Network Security</span>
                    </span>
                    <span class="badge bg-secondary-subtle text-dark">38</span>
                </a>

                <a href="#" class="keyword-tag d-flex align-items-center justify-content-between mb-2 py-2 px-3 rounded-3 hover-item">
                    <span class="keyword-text">
                        <i class="fas fa-tag me-2 text-muted"></i>
                        <span class="text-truncate">Mobile Apps</span>
                    </span>
                    <span class="badge bg-secondary-subtle text-dark">92</span>
                </a>
            </div>
        </div>

    </div>
</aside>

<!-- MOBILE SIDEBAR TOGGLE BUTTON -->
<button class="btn btn-outline-secondary d-lg-none position-fixed bottom-3 end-3 rounded-circle shadow-lg"
        id="sidebarToggleMobile"
        style="width: 50px; height: 50px; z-index: 1040;">
    <i class="fas fa-filter"></i>
</button>

<!-- MOBILE OFFCANVAS SIDEBAR -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
    <div class="offcanvas-header bg-danger-light">
        <h5 class="offcanvas-title fw-bold" id="mobileSidebarLabel">SIREDI UML Filters</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <!-- Duplicate sidebar content for mobile -->
        <div class="sidebar-wrapper">
            <div class="sidebar-block mb-4">
                <div class="sidebar-header bg-danger-light">
                    <h5 class="mb-0 fw-bold text-dark px-3 py-2">
                        <i class="fas fa-archive me-2"></i>All of SIREDI UML
                    </h5>
                </div>
                <nav class="sidebar-menu">
                    <!-- Same accordion items as desktop -->
                    <div class="sidebar-menu-item border-bottom">
                        <button class="sidebar-toggle w-100 text-start py-3 px-3 bg-transparent border-0 d-flex justify-content-between align-items-center"
                                data-bs-toggle="collapse" 
                                data-bs-target="#mobileCollapseCollection">
                            <span class="menu-text">
                                <i class="fas fa-layer-group me-2 text-muted"></i>Collection
                            </span>
                            <span class="toggle-icon">
                                <i class="fas fa-chevron-right"></i>
                            </span>
                        </button>
                        <div class="collapse" id="mobileCollapseCollection">
                            <div class="submenu-list bg-light ps-5 py-2">
                                <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                    <i class="fas fa-bookmark me-2 text-muted"></i>Journal Articles
                                    <span class="badge bg-secondary-subtle text-dark ms-2">145</span>
                                </a>
                                <a href="#" class="d-block py-2 text-decoration-none text-dark small hover-item">
                                    <i class="fas fa-bookmark me-2 text-muted"></i>Thesis
                                    <span class="badge bg-secondary-subtle text-dark ms-2">87</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- ===== CUSTOM CSS UNTUK SIDEBAR ===== -->
<style>
    .sidebar-container {
        top: 0;
        background: #ffffff;
        border-right: 1px solid #e9ecef;
        max-height: 100vh;
        overflow-y: auto;
        padding: 0;
    }

    .sidebar-wrapper {
        padding: 20px 0;
    }

    .sidebar-block {
        margin-bottom: 30px;
        border-bottom: 1px solid #f0f0f0;
        padding-bottom: 20px;
    }

    .sidebar-block:last-child {
        border-bottom: none;
    }

    .sidebar-header {
        background: linear-gradient(135deg, rgba(192, 57, 43, 0.08) 0%, rgba(169, 0, 0, 0.05) 100%);
        padding: 15px 20px;
        border-left: 4px solid #c03927;
        margin-bottom: 0;
    }

    .bg-danger-light {
        background: rgba(192, 57, 43, 0.08);
    }

    .sidebar-header h5 {
        font-size: 0.95rem;
        letter-spacing: 0.3px;
    }

    .sidebar-menu {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sidebar-menu-item {
        position: relative;
    }

    .sidebar-toggle {
        transition: all 0.3s ease;
        color: #495057;
        font-size: 0.95rem;
    }

    .sidebar-toggle:hover {
        background-color: #f8f9fa !important;
        color: #212529;
    }

    .sidebar-toggle .toggle-icon {
        transition: transform 0.3s ease;
    }

    .sidebar-toggle[aria-expanded="true"] .toggle-icon {
        transform: rotate(90deg);
    }

    .sidebar-menu-item a {
        transition: all 0.2s ease;
        font-size: 0.93rem;
    }

    .sidebar-menu-item a:hover {
        background-color: #f8f9fa;
        padding-left: calc(0.75rem + 2px);
    }

    .submenu-list {
        border-left: 2px solid #dee2e6;
    }

    .submenu-list a {
        transition: all 0.2s ease;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .submenu-list a:hover {
        background-color: #e8e8e8;
        padding-left: calc(1.25rem + 2px);
    }

    .keyword-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .keyword-tag {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        transition: all 0.2s ease;
        text-decoration: none;
        color: inherit;
        white-space: nowrap;
    }

    .keyword-tag:hover {
        background-color: #e9ecef;
        border-color: #dee2e6;
        transform: translateX(4px);
    }

    .keyword-text {
        min-width: 0;
        flex: 1;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .keyword-text span {
        display: inline-block;
        max-width: 140px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .badge {
        border-radius: 50px;
        padding: 4px 10px;
        font-size: 0.75rem;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .bg-secondary-subtle {
        background: #e2e3e5 !important;
    }

    .hover-item {
        position: relative;
    }

    .hover-item::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: #c03927;
        transition: width 0.2s ease;
    }

    .menu-text {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    /* Mobile responsiveness */
    @media (max-width: 991px) {
        .sidebar-container {
            display: none;
        }

        #sidebarToggleMobile {
            background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%);
            border: none;
            color: white;
        }

        #sidebarToggleMobile:hover {
            background: linear-gradient(135deg, #1B5E20 0%, #0d3d1a 100%);
            color: white;
        }

        .offcanvas-header {
            border-bottom: 2px solid #e9ecef;
        }
    }

    /* Scrollbar styling */
    .sidebar-container::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar-container::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .sidebar-container::-webkit-scrollbar-thumb {
        background: #c0c0c0;
        border-radius: 3px;
    }

    .sidebar-container::-webkit-scrollbar-thumb:hover {
        background: #a0a0a0;
    }
</style>

<!-- ===== JAVASCRIPT UNTUK ACCORDION & TOGGLE ===== -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile sidebar toggle
        const sidebarToggleMobile = document.getElementById('sidebarToggleMobile');
        const mobileSidebar = document.getElementById('mobileSidebar');

        if (sidebarToggleMobile) {
            sidebarToggleMobile.addEventListener('click', function() {
                const offcanvas = new bootstrap.Offcanvas(mobileSidebar);
                offcanvas.show();
            });
        }

        // Accordion toggle animations
        document.querySelectorAll('.sidebar-toggle').forEach(button => {
            button.addEventListener('click', function() {
                const icon = this.querySelector('.toggle-icon i');
                if (this.getAttribute('aria-expanded') === 'true') {
                    icon.classList.remove('fa-chevron-right');
                    icon.classList.add('fa-chevron-down');
                } else {
                    icon.classList.remove('fa-chevron-down');
                    icon.classList.add('fa-chevron-right');
                }
            });
        });
    });
</script>
