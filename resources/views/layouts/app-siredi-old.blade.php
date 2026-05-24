<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - SIREDI UML</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-dark: #1B5E20;
            --primary-main: #2E7D32;
            --primary-light: #4CAF50;
            --accent-olive: #558B2F;
            --text-dark: #1F2937;
            --crimson-dark: #1B5E20;
            --crimson-main: #2E7D32;
            --crimson-light: #4CAF50;
        }
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #F9FAFB;
            color: var(--text-dark);
        }
        
        /* Top Info Bar */
        .top-info-bar {
            background-color: #2C2C2C;
            color: white;
            font-size: 0.85rem;
            padding: 8px 0;
        }
        
        .top-info-bar a {
            color: white;
            text-decoration: none;
        }
        
        .top-info-bar a:hover {
            color: var(--crimson-light);
        }
        
        .info-item {
            display: inline-block;
            margin-right: 30px;
        }
        
        .info-item i {
            margin-right: 5px;
            color: var(--crimson-main);
        }
        
        /* Navbar */
        .navbar-main {
            background: linear-gradient(135deg, var(--crimson-dark) 0%, var(--crimson-main) 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 12px 0;
        }
        
        .navbar-brand {
            font-weight: 800;
            font-size: 1.3rem;
            color: white !important;
        }
        
        .navbar-brand i {
            margin-right: 8px;
            color: var(--crimson-light);
        }
        
        .nav-link {
            color: rgba(255,255,255,0.85) !important;
            font-weight: 500;
            margin: 0 8px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover,
        .nav-link.active {
            color: white !important;
            text-shadow: 0 0 8px rgba(255,255,255,0.3);
        }
        
        .dropdown-menu {
            background-color: var(--crimson-main);
            border: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        }
        
        .dropdown-item {
            color: white;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover,
        .dropdown-item.active {
            background-color: var(--crimson-light);
            color: white;
        }

        .dropdown-divider {
            border-color: rgba(255,255,255,0.2);
            margin: 6px 0;
        }

        .dropdown-item i {
            margin-right: 8px;
            min-width: 20px;
            text-align: center;
        }

        /* Admin menu items styling */
        .dropdown-menu .dropdown-item:nth-child(n+6):nth-child(-n+8) {
            font-weight: 500;
            color: #C8E6C9;
        }

        .dropdown-menu .dropdown-item:nth-child(n+6):nth-child(-n+8):hover {
            background-color: rgba(255,255,255,0.15);
            color: white;
        }
            color: white;
        }
        
        /* Search Bar */
        .search-bar {
            background-color: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px;
            padding: 6px 16px;
            color: white;
        }
        
        .search-bar::placeholder {
            color: rgba(255,255,255,0.6);
        }
        
        .search-bar:focus {
            background-color: rgba(255,255,255,0.25);
            border-color: rgba(255,255,255,0.5);
            box-shadow: none;
            color: white;
        }
        
        .btn-search {
            background-color: transparent;
            border: none;
            color: white;
            cursor: pointer;
            padding: 0 8px;
        }
        
        /* Main Layout */
        .main-container {
            display: grid;
            grid-template-columns: 280px 1fr;
            gap: 20px;
            margin-top: 20px;
            padding: 0 15px;
            min-height: 500px;
        }
        
        /* Sidebar */
        .sidebar {
            position: sticky;
            top: 100px;
            height: fit-content;
            display: block !important;
        }
        
        @media (max-width: 400px) {
            .main-container {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none !important;
            }
        }
        
        .sidebar-card {
            background: white;
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 20px;
            overflow: hidden;
        }
        
        .sidebar-card-header {
            background: linear-gradient(135deg, var(--crimson-dark) 0%, var(--crimson-main) 100%);
            color: white;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .sidebar-card-body {
            padding: 16px;
        }
        
        .search-input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #E5E7EB;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-bottom: 12px;
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--crimson-main);
            box-shadow: 0 0 0 3px rgba(196, 30, 58, 0.1);
        }
        
        .filter-item {
            display: flex;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid #F3F4F6;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .filter-item:last-child {
            border-bottom: none;
        }
        
        .filter-item:hover {
            background-color: #F9FAFB;
            padding-left: 4px;
        }
        
        .filter-item input[type="checkbox"] {
            margin-right: 10px;
            accent-color: var(--crimson-main);
            cursor: pointer;
        }
        
        .filter-label {
            flex-grow: 1;
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .filter-badge {
            background-color: var(--crimson-main);
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .btn-filter {
            width: 100%;
            background-color: var(--crimson-main);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 6px;
            font-weight: 600;
            margin-top: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-filter:hover {
            background-color: var(--crimson-dark);
        }
        
        .tag-cloud {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        
        .tag {
            background-color: #E5E7EB;
            color: var(--text-dark);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        
        .tag:hover {
            background-color: var(--crimson-light);
            color: white;
        }
        
        /* Content Area */
        .content {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            min-height: 400px;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #2E7D32 0%, #1B5E20 100%);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        footer h5 {
            font-weight: 700;
            margin-bottom: 16px;
            color: #4CAF50;
        }
        
        footer a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        footer a:hover {
            color: #4CAF50;
        }
        
        footer .footer-divider {
            border-color: rgba(255,255,255,0.15);
        }
        
        /* Utilities */
        .badge-crimson {
            background-color: var(--crimson-main);
        }
        
        .btn-primary-crimson {
            background-color: var(--crimson-main);
            border-color: var(--crimson-main);
        }
        
        .btn-primary-crimson:hover {
            background-color: var(--crimson-dark);
            border-color: var(--crimson-dark);
        }
        
        .alert-crimson {
            background-color: #E8F5E9;
            border-color: var(--primary-light);
            color: var(--primary-dark);
        }
        
        .breadcrumb {
            background-color: transparent;
            padding: 0 0 16px 0;
            margin-bottom: 16px;
        }
        
        .breadcrumb-item.active {
            color: var(--crimson-main);
            font-weight: 600;
        }
    </style>
    @yield('css')
</head>
<body>
    <!-- Top Info Bar -->
    <div class="top-info-bar">
        <div class="container">
            <div class="info-item">
                <i class="fas fa-phone"></i>
                <a href="tel:+622178030188">Telp: (0721) 8030188</a>
            </div>
            <div class="info-item">
                <i class="fas fa-envelope"></i>
                <a href="mailto:info@uml.ac.id">Email: info@uml.ac.id</a>
            </div>
        </div>
    </div>

    <!-- Main Navbar -->
    <nav class="navbar navbar-expand-lg navbar-main sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-book-open"></i> SIREDI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- Left Menu -->
                <ul class="navbar-nav me-auto">
                    {{-- Public menus (for all users) --}}
                    @php
                        $publicMenus = \App\Models\Menu::parentOnly()
                            ->active()
                            ->whereNull('permission')
                            ->orderBy('order')
                            ->get();
                    @endphp
                    
                    @foreach($publicMenus as $menu)
                        @if($menu->route)
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route($menu->route) }}">
                                    @if($menu->icon)
                                        <i class="{{ $menu->icon }}"></i>
                                    @endif
                                    {{ $menu->label }}
                                </a>
                            </li>
                        @endif
                    @endforeach
                </ul>
                
                <!-- Search Bar -->
                <div class="d-flex align-items-center me-3 mb-2 mb-lg-0">
                    <input type="text" class="search-bar" placeholder="Cari dokumen..." id="globalSearch">
                    <button class="btn-search" type="button" title="Search">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                
                <!-- Right Menu -->
                <ul class="navbar-nav ms-auto">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link btn btn-primary-crimson text-white px-3 rounded" href="{{ route('login') }}">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                    @else
                        <!-- Upload Button (Lecturer & Admin only) -->
                        @if(auth()->user()->hasAnyRole(['lecturer', 'admin']))
                            <li class="nav-item">
                                <a class="nav-link btn btn-primary-crimson text-white px-3 rounded me-2" href="{{ route('admin.documents.create') }}">
                                    <i class="fas fa-upload"></i> Upload
                                </a>
                            </li>
                        @endif
                        
                        <!-- User Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userMenu" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ auth()->user()->name }}
                                <span class="badge badge-crimson">{{ auth()->user()->getRoleNames()->first() ?? 'guest' }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userMenu">
                                <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i class="fas fa-id-card"></i> Profil Saya</a></li>
                                <li><a class="dropdown-item" href="{{ route('settings.security') }}"><i class="fas fa-lock"></i> Keamanan</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.activities') }}"><i class="fas fa-history"></i> Aktivitas</a></li>
                                @if(auth()->user()->hasRole('admin'))
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.collections.index') }}"><i class="fas fa-folder"></i> Kelola Koleksi</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.subjects.index') }}"><i class="fas fa-tags"></i> Kelola Subjek</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> Kelola Pengguna</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content with Sidebar -->
    <div class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="main-container">
            <!-- Sidebar (Hanya tampil untuk guest/lecturer/public) -->
            @if(!auth()->check() || auth()->user()->hasAnyRole(['lecturer', 'visitor', 'guest']))
                <aside class="sidebar">
                    <!-- Collections Filter -->
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <i class="fas fa-folder"></i> Collections
                        </div>
                        <div class="sidebar-card-body">
                            <input type="text" class="search-input" id="collectionSearch" placeholder="Cari koleksi...">
                            <div id="collectionList">
                                @php
                                    $collections = \App\Models\Collection::active()->ordered()->get();
                                @endphp
                                @foreach($collections as $collection)
                                    <div class="filter-item">
                                        <input type="checkbox" id="col{{ $collection->id }}" value="{{ $collection->id }}">
                                        <label class="filter-label" for="col{{ $collection->id }}">{{ $collection->name }}</label>
                                        <span class="filter-badge">{{ $collection->document_count }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <button class="btn-filter">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                    </div>

                    <!-- Subjects Filter -->
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <i class="fas fa-graduation-cap"></i> Program Studi
                        </div>
                        <div class="sidebar-card-body">
                            <input type="text" class="search-input" id="subjectSearch" placeholder="Cari program studi...">
                            <div id="subjectList">
                                @php
                                    $subjects = \App\Models\Subject::active()->ordered()->get();
                                @endphp
                                @foreach($subjects as $subject)
                                    <div class="filter-item">
                                        <input type="checkbox" id="sub{{ $subject->id }}" value="{{ $subject->id }}">
                                        <label class="filter-label" for="sub{{ $subject->id }}">{{ $subject->name }}</label>
                                        <span class="filter-badge">{{ $subject->document_count }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <button class="btn-filter">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                        </div>
                    </div>

                    <!-- Top Keywords -->
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <i class="fas fa-cloud"></i> Top Keywords
                        </div>
                        <div class="sidebar-card-body">
                            <div class="tag-cloud">
                                <span class="tag">Sistem Informasi</span>
                                <span class="tag">Black Box Testing</span>
                                <span class="tag">System Usability Scale</span>
                                <span class="tag">Website</span>
                                <span class="tag">Mobile</span>
                                <span class="tag">Database</span>
                                <span class="tag">API</span>
                                <span class="tag">Security</span>
                            </div>
                        </div>
                    </div>
                </aside>
            @endif

            <!-- Main Content -->
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row py-4">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5><i class="fas fa-book-open"></i> SIREDI</h5>
                    <p class="small">Sistem Informasi Repositori Digital - Universitas Muhammadiyah Lampung</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5>Links</h5>
                    <ul class="list-unstyled small">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="#">Tentang</a></li>
                        <li><a href="#">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Informasi</h5>
                    <p class="small">© 2026 Universitas Muhammadiyah Lampung. All rights reserved.</p>
                </div>
            </div>
            <hr class="footer-divider">
            <div class="text-center py-2 small">
                <p>Sistem Informasi Repositori Digital v1.0 | Powered by Laravel</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Collection search filter
        document.getElementById('collectionSearch')?.addEventListener('keyup', function(e) {
            const filter = this.value.toLowerCase();
            const items = document.querySelectorAll('#collectionList .filter-item');
            items.forEach(item => {
                const label = item.querySelector('.filter-label').textContent.toLowerCase();
                item.style.display = label.includes(filter) ? 'flex' : 'none';
            });
        });

        // Subject search filter
        document.getElementById('subjectSearch')?.addEventListener('keyup', function(e) {
            const filter = this.value.toLowerCase();
            const items = document.querySelectorAll('#subjectList .filter-item');
            items.forEach(item => {
                const label = item.querySelector('.filter-label').textContent.toLowerCase();
                item.style.display = label.includes(filter) ? 'flex' : 'none';
            });
        });
    </script>
    @yield('js')
</body>
</html>
