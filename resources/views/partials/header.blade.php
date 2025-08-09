<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Navbar Base Styles - High Specificity */
        html body .arroyyan-navbar-container {
            all: initial !important;
            font-family: inherit !important;
        }
        
        /* Navbar Wrapper */
        html body .arroyyan-navbar-wrapper {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1) !important;
            padding: 10px 0 !important;
            transition: box-shadow 0.3s ease !important;
            position: fixed !important;
            width: 100% !important;
            top: 0 !important;
            left: 0 !important;
            z-index: 1030 !important;
        }
        
        html body .arroyyan-navbar-wrapper.scrolled {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15) !important;
        }
        
        /* Navbar Layout */
        html body .arroyyan-navbar-grid {
            display: grid !important;
            grid-template-columns: auto 1fr auto !important;
            align-items: center !important;
            width: 100% !important;
            max-width: 1200px !important;
            margin: 0 auto !important;
            padding: 0 15px !important;
        }
        
        /* Brand Section */
        html body .arroyyan-brand-section {
            display: flex !important;
            align-items: center !important;
            margin-right: 30px !important;
            text-decoration: none !important;
        }
        
        html body .arroyyan-brand-logo {
            height: 65px !important;
            margin-right: 10px !important;
            transition: height 0.3s ease !important;
            object-fit: contain !important;
        }
        
        html body .arroyyan-brand-text {
            display: flex !important;
            flex-direction: column !important;
        }
        
        html body .arroyyan-brand-title {
            font-weight: 600 !important;
            color: #2c3e50 !important;
            font-size: 1.2rem !important;
            line-height: 1.2 !important;
            white-space: nowrap !important;
            margin: 0 !important;
        }
        
        html body .arroyyan-brand-subtitle {
            font-size: 0.8rem !important;
            color: #4CAF50 !important;
            font-weight: 500 !important;
            margin-top: 3px !important;
            white-space: nowrap !important;
            margin: 0 !important;
        }
        
        html body .arroyyan-brand-divider {
            width: 100% !important;
            height: 2px !important;
            background-color: #4CAF50 !important;
            margin: 5px 0 !important;
        }
        
        /* Navigation Links */
        html body .arroyyan-nav-links {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            flex-grow: 1 !important;
        }
        
        html body .arroyyan-nav-list {
            display: flex !important;
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        html body .arroyyan-nav-item {
            position: relative !important;
            margin: 0 8px !important;
        }
        
        html body .arroyyan-nav-link {
            color: #2c3e50 !important;
            font-weight: 500 !important;
            padding: 8px 12px !important;
            white-space: nowrap !important;
            transition: color 0.3s ease !important;
            position: relative !important;
            display: inline-flex !important; /* Diubah ke flex untuk icon dropdown */
            align-items: center !important; /* Tengahkan vertikal */
            text-decoration: none !important;
            background: none !important;
            border: none !important;
        }
        
        /* PERBAIKAN: Tambahkan indikator dropdown */
        html body .arroyyan-nav-link .dropdown-indicator {
            margin-left: 5px !important;
            font-size: 0.8rem !important;
            transition: transform 0.3s ease !important;
        }
        
        html body .arroyyan-nav-link::before {
            content: "" !important;
            position: absolute !important;
            width: 0 !important;
            height: 2px !important;
            bottom: 0 !important;
            left: 12px !important;
            right: 12px !important;
            background-color: #4CAF50 !important;
            transition: width 0.3s ease !important;
        }
        
        html body .arroyyan-nav-link:hover::before {
            width: calc(100% - 24px) !important;
        }
        
        html body .arroyyan-nav-link.active::before {
            width: calc(100% - 24px) !important;
        }
        
        html body .arroyyan-nav-link:hover {
            color: #4CAF50 !important;
        }
        
        html body .arroyyan-nav-link.active {
            color: #4CAF50 !important;
            font-weight: 600 !important;
        }
        
        /* PERBAIKAN: Dropdown Menu */
        html body .arroyyan-dropdown-menu {
            position: absolute !important;
            border: none !important;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
            border-radius: 8px !important;
            margin-top: 5px !important; /* Diperkecil */
            padding: 8px 0 !important;
            min-width: 200px !important;
            background-color: white !important;
            z-index: 1100 !important; /* Z-index dinaikkan */
            display: none !important;
            top: 100% !important; /* Pastikan muncul tepat di bawah */
            left: 0 !important;
        }
        
        /* PERBAIKAN: Area hover diperluas */
        html body .arroyyan-nav-item:hover .arroyyan-dropdown-menu {
            display: block !important;
        }
        
        /* PERBAIKAN: Tambahkan area transparan untuk mempertahankan hover state */
        html body .arroyyan-nav-item::after {
            content: "" !important;
            position: absolute !important;
            bottom: -10px !important;
            left: 0 !important;
            width: 100% !important;
            height: 20px !important; /* Tinggi area tambahan */
            background: transparent !important;
            z-index: 1001 !important;
        }
        
        html body .arroyyan-dropdown-item {
            padding: 8px 20px !important;
            color: #2c3e50 !important;
            transition: all 0.2s ease !important;
            border-radius: 0 !important;
            margin: 0 !important;
            display: block !important;
            text-decoration: none !important;
            white-space: nowrap !important;
            position: relative !important;
            z-index: 1101 !important;
        }
        
        html body .arroyyan-dropdown-item:hover {
            background-color: #f5f5f5 !important;
            color: #4CAF50 !important;
        }
        
        html body .arroyyan-dropdown-item.active {
            background-color: #e8f5e9 !important;
            color: #4CAF50 !important;
            font-weight: 500 !important;
        }
        
        /* PPDB Button - Locked Styles */
        html body .arroyyan-ppdb-button-container {
            margin-left: 30px !important;
        }
        
        html body .arroyyan-ppdb-button {
            background-color: #4CAF50 !important;
            color: white !important;
            border-radius: 30px !important;
            padding: 10px 25px !important;
            font-weight: 500 !important;
            transition: background-color 0.3s ease !important;
            white-space: nowrap !important;
            border: none !important;
            text-decoration: none !important;
            display: inline-block !important;
            font-size: 1rem !important;
            line-height: 1.5 !important;
            text-align: center !important;
            cursor: pointer !important;
            -webkit-user-select: none !important;
            -moz-user-select: none !important;
            user-select: none !important;
            box-sizing: border-box !important;
            width: auto !important;
            height: auto !important;
        }
        
        html body .arroyyan-ppdb-button:hover {
            background-color: #3e8e41 !important;
        }
        
        html body .arroyyan-ppdb-button.disabled {
            background-color: #9e9e9e !important;
            cursor: not-allowed !important;
            pointer-events: none !important;
            position: relative !important;
        }
        
        html body .arroyyan-ppdb-button.disabled::after {
            content: "PPDB belum dibuka" !important;
            position: absolute !important;
            background-color: #333 !important;
            color: white !important;
            padding: 5px 10px !important;
            border-radius: 4px !important;
            font-size: 12px !important;
            white-space: nowrap !important;
            bottom: 100% !important;
            left: 50% !important;
            transform: translateX(-50%) !important;
            opacity: 0 !important;
            transition: opacity 0.3s ease !important;
            margin-bottom: 10px !important;
            pointer-events: none !important;
        }
        
        html body .arroyyan-ppdb-button.disabled:hover::after {
            opacity: 1 !important;
        }
        
        /* Mobile Menu Toggle */
        html body .arroyyan-mobile-toggle {
            display: none !important;
            border: none !important;
            background: none !important;
            padding: 8px 10px !important;
            cursor: pointer !important;
        }
        
        html body .arroyyan-toggle-icon {
            width: 24px !important;
            height: 24px !important;
            position: relative !important;
        }
        
        html body .arroyyan-toggle-icon::before,
        html body .arroyyan-toggle-icon::after {
            content: "" !important;
            position: absolute !important;
            width: 24px !important;
            height: 2px !important;
            background-color: #2c3e50 !important;
            left: 0 !important;
            transition: all 0.3s ease !important;
        }
        
        html body .arroyyan-toggle-icon::before {
            top: 6px !important;
        }
        
        html body .arroyyan-toggle-icon::after {
            bottom: 6px !important;
        }
        
        html body .arroyyan-toggle-icon.middle {
            position: absolute !important;
            top: 11px !important;
            left: 0 !important;
            width: 24px !important;
            height: 2px !important;
            background-color: #2c3e50 !important;
            transition: all 0.3s ease !important;
        }
        
        html body .arroyyan-mobile-toggle[aria-expanded="true"] .arroyyan-toggle-icon::before {
            transform: rotate(45deg) !important;
            top: 11px !important;
        }
        
        html body .arroyyan-mobile-toggle[aria-expanded="true"] .arroyyan-toggle-icon::after {
            transform: rotate(-45deg) !important;
            bottom: 11px !important;
        }
        
        html body .arroyyan-mobile-toggle[aria-expanded="true"] .middle {
            opacity: 0 !important;
        }
        
        /* Mobile Menu Styles */
        html body .arroyyan-mobile-menu {
            display: none !important;
            position: fixed !important;
            top: 85px !important;
            left: 0 !important;
            right: 0 !important;
            background-color: white !important;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
            z-index: 1020 !important;
            padding: 15px !important;
            max-height: calc(100vh - 85px) !important;
            overflow-y: auto !important;
        }
        
        html body .arroyyan-mobile-menu.active {
            display: block !important;
        }
        
        html body .arroyyan-mobile-nav-list {
            list-style: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        
        html body .arroyyan-mobile-nav-item {
            margin-bottom: 10px !important;
            position: relative !important;
        }
        
        html body .arroyyan-mobile-nav-link {
            display: flex !important; /* Diubah ke flex untuk icon */
            align-items: center !important;
            padding: 10px 15px !important;
            color: #2c3e50 !important;
            text-decoration: none !important;
            border-left: 3px solid transparent !important;
        }
        
        /* PERBAIKAN: Indikator dropdown mobile */
        html body .arroyyan-mobile-nav-link .dropdown-indicator {
            margin-left: auto !important;
            transition: transform 0.3s ease !important;
        }
        
        html body .arroyyan-mobile-nav-link.active .dropdown-indicator {
            transform: rotate(180deg) !important;
        }
        
        html body .arroyyan-mobile-nav-link.active {
            color: #4CAF50 !important;
            font-weight: 600 !important;
            border-left-color: #4CAF50 !important;
        }
        
        html body .arroyyan-mobile-dropdown-menu {
            margin-left: 15px !important;
            margin-top: 5px !important;
            border-left: 3px solid #4CAF50 !important;
            padding-left: 10px !important;
            display: none !important;
        }
        
        html body .arroyyan-mobile-dropdown-menu.active {
            display: block !important;
        }
        
        html body .arroyyan-mobile-dropdown-item {
            display: block !important;
            padding: 8px 15px !important;
            color: #2c3e50 !important;
            text-decoration: none !important;
        }
        
        html body .arroyyan-mobile-dropdown-item.active {
            color: #4CAF50 !important;
            font-weight: 500 !important;
        }
        
        html body .arroyyan-mobile-ppdb-button {
            margin-top: 15px !important;
            display: block !important;
            width: 100% !important;
        }
        
        /* Responsive Adjustments */
        @media (max-width: 1199.98px) {
            html body .arroyyan-brand-logo {
                height: 55px !important;
            }
            
            html body .arroyyan-brand-title {
                font-size: 1.1rem !important;
            }
            
            html body .arroyyan-brand-subtitle {
                font-size: 0.75rem !important;
            }
        }
        
        @media (max-width: 991.98px) {
            html body .arroyyan-nav-links {
                display: none !important;
            }
            
            html body .arroyyan-ppdb-button-container {
                display: none !important;
            }
            
            html body .arroyyan-mobile-toggle {
                display: block !important;
            }
            
            html body .arroyyan-brand-section {
                margin-right: 0 !important;
            }
            
            /* PERBAIKAN: Sembunyikan pseudo-element di mobile */
            html body .arroyyan-nav-item::after {
                display: none !important;
            }
        }
        
        @media (max-width: 767.98px) {
            html body .arroyyan-brand-logo {
                height: 50px !important;
            }
            
            html body .arroyyan-brand-title {
                font-size: 1rem !important;
            }
            
            html body .arroyyan-brand-subtitle {
                font-size: 0.7rem !important;
            }
        }
        
        @media (max-width: 575.98px) {
            html body .arroyyan-brand-text {
                display: none !important;
            }
            
            html body .arroyyan-brand-logo {
                height: 45px !important;
                margin-right: 0 !important;
            }
            
            html body .arroyyan-mobile-menu {
                top: 75px !important;
            }
        }
        
        @media (max-width: 400px) {
            html body .arroyyan-brand-logo {
                height: 40px !important;
            }
            
            html body .arroyyan-mobile-menu {
                top: 70px !important;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <div class="arroyyan-navbar-container">
        <div class="arroyyan-navbar-wrapper">
            <div class="arroyyan-navbar-grid">
                <!-- Brand Section -->
                <a class="arroyyan-brand-section" href="{{ url('/') }}">
                    <img src="{{ isset($navbar) && $navbar->brand_logo_url ? $navbar->brand_logo_url : asset('images/LOGO_YAYASAN.png') }}" alt="Logo Yayasan" class="arroyyan-brand-logo">
                    <div class="arroyyan-brand-text">
                        <span class="arroyyan-brand-title">{{ isset($navbar) ? ($navbar->brand_title ?? 'YAYASAN AR ROYYAN KALIMULYA') : 'YAYASAN AR ROYYAN KALIMULYA' }}</span>
                        <div class="arroyyan-brand-divider"></div>
                        <span class="arroyyan-brand-subtitle">{{ isset($navbar) ? ($navbar->brand_subtitle ?? 'Tempat Tumbuhnya Ilmu, Iman, dan Amal Shalih') : 'Tempat Tumbuhnya Ilmu, Iman, dan Amal Shalih' }}</span>
                    </div>
                </a>
                
                <!-- Desktop Navigation -->
                <div class="arroyyan-nav-links">
                    <ul class="arroyyan-nav-list">
                        @if (isset($menuItems) && $menuItems->count() > 0)
                            @foreach ($menuItems as $item)
                                @if ($item->is_dropdown)
                                    <li class="arroyyan-nav-item">
                                        <a class="arroyyan-nav-link {{ $item->children->contains(fn($child) => request()->is(ltrim($child->link, '/'))) ? 'active' : '' }}" href="#">
                                            {{ $item->program ? $item->program->nama_program : $item->title }}
                                            <!-- PERBAIKAN: Tambah indikator dropdown -->
                                            <span class="dropdown-indicator">▼</span>
                                        </a>
                                        <ul class="arroyyan-dropdown-menu">
                                            @foreach ($item->children->where('is_active', 1)->sortBy('order') as $child)
                                                <li><a class="arroyyan-dropdown-item {{ request()->is(ltrim($child->link, '/')) ? 'active' : '' }}" href="{{ $child->link }}">{{ $child->program ? $child->program->nama_program : $child->title }}</a></li>
                                            @endforeach
                                        </ul>
                                    </li>
                                @else
                                    <li class="arroyyan-nav-item">
                                        <a class="arroyyan-nav-link {{ request()->is(ltrim($item->link, '/')) ? 'active' : '' }}" href="{{ $item->link }}">{{ $item->program ? $item->program->nama_program : $item->title }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @else
                            <!-- Fallback menu items -->
                            <li class="arroyyan-nav-item">
                                <a class="arroyyan-nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                            </li>
                            <li class="arroyyan-nav-item">
                                <a class="arroyyan-nav-link {{ request()->is('tentang', 'struktur', 'guru') ? 'active' : '' }}" href="#">
                                    Profil
                                    <span class="dropdown-indicator">▼</span>
                                </a>
                                <ul class="arroyyan-dropdown-menu">
                                    <li><a class="arroyyan-dropdown-item {{ request()->is('tentang') ? 'active' : '' }}" href="{{ url('/tentang') }}">Tentang Yayasan</a></li>
                                    <li><a class="arroyyan-dropdown-item {{ request()->is('struktur') ? 'active' : '' }}" href="{{ url('/struktur') }}">Struktur Organisasi</a></li>
                                    <li><a class="arroyyan-dropdown-item {{ request()->is('guru') ? 'active' : '' }}" href="{{ url('/guru') }}">Tenaga Pendidik</a></li>
                                </ul>
                            </li>
                            <li class="arroyyan-nav-item">
                                <a class="arroyyan-nav-link {{ request()->is('sdit', 'tkit', 'kbit') ? 'active' : '' }}" href="#">
                                    Program
                                    <span class="dropdown-indicator">▼</span>
                                </a>
                                <ul class="arroyyan-dropdown-menu">
                                    <li><a class="arroyyan-dropdown-item {{ request()->is('sdit') ? 'active' : '' }}" href="{{ url('/sdit') }}">SDIT</a></li>
                                    <li><a class="arroyyan-dropdown-item {{ request()->is('tkit') ? 'active' : '' }}" href="{{ url('/tkit') }}">TKIT</a></li>
                                    <li><a class="arroyyan-dropdown-item {{ request()->is('kbit') ? 'active' : '' }}" href="{{ url('/kbit') }}">KBIT</a></li>
                                </ul>
                            </li>
                            <li class="arroyyan-nav-item">
                                <a class="arroyyan-nav-link {{ request()->is('gallery') ? 'active' : '' }}" href="{{ url('/gallery') }}">Galeri</a>
                            </li>
                            <li class="arroyyan-nav-item">
                                <a class="arroyyan-nav-link {{ request()->is('berita') ? 'active' : '' }}" href="{{ url('/berita') }}">Berita</a>
                            </li>
                            <li class="arroyyan-nav-item">
                                <a class="arroyyan-nav-link {{ request()->is('kontak') ? 'active' : '' }}" href="{{ url('/kontak') }}">Kontak</a>
                            </li>
                        @endif
                    </ul>
                </div>
                
                <!-- PPDB Button -->
                <div class="arroyyan-ppdb-button-container">
                    @if (isset($navbar) && $navbar->ppdb_button_active === 'active')
                        <a href="{{ $navbar->ppdb_button_link ?? '/ppdb' }}" class="arroyyan-ppdb-button">
                            <i class="fas fa-user-plus me-2"></i>{{ $navbar->ppdb_button_text ?? 'PPDB Online' }}
                        </a>
                    @else
                        <a href="{{ url('/ppdb') }}" class="arroyyan-ppdb-button disabled" onclick="return false;">
                            <i class="fas fa-user-plus me-2"></i>PPDB Online
                        </a>
                    @endif
                </div>
                
                <!-- Mobile Toggle Button -->
                <button class="arroyyan-mobile-toggle" type="button" aria-expanded="false" aria-label="Toggle navigation" onclick="toggleMobileMenu()">
                    <span class="arroyyan-toggle-icon">
                        <span class="middle"></span>
                    </span>
                </button>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div class="arroyyan-mobile-menu" id="arroyyanMobileMenu">
            <ul class="arroyyan-mobile-nav-list">
                @if (isset($menuItems) && $menuItems->count() > 0)
                    @foreach ($menuItems as $item)
                        @if ($item->is_dropdown)
                            <li class="arroyyan-mobile-nav-item">
                                <a class="arroyyan-mobile-nav-link {{ $item->children->contains(fn($child) => request()->is(ltrim($child->link, '/'))) ? 'active' : '' }}" href="#" onclick="toggleMobileDropdown(event, 'dropdown-{{ $item->id }}')">
                                    {{ $item->program ? $item->program->nama_program : $item->title }}
                                    <!-- PERBAIKAN: Tambah indikator dropdown -->
                                    <span class="dropdown-indicator">▼</span>
                                </a>
                                <ul class="arroyyan-mobile-dropdown-menu" id="dropdown-{{ $item->id }}">
                                    @foreach ($item->children->where('is_active', 1)->sortBy('order') as $child)
                                        <li><a class="arroyyan-mobile-dropdown-item {{ request()->is(ltrim($child->link, '/')) ? 'active' : '' }}" href="{{ $child->link }}">{{ $child->program ? $child->program->nama_program : $child->title }}</a></li>
                                    @endforeach
                                </ul>
                            </li>
                        @else
                            <li class="arroyyan-mobile-nav-item">
                                <a class="arroyyan-mobile-nav-link {{ request()->is(ltrim($item->link, '/')) ? 'active' : '' }}" href="{{ $item->link }}">{{ $item->program ? $item->program->nama_program : $item->title }}</a>
                            </li>
                        @endif
                    @endforeach
                @else
                    <!-- Fallback menu items -->
                    <li class="arroyyan-mobile-nav-item">
                        <a class="arroyyan-mobile-nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                    </li>
                    <li class="arroyyan-mobile-nav-item">
                        <a class="arroyyan-mobile-nav-link {{ request()->is('tentang', 'struktur', 'guru') ? 'active' : '' }}" href="#" onclick="toggleMobileDropdown(event, 'dropdown-profil')">
                            Profil
                            <span class="dropdown-indicator">▼</span>
                        </a>
                        <ul class="arroyyan-mobile-dropdown-menu" id="dropdown-profil">
                            <li><a class="arroyyan-mobile-dropdown-item {{ request()->is('tentang') ? 'active' : '' }}" href="{{ url('/tentang') }}">Tentang Yayasan</a></li>
                            <li><a class="arroyyan-mobile-dropdown-item {{ request()->is('struktur') ? 'active' : '' }}" href="{{ url('/struktur') }}">Struktur Organisasi</a></li>
                            <li><a class="arroyyan-mobile-dropdown-item {{ request()->is('guru') ? 'active' : '' }}" href="{{ url('/guru') }}">Tenaga Pendidik</a></li>
                        </ul>
                    </li>
                    <li class="arroyyan-mobile-nav-item">
                        <a class="arroyyan-mobile-nav-link {{ request()->is('sdit', 'tkit', 'kbit') ? 'active' : '' }}" href="#" onclick="toggleMobileDropdown(event, 'dropdown-program')">
                            Program
                            <span class="dropdown-indicator">▼</span>
                        </a>
                        <ul class="arroyyan-mobile-dropdown-menu" id="dropdown-program">
                            <li><a class="arroyyan-mobile-dropdown-item {{ request()->is('sdit') ? 'active' : '' }}" href="{{ url('/sdit') }}">SDIT</a></li>
                            <li><a class="arroyyan-mobile-dropdown-item {{ request()->is('tkit') ? 'active' : '' }}" href="{{ url('/tkit') }}">TKIT</a></li>
                            <li><a class="arroyyan-mobile-dropdown-item {{ request()->is('kbit') ? 'active' : '' }}" href="{{ url('/kbit') }}">KBIT</a></li>
                        </ul>
                    </li>
                    <li class="arroyyan-mobile-nav-item">
                        <a class="arroyyan-mobile-nav-link {{ request()->is('gallery') ? 'active' : '' }}" href="{{ url('/gallery') }}">Galeri</a>
                    </li>
                    <li class="arroyyan-mobile-nav-item">
                        <a class="arroyyan-mobile-nav-link {{ request()->is('berita') ? 'active' : '' }}" href="{{ url('/berita') }}">Berita</a>
                    </li>
                    <li class="arroyyan-mobile-nav-item">
                        <a class="arroyyan-mobile-nav-link {{ request()->is('kontak') ? 'active' : '' }}" href="{{ url('/kontak') }}">Kontak</a>
                    </li>
                @endif
                
                <!-- Mobile PPDB Button -->
                <li class="arroyyan-mobile-nav-item">
                    @if (isset($navbar) && $navbar->ppdb_button_active === 'active')
                        <a href="{{ $navbar->ppdb_button_link ?? '/ppdb' }}" class="arroyyan-ppdb-button arroyyan-mobile-ppdb-button">
                            <i class="fas fa-user-plus me-2"></i>{{ $navbar->ppdb_button_text ?? 'PPDB Online' }}
                        </a>
                    @else
                        <a href="{{ url('/ppdb') }}" class="arroyyan-ppdb-button arroyyan-mobile-ppdb-button disabled" onclick="return false;">
                            <i class="fas fa-user-plus me-2"></i>PPDB Online
                        </a>
                    @endif
                </li>
            </ul>
        </div>
    </div>

    <script>
        // Add shadow when scrolling
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.arroyyan-navbar-wrapper');
            if (window.scrollY > 10) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Toggle mobile menu
        function toggleMobileMenu() {
            const menu = document.getElementById('arroyyanMobileMenu');
            const toggle = document.querySelector('.arroyyan-mobile-toggle');
            
            menu.classList.toggle('active');
            const isExpanded = menu.classList.contains('active');
            toggle.setAttribute('aria-expanded', isExpanded);
            
            // Close all dropdowns when toggling main menu
            if (!isExpanded) {
                document.querySelectorAll('.arroyyan-mobile-dropdown-menu').forEach(dropdown => {
                    dropdown.classList.remove('active');
                });
            }
        }

        // Toggle mobile dropdown
        function toggleMobileDropdown(event, dropdownId) {
            event.preventDefault();
            const dropdown = document.getElementById(dropdownId);
            dropdown.classList.toggle('active');
            
            // Rotate indicator
            const indicator = event.currentTarget.querySelector('.dropdown-indicator');
            if (indicator) {
                indicator.style.transform = dropdown.classList.contains('active') 
                    ? 'rotate(180deg)' 
                    : 'rotate(0deg)';
            }
        }

        // Close mobile menu when clicking on a link
        document.querySelectorAll('.arroyyan-mobile-nav-link:not([href="#"]), .arroyyan-mobile-dropdown-item').forEach(item => {
            item.addEventListener('click', function() {
                document.getElementById('arroyyanMobileMenu').classList.remove('active');
                document.querySelector('.arroyyan-mobile-toggle').setAttribute('aria-expanded', 'false');
            });
        });

        // Highlight parent dropdown when child is active
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.arroyyan-mobile-dropdown-item.active').forEach(item => {
                const parentLink = item.closest('.arroyyan-mobile-dropdown-menu').previousElementSibling;
                if (parentLink) {
                    parentLink.classList.add('active');
                }
            });
            
            // Disabled PPDB button behavior
            document.querySelectorAll('.arroyyan-ppdb-button.disabled').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                });
            });
        });
    </script>
</body>
</html>