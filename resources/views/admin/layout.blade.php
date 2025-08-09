<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    @stack('styles')
    <style>
        :root {
            --primary: #2e7d32;
            --primary-light: #4caf50;
            --primary-dark: #1b5e20;
            --accent: #8bc34a;
            --white: #ffffff;
            --light: #f1f8e9;
            --gray: #6c757d;
            --dark: #212529;
            --sidebar-width: 280px;
            --container-margin: 1.5rem;
            --toggle-width: 60px;
            --sidebar-transition: 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            --mobile-header-height: 60px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            position: relative;
            overflow-x: hidden;
            touch-action: pan-y;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 30%, rgba(139, 195, 74, 0.1) 0%, transparent 30%),
                radial-gradient(circle at 80% 70%, rgba(46, 125, 50, 0.1) 0%, transparent 30%),
                linear-gradient(135deg, rgba(241, 248, 233, 0.9) 0%, rgba(241, 248, 233, 1) 100%);
            z-index: -1;
        }

        /* Improved Sidebar Design */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--primary-dark), var(--primary));
            color: var(--white);
            height: 100vh;
            position: fixed;
            transition: var(--sidebar-transition);
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transform: translateX(-100%);
        }

        .sidebar.active {
            transform: translateX(0);
            width: 85%;
            max-width: 300px;
        }

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar-brand {
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: flex-start;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            transition: var(--sidebar-transition);
            min-height: var(--mobile-header-height);
        }

        .sidebar-brand img {
            width: 36px;
            margin-right: 12px;
            transition: var(--sidebar-transition);
        }

        .sidebar-brand h2 {
            font-size: 1.1rem;
            font-weight: 600;
            white-space: nowrap;
            transition: var(--sidebar-transition);
        }

        .sidebar-menu {
            padding: 0.5rem 0;
            flex: 1;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: thin;
            scrollbar-color: var(--accent) rgba(255, 255, 255, 0.1);
        }

        .sidebar-menu::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-menu::-webkit-scrollbar-thumb {
            background-color: var(--accent);
            border-radius: 3px;
        }

        .sidebar-menu::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        .menu-header {
            padding: 0.75rem 1rem 0.25rem;
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            cursor: pointer;
        }

        .menu-header i {
            transition: transform 0.3s ease;
        }

        .menu-header.collapsed i {
            transform: rotate(-90deg);
        }

        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .submenu.show {
            max-height: 500px;
        }

        .menu-item {
            padding: 0.8rem 1rem 0.8rem 2rem;
            display: flex;
            align-items: center;
            color: var(--white);
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            margin: 0.15rem 0.5rem;
            border-radius: 6px;
            position: relative;
            overflow: hidden;
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.1) 0%, transparent 100%);
            transform: translateX(-100%);
            transition: transform 0.2s ease;
        }

        .menu-item:hover::before,
        .menu-item.active::before {
            transform: translateX(0);
        }

        .menu-item:hover, .menu-item.active {
            background-color: rgba(255, 255, 255, 0.08);
            border-left: 3px solid var(--accent);
        }

        .menu-item i {
            margin-right: 12px;
            font-size: 1rem;
            width: 20px;
            text-align: center;
        }

        .menu-item span {
            font-size: 0.9rem;
            font-weight: 400;
            white-space: nowrap;
        }

        .menu-item .badge {
            margin-left: auto;
            background-color: var(--accent);
            color: var(--primary-dark);
            font-size: 0.65rem;
            padding: 0.15rem 0.4rem;
            border-radius: 10px;
            font-weight: 600;
        }

        /* Mobile Header */
        .mobile-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: var(--mobile-header-height);
            background: linear-gradient(90deg, var(--primary-dark), var(--primary));
            color: var(--white);
            padding: 0 1rem;
            align-items: center;
            justify-content: space-between;
            z-index: 900;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .mobile-header-brand {
            display: flex;
            align-items: center;
        }

        .mobile-header-brand img {
            width: 30px;
            margin-right: 10px;
        }

        .mobile-header-brand h2 {
            font-size: 1rem;
            font-weight: 600;
        }

        .mobile-menu-toggle {
            background: none;
            border: none;
            color: var(--white);
            font-size: 1.3rem;
            cursor: pointer;
            padding: 0.5rem;
        }

        /* Toggle Button Design */
        .toggle-container {
            width: var(--toggle-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--white);
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--sidebar-transition);
            z-index: 800;
        }

        .toggle-sidebar {
            background: var(--white);
            border: none;
            color: var(--gray);
            font-size: 1.2rem;
            cursor: pointer;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .toggle-sidebar:hover {
            color: var(--primary);
            transform: scale(1.1);
        }

        /* Container and Main Content */
        .container {
            flex: 1;
            margin-left: var(--toggle-width);
            margin-right: 0;
            width: calc(100% - var(--toggle-width));
            display: flex;
            flex-direction: column;
            transition: var(--sidebar-transition);
            padding-top: 10px;
        }

        .container.sidebar-collapsed {
            margin-left: var(--toggle-width);
            width: calc(100% - var(--toggle-width));
        }

        .top-nav {
            display: flex;
            justify-content: space-between;
            border-radius: 8px;
            align-items: center;
            background-color: var(--white);
            padding: 0.8rem 1rem;
            width: 98%;
            margin-left : 10px;
            box-sizing: border-box;
            z-index: 99;
        }

        .search-box {
            position: relative;
            flex-grow: 1;
            margin: 0 0.5rem;
        }

        .search-box input {
            width: 100%;
            padding: 0.6rem 1rem 0.6rem 2.5rem;
            border: 1px solid #e9ecef;
            border-radius: 30px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(46, 125, 50, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .user-profile {
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .user-profile img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            margin-right: 8px;
            object-fit: cover;
        }

        .user-info {
            display: none;
        }

        .main-content {
            flex: 1;
            padding: 1rem;
            box-sizing: border-box;
            width: 100%;
            overflow-x: hidden;
        }

        /* Overlay for mobile sidebar */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Mobile Responsiveness */
        @media (min-width: 993px) {
            .sidebar {
                transform: translateX(0);
            }
            
            .sidebar.collapsed {
                transform: translateX(-100%);
            }
            
            .toggle-container {
                left: var(--sidebar-width);
            }
            
            .container {
                margin-left: calc(var(--sidebar-width) + var(--toggle-width));
                width: calc(100% - var(--sidebar-width) - var(--toggle-width));
            }
            
            .container.sidebar-collapsed {
                margin-left: var(--toggle-width);
                width: calc(100% - var(--toggle-width));
            }
        }

        @media (max-width: 992px) {
            .mobile-header {
                display: flex;
            }
            
            .toggle-container {
                display: none;
            }
            
            .container {
                margin-left: 0;
                width: 100%;
                padding-top: var(--mobile-header-height);
            }
            
            .user-info {
                display: block;
            }
            
            .sidebar {
                width: 85%;
                max-width: 300px;
            }
        }

        @media (max-width: 576px) {
            .top-nav {
                padding: 0.6rem;
                top: var(--mobile-header-height);
                margin-left : 0px;
            }
            
            .search-box {
                margin: 0 0.3rem;
            }
            
            .search-box input {
                padding: 0.5rem 0.8rem 0.5rem 2.2rem;
                font-size: 0.8rem;
            }
            
            .search-box i {
                left: 0.8rem;
                font-size: 0.9rem;
            }
            
            .user-profile img {
                width: 32px;
                height: 32px;
            }
            
            .menu-item {
                padding: 0.7rem 0.8rem 0.7rem 1.8rem;
            }
            
            .menu-item i {
                margin-right: 8px;
                font-size: 0.9rem;
            }
            
            .menu-item span {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <!-- Mobile Header -->
    <div class="mobile-header">
        <div class="mobile-header-brand">
            <img src="{{ asset('images/LOGO_YAYASAN.png') }}" alt="Logo">
            <h2>Ar-Royyan</h2>
        </div>
        <button class="mobile-menu-toggle" id="mobileMenuToggle">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/LOGO_YAYASAN.png') }}" alt="Logo Yayasan Ar-Royyan">
            <h2>Ar-Royyan</h2>
        </div>
        
        <div class="sidebar-menu">
            <div class="menu-header">Menu Utama</div>
            <a href="{{ route('content.dashboard') }}" class="menu-item {{ request()->routeIs('content.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('content.pendaftar') }}" class="menu-item {{ request()->routeIs('content.pendaftar') ? 'active' : '' }}">
                <i class="fas fa-user-plus"></i>
                <span>Pendaftar</span>
                <span class="badge">New</span>
            </a>
            <a href="{{ route('content.jadwal') }}" class="menu-item {{ request()->routeIs('content.jadwal') ? 'active' : '' }}">
                <i class="fas fa-calendar-alt"></i>
                <span>Jadwal</span>
            </a>
            <a href="{{ route('content.laporan') }}" class="menu-item {{ request()->routeIs('content.laporan') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span>Laporan</span>
            </a>
            
            <div class="menu-header collapsible" id="manajemenHeader">
                Manajemen
                <i class="fas fa-chevron-left"></i>
            </div>
            <div class="submenu" id="manajemenSubmenu">
                <a href="{{ route('content.pengaturan') }}" class="menu-item {{ request()->routeIs('content.pengaturan') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i>
                    <span>Pengaturan</span>
                </a>
                <a href="{{ route('content.sistem') }}" class="menu-item {{ request()->routeIs('content.sistem') ? 'active' : '' }}">
                    <i class="fas fa-server"></i>
                    <span>Kelola Data</span>
                </a>
                <a href="{{ route('content.berita') }}" class="menu-item {{ request()->routeIs('content.berita') ? 'active' : '' }}">
                    <i class="fas fa-server"></i>
                    <span>Kelola Berita</span>
                </a>
                <a href="{{ route('content.navigasi') }}" class="menu-item {{ request()->routeIs('content.navigasi') ? 'active' : '' }}">
                    <i class="fas fa-server"></i>
                    <span>Kelola Navigasi</span>
                </a>
                <a href="{{ route('content.lokasi') }}" class="menu-item {{ request()->routeIs('content.lokasi') ? 'active' : '' }}">
                    <i class="fas fa-server"></i>
                    <span>Kelola Alamat</span>
                </a>
                <a href="{{ route('content.fasilitasdanpesan') }}" class="menu-item {{ request()->routeIs('content.fasilitasdanpesan') ? 'active' : '' }}">
                    <i class="fas fa-server"></i>
                    <span>Fasilitas dan Pesan</span>
                </a>
                <a href="{{ route('content.whatsapp_settings') }}" class="menu-item {{ request()->routeIs('content.whatsapp_settings') ? 'active' : '' }}">
                    <i class="fas fa-server"></i>
                    <span>Kelola WhatsApp</span>
                </a>
                <a href="{{ route('content.sistemlanjutan') }}" class="menu-item {{ request()->routeIs('content.sistemlanjutan') ? 'active' : '' }}">
                    <i class="fas fa-server"></i>
                    <span>Kelola Lanjutan</span>
                </a>
            </div>
            
            <div class="menu-header">Akun</div>
            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                @csrf
                <a href="{{ route('content.profiladmin') }}" class="menu-item {{ request()->routeIs('content.profiladmin') ? 'active' : '' }}">
                    <i class="fas fa-server"></i>
                    <span>Profil Admin</span>
                </a>
                <a href="#" class="menu-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Keluar</span>
                </a>
            </form>
        </div>
    </div>

    <!-- Desktop Toggle Button -->
    <div class="toggle-container" id="toggleContainer">
        <button class="toggle-sidebar" id="toggleSidebar">
            <i class="fas fa-chevron-right" id="toggleIcon"></i>
        </button>
    </div>

    <!-- Main Content -->
    <div class="container" id="container">
        <div class="top-nav">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari nama pendaftar...">
            </div>
            
            <div class="user-profile">
                <img src="https://randomuser.me/api/portraits/women/45.jpg" alt="Admin">
                <div class="user-info">
                    <h4>Admin</h4>
                    <p>Super Admin</p>
                </div>
            </div>
        </div>

        <div class="main-content">
            @yield('content')
        </div>
    </div>

    @stack('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('sidebar');
            const toggleContainer = document.getElementById('toggleContainer');
            const container = document.getElementById('container');
            const toggleIcon = document.getElementById('toggleIcon');
            const mobileMenuToggle = document.getElementById('mobileMenuToggle');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const isMobile = window.innerWidth <= 992;

            // Collapsible menu functionality
            const manajemenHeader = document.getElementById('manajemenHeader');
            const manajemenSubmenu = document.getElementById('manajemenSubmenu');
            
            if (manajemenHeader && manajemenSubmenu) {
                manajemenHeader.addEventListener('click', function() {
                    this.classList.toggle('collapsed');
                    manajemenSubmenu.classList.toggle('show');
                });
            }

            // Initialize sidebar state
            if (!isMobile) {
                sidebar.classList.remove('active');
                sidebar.classList.add('collapsed');
                toggleContainer.style.left = '0';
                container.classList.add('sidebar-collapsed');
                toggleIcon.classList.remove('fa-chevron-left');
                toggleIcon.classList.add('fa-chevron-right');
            }

            // Desktop toggle functionality
            document.getElementById('toggleSidebar')?.addEventListener('click', function() {
                if (isMobile) return;
                
                sidebar.classList.toggle('collapsed');
                container.classList.toggle('sidebar-collapsed');
                
                if (sidebar.classList.contains('collapsed')) {
                    toggleContainer.style.left = '0';
                    toggleIcon.classList.remove('fa-chevron-left');
                    toggleIcon.classList.add('fa-chevron-right');
                } else {
                    toggleContainer.style.left = `${sidebar.offsetWidth}px`;
                    toggleIcon.classList.remove('fa-chevron-right');
                    toggleIcon.classList.add('fa-chevron-left');
                }
            });

            // Mobile menu toggle functionality
            mobileMenuToggle?.addEventListener('click', function() {
                sidebar.classList.toggle('active');
                sidebarOverlay.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
            });

            // Close sidebar when clicking overlay
            sidebarOverlay?.addEventListener('click', function() {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = '';
            });

            // Swipe to close sidebar on mobile
            let touchStartX = 0;
            let touchEndX = 0;

            sidebar?.addEventListener('touchstart', function(e) {
                touchStartX = e.changedTouches[0].screenX;
            }, {passive: true});

            sidebar?.addEventListener('touchend', function(e) {
                touchEndX = e.changedTouches[0].screenX;
                if (touchStartX - touchEndX > 50) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            }, {passive: true});

            // Handle window resize
            window.addEventListener('resize', function() {
                if (window.innerWidth > 992) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });
    </script>
</body>
</html>