@extends('layouts.app')

@section('content')
<div class="gallery-section bg-soft-gradient">
    <!-- Hero Section -->
    <section class="kbit-hero">
        <div class="kbit-hero-overlay"></div>
        <div class="container">
            <div class="kbit-hero-content kbit-animate kbit-delay-1">
                <h1 style="font-size: {{ $background ? $background->font_size : '3.5rem' }}">{{ $background ? $background->title : 'Galeri Ar-Royyan' }}</h1>
                <p class="kbit-hero-subtitle"style="font-size: {{ $background ? $background->font_size_subtitle : '1.5rem' }}">{{ $background ? $background->subtitle : '---' }}</p>
                <div class="kbit-hero-cta kbit-animate kbit-delay-2">
                    <a href="#gallery-content" class="kbit-scroll-down-btn">
                        <i class="fas fa-chevron-down"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="container mt-5 mb-5" id="gallery-content">
        <!-- Enhanced Gallery Controls -->
        <div class="gallery-controls mb-4" data-aos="fade-up">
            <div class="gallery-controls-bar">
                <!-- Media Type Tabs and View Options -->
                <div class="gallery-tabs-container">
                    <div class="gallery-media-tabs">
                        <button class="gallery-tab active" data-media-type="all">Semua</button>
                        <button class="gallery-tab" data-media-type="photo">Foto</button>
                        <button class="gallery-tab" data-media-type="video">Video</button>
                    </div>
                    <div class="gallery-view-options">
                        <button type="button" class="view-option active" data-view="grid" title="Tampilan Grid" aria-label="Grid view">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button type="button" class="view-option" data-view="compact" title="Tampilan Padat" aria-label="Compact view">
                            <i class="fas fa-th"></i>
                        </button>
                    </div>
                </div>
                <!-- Sort Button -->
                <div class="gallery-sort-container">
                    <button class="gallery-sort-toggle" type="button" aria-expanded="false">
                        <i class="fas fa-sort me-2"></i> Urutkan: <span class="sort-label">Terbaru</span>
                        <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <div class="gallery-sort-panel">
                        <button class="gallery-sort-option active" data-sort="date-desc"><i class="fas fa-clock me-2"></i> Terbaru</button>
                        <button class="gallery-sort-option" data-sort="date-asc"><i class="fas fa-hourglass-start me-2"></i> Terlama</button>
                        <button class="gallery-sort-option" data-sort="title-asc"><i class="fas fa-sort-alpha-down me-2"></i> A-Z</button>
                        <button class="gallery-sort-option" data-sort="title-desc"><i class="fas fa-sort-alpha-up-alt me-2"></i> Z-A</button>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-3">
                <div class="col-12 col-md-6">
                    <div class="gallery-search-container">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="gallerySearch" class="search-input" placeholder="Cari album..." aria-label="Search gallery">
                        <button class="search-clear" type="button" id="galleryClearSearch" aria-label="Clear search">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <!-- Category Filters -->
                    <div class="gallery-category-filters">
                        <div class="scroll-container">
                            <button class="category-chip active" data-category="all">Semua</button>
                            <button class="category-chip" data-category="Kegiatan"><i class="fas fa-calendar-alt me-2"></i> Kegiatan</button>
                            <button class="category-chip" data-category="Dokumentasi"><i class="fas fa-camera me-2"></i> Dokumentasi</button>
                            <button class="category-chip" data-category="Pengumuman"><i class="fas fa-bullhorn me-2"></i> Pengumuman</button>
                            @foreach($programs as $program)
                            <button class="category-chip" data-category="program-{{ $program->id_program }}">
                                <i class="fas fa-school me-2"></i> {{ $program->nama_program }}
                            </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gallery Content -->
        <div id="galleryContainer" class="row g-4 gallery-view-grid">
            @foreach($galleries as $item)
            <div class="gallery-item" 
                 data-title="{{ strtolower($item->judul) }}"
                 data-date="{{ strtotime($item->tanggal_upload) }}"
                 data-category="{{ $item->kategori }} program-{{ $item->id_program }}"
                 data-media-type="{{ $item->media_type ?? 'photo' }}"
                 data-link="{{ $item->link_asli ?? '' }}"
                 data-gallery-id="{{ $item->id_galeri }}"
                 data-total-images="{{ $item->gambar ? ($item->fotos->count() + 1) : $item->fotos->count() }}"
                 data-cover-image="{{ $item->gambar ? asset('storage/' . $item->gambar) : '' }}"
                 data-additional-images='@json($item->fotos->pluck("gambar")->map(fn($gambar) => asset("storage/" . $gambar)))'>
                @if($item->media_type === 'video' && $item->link_asli)
                <div class="gallery-card card h-100 border-0 shadow-lg overflow-hidden">
                    <a href="{{ $item->link_asli }}" 
                       class="gallery-card-link" 
                       data-fslightbox="gallery-{{ $item->id_galeri }}"
                       data-gallery-id="{{ $item->id_galeri }}"
                       data-caption="{{ $item->judul }} - {{ $item->kategori }} - {{ date('d M Y', strtotime($item->tanggal_upload)) }}"
                       data-external-link="{{ $item->link_asli ?? '' }}">
                        <div class="gallery-card-image-container">
                            <img src="{{ $item->gambar ? asset('storage/' . $item->gambar) : asset('images/video-placeholder.jpg') }}" 
                                 class="card-img" 
                                 alt="{{ $item->judul }}" 
                                 loading="lazy"
                                 onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                            <div class="gallery-video-overlay">
                                <i class="fas fa-play-circle fa-3x"></i>
                            </div>
                            <div class="gallery-card-content">
                                <h3 class="gallery-card-title">{{ $item->judul }}</h3>
                                <div class="gallery-card-meta">
                                    <span class="gallery-badge 
                                        @if($item->kategori == 'Kegiatan') event-badge
                                        @elseif($item->kategori == 'Dokumentasi') sport-badge
                                        @elseif($item->kategori == 'Pengumuman') art-badge
                                        @endif">
                                        {{ $item->kategori }}
                                    </span>
                                    <span class="gallery-program-badge">
                                        {{ $item->program->nama_program }}
                                    </span>
                                    <span class="gallery-media-badge">Video</span>
                                    <small class="gallery-card-date"><i class="far fa-calendar-alt me-1"></i> {{ date('d M Y', strtotime($item->tanggal_upload)) }}</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @elseif($item->gambar && file_exists(public_path('storage/' . $item->gambar)))
                <div class="gallery-card card h-100 border-0 shadow-lg overflow-hidden">
                    <a href="{{ $item->gambar ? asset('storage/' . $item->gambar) : '#' }}" 
                       class="gallery-card-link" 
                       data-fslightbox="gallery-{{ $item->id_galeri }}"
                       data-gallery-id="{{ $item->id_galeri }}"
                       data-caption="{{ $item->judul }} - {{ $item->kategori }} - {{ date('d M Y', strtotime($item->tanggal_upload)) }}"
                       data-external-link="{{ $item->link_asli ?? '' }}">
                        <div class="gallery-card-image-container">
                            <img src="{{ asset('storage/' . $item->gambar) }}" 
                                 class="card-img" 
                                 alt="{{ $item->judul }}" 
                                 loading="lazy"
                                 onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                            <div class="gallery-image-overlay"></div>
                            <div class="gallery-card-content">
                                <h3 class="gallery-card-title">{{ $item->judul }}</h3>
                                <div class="gallery-card-meta">
                                    <span class="gallery-badge 
                                        @if($item->kategori == 'Kegiatan') event-badge
                                        @elseif($item->kategori == 'Dokumentasi') sport-badge
                                        @elseif($item->kategori == 'Pengumuman') art-badge
                                        @endif">
                                        {{ $item->kategori }}
                                    </span>
                                    <span class="gallery-program-badge">
                                        {{ $item->program->nama_program }}
                                    </span>
                                    @if($item->gambar || $item->fotos->count() > 0)
                                    <span class="gallery-photo-count-badge">
                                        <i class="fas fa-images me-1"></i> {{ $item->gambar ? ($item->fotos->count() + 1) : $item->fotos->count() }} Foto
                                    </span>
                                    @endif
                                    <small class="gallery-card-date"><i class="far fa-calendar-alt me-1"></i> {{ date('d M Y', strtotime($item->tanggal_upload)) }}</small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @else
                <div class="gallery-card card h-100 border-0 shadow-lg gallery-no-image">
                    <div class="gallery-card-content no-image-content">
                        <i class="fas fa-image fa-3x mb-3"></i>
                        <h3 class="gallery-card-title">{{ $item->judul }}</h3>
                        <div class="gallery-card-meta">
                            <span class="gallery-badge 
                                @if($item->kategori == 'Kegiatan') event-badge
                                @elseif($item->kategori == 'Dokumentasi') sport-badge
                                @elseif($item->kategori == 'Pengumuman') art-badge
                                @endif">
                                {{ $item->kategori }}
                            </span>
                            <span class="gallery-program-badge">
                                {{ $item->program->nama_program }}
                            </span>
                            @if($item->fotos->count() > 0)
                            <span class="gallery-photo-count-badge">
                                <i class="fas fa-images me-1"></i> {{ $item->fotos->count() }} Foto
                            </span>
                            @endif
                            <small class="gallery-card-date"><i class="far fa-calendar-alt me-1"></i> {{ date('d M Y', strtotime($item->tanggal_upload)) }}</small>
                        </div>
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Modern Pagination -->
        @if($galleries->hasPages())
        <div class="d-flex justify-content-center mt-5 mb-5" data-aos="fade-up">
            <nav aria-label="Gallery pagination">
                <ul class="pagination gallery-modern-pagination">
                    @if($galleries->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $galleries->previousPageUrl() }}" rel="prev" aria-label="Previous">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    @endif

                    @foreach($galleries->getUrlRange(1, $galleries->lastPage()) as $page => $url)
                        @if($page == $galleries->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    @if($galleries->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $galleries->nextPageUrl() }}" rel="next" aria-label="Next">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    @else
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link"><i class="fas fa-chevron-right"></i></span>
                        </li>
                    @endif
                </ul>
            </nav>
        </div>
        @endif
    </div>
</div>

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@700;800;900&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

<style>
    :root {
        --primary: #3AB588;
        --primary-dark: #2D8E5D;
        --primary-light: #e8f5e9;
        --accent: #43a047;
        --secondary: #FF9E3F;
        --light: #f8fcf9;
        --dark: #1a1a1a;
        --gray: #5a5a5a;
        --white: #ffffff;
        --gold: #FFD700;
        --glass: rgba(255, 255, 255, 0.85);
        --glass-border: rgba(255, 255, 255, 0.2);
        --glass-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
        --section-padding: 100px 0;
        --border-radius: 12px;
        --card-radius: 24px;
        --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
        /* Gallery-specific variables */
        --gallery-primary: #27ae60 !important;
        --gallery-secondary: #2ecc71 !important;
        --gallery-dark: #219653 !important;
        --gallery-light: #d5f5e3 !important;
        --gallery-soft: #e8f8f5 !important;
        --gallery-forest: #1e8449 !important;
        --gallery-white: #ffffff !important;
        --gallery-light-gray: #f8f9fa !important;
        --gallery-medium-gray: #e9ecef !important;
        --gallery-dark-gray: #495057 !important;
        --gallery-black: #212529 !important;
        --gallery-teal: #26a69a !important;
        --gallery-blue: #3498db !important;
        --gallery-purple: #9b59b6 !important;
    }

    /* Hero Section */
    .kbit-hero {
        position: relative;
        padding: 160px 0 80px;
        text-align: center;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(58, 181, 136, 0.35), rgba(45, 142, 93, 0.25)),
                    url('{{ $background ? asset("storage/" . $background->image_path) : asset("images/default-background.jpg") }}') center/cover no-repeat;
        color: var(--white);
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
    }

    .kbit-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.5));
        z-index: 0;
    }

    .kbit-hero-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .kbit-hero h1 {
        font-family: 'Montserrat', sans-serif;
        font-size: 2.5rem;
        font-weight: 800;
        margin-bottom: 15px;
        line-height: 1.2;
        background: linear-gradient(to right, var(--white), var(--gold));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .kbit-hero-subtitle {
        font-size: 1.2rem;
        font-weight: 300;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 30px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .kbit-hero-cta {
        margin-top: 40px;
    }

    .kbit-scroll-down-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        color: var(--white);
        font-size: 1.2rem;
        text-decoration: none;
        transition: var(--transition);
        animation: kbit-bounce 2s infinite;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
    }

    .kbit-scroll-down-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(5px);
    }

    @keyframes kbit-bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-15px);
        }
        60% {
            transform: translateY(-7px);
        }
    }

    /* Animations */
    @keyframes kbit-fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .kbit-animate {
        animation: kbit-fadeIn 0.8s ease forwards;
        opacity: 0;
    }

    .kbit-delay-1 { animation-delay: 0.2s; }
    .kbit-delay-2 { animation-delay: 0.4s; }

    /* Enhanced Copy Protection */
    .gallery-section, .kbit-hero {
        user-select: none !important;
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        -webkit-touch-callout: none !important;
        font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif !important;
        line-height: 1.6 !important;
        margin-top: 70px !important;
        margin-bottom: 40px !important;
        position: relative !important;
        overflow: hidden !important;
    }

    .gallery-section img, .kbit-hero img {
        pointer-events: none !important;
        -webkit-user-drag: none !important;
        user-drag: none !important;
        -webkit-touch-callout: none !important;
    }

    /* Background Gradient */
    .bg-soft-gradient {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8f8f5 100%) !important;
        padding-bottom: 60px !important;
    }

    /* Gallery Controls */
    .gallery-controls {
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(10px) !important;
        padding: 12px !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
        position: sticky !important;
        top: 70px !important;
        z-index: 1000 !important;
    }

    .gallery-controls-bar {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
    }

    .gallery-tabs-container {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        flex-wrap: wrap !important;
    }

    /* Media Tabs */
    .gallery-media-tabs {
        display: flex !important;
        gap: 6px !important;
    }

    .gallery-media-tabs .gallery-tab {
        padding: 8px 16px !important;
        font-size: 0.9rem !important;
        font-weight: 500 !important;
        color: var(--gallery-dark-gray) !important;
        background: transparent !important;
        border: 1px solid var(--gallery-light-gray) !important;
        border-radius: 6px !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
    }

    .gallery-media-tabs .gallery-tab:hover {
        background: var(--gallery-light) !important;
        color: var(--gallery-primary) !important;
        transform: scale(1.05) !important;
    }

    .gallery-media-tabs .gallery-tab.active {
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        border-color: var(--gallery-primary) !important;
        font-weight: 600 !important;
        box-shadow: 0 3px 10px rgba(39, 174, 96, 0.2) !important;
    }

    /* View Options */
    .gallery-view-options {
        display: flex !important;
        gap: 6px !important;
    }

    .gallery-view-options .view-option {
        width: 32px !important;
        height: 32px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: transparent !important;
        border: 1px solid var(--gallery-light-gray) !important;
        border-radius: 6px !important;
        color: var(--gallery-dark-gray) !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
    }

    .gallery-view-options .view-option:hover {
        background: var(--gallery-light) !important;
        color: var(--gallery-primary) !important;
        transform: scale(1.05) !important;
    }

    .gallery-view-options .view-option.active {
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        border-color: var(--gallery-primary) !important;
        box-shadow: 0 3px 10px rgba(39, 174, 96, 0.2) !important;
    }

    /* Sort Container */
    .gallery-sort-container {
        position: relative !important;
    }

    .gallery-sort-toggle {
        display: flex !important;
        align-items: center !important;
        padding: 8px 16px !important;
        font-size: 0.9rem !important;
        font-weight: 500 !important;
        color: var(--gallery-dark-gray) !important;
        background: var(--gallery-white) !important;
        border: 1px solid var(--gallery-light-gray) !important;
        border-radius: 6px !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
    }

    .gallery-sort-toggle:hover {
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        border-color: var(--gallery-primary) !important;
        transform: scale(1.05) !important;
    }

    .gallery-sort-toggle[aria-expanded="true"] .fa-chevron-down {
        transform: rotate(180deg) !important;
    }

    .gallery-sort-panel {
        display: none !important;
        position: absolute !important;
        top: 100% !important;
        right: 0 !important;
        background: var(--gallery-white) !important;
        border-radius: 6px !important;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15) !important;
        padding: 8px !important;
        z-index: 1200 !important;
        min-width: 160px !important;
        animation: slideDown 0.3s ease !important;
    }

    .gallery-sort-panel.show {
        display: block !important;
    }

    .gallery-sort-option {
        display: flex !important;
        align-items: center !important;
        padding: 8px 12px !important;
        font-size: 0.85rem !important;
        color: var(--gallery-dark-gray) !important;
        background: transparent !important;
        border: none !important;
        width: 100% !important;
        text-align: left !important;
        transition: all 0.3s ease !important;
    }

    .gallery-sort-option:hover {
        background: var(--gallery-light) !important;
        color: var(--gallery-primary) !important;
        transform: translateX(3px) !important;
    }

    .gallery-sort-option.active {
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        font-weight: 600 !important;
    }

    /* Search Container */
    .gallery-search-container {
        position: relative !important;
        width: 100% !important;
        transition: all 0.3s ease !important;
    }

    .gallery-search-container .search-icon {
        position: absolute !important;
        left: 15px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: var(--gallery-dark-gray) !important;
        z-index: 2 !important;
    }

    .gallery-search-container .search-input {
        width: 100% !important;
        padding: 10px 15px 10px 40px !important;
        border-radius: 6px !important;
        border: none !important;
        background: var(--gallery-white) !important;
        font-size: 0.9rem !important;
        transition: all 0.4s ease !important;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08) !important;
    }

    .gallery-search-container .search-input:focus {
        outline: none !important;
        box-shadow: 0 4px 15px rgba(39, 174, 96, 0.2) !important;
        transform: scale(1.01) !important;
    }

    .gallery-search-container .search-clear {
        position: absolute !important;
        right: 15px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: none !important;
        border: none !important;
        color: var(--gallery-dark-gray) !important;
        cursor: pointer !important;
        opacity: 0.7 !important;
        transition: all 0.3s ease !important;
    }

    .gallery-search-container .search-clear:hover {
        opacity: 1 !important;
        color: var(--gallery-primary) !important;
    }

    /* Category Filters */
    .gallery-category-filters {
        overflow-x: auto !important;
        padding-bottom: 8px !important;
        -webkit-overflow-scrolling: touch !important;
    }

    .gallery-category-filters .scroll-container {
        display: flex !important;
        gap: 8px !important;
        padding: 8px 0 !important;
    }

    .gallery-category-filters .category-chip {
        display: inline-flex !important;
        align-items: center !important;
        padding: 6px 12px !important;
        background: var(--gallery-white) !important;
        border: 1px solid var(--gallery-light-gray) !important;
        border-radius: 6px !important;
        font-size: 0.85rem !important;
        font-weight: 500 !important;
        color: var(--gallery-dark-gray) !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
        white-space: nowrap !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06) !important;
        touch-action: manipulation !important;
    }

    .gallery-category-filters .category-chip:hover {
        color: var(--gallery-primary) !important;
        border-color: var(--gallery-primary) !important;
        transform: scale(1.05) !important;
        box-shadow: 0 3px 10px rgba(39, 174, 96, 0.15) !important;
    }

    .gallery-category-filters .category-chip.active {
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        border-color: var(--gallery-primary) !important;
        box-shadow: 0 3px 10px rgba(39, 174, 96, 0.15) !important;
    }

    /* Gallery Card Styles */
    .gallery-card {
        transition: all 0.4s ease !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        background: var(--gallery-white) !important;
        position: relative !important;
        z-index: 900 !important;
    }

    .gallery-card:hover {
        transform: translateY(-6px) !important;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15) !important;
    }

    .gallery-card-image-container {
        position: relative !important;
        height: 220px !important;
        overflow: hidden !important;
    }

    .gallery-card .card-img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        transition: transform 0.5s ease !important;
    }

    .gallery-card:hover .card-img {
        transform: scale(1.08) !important;
    }

    .gallery-image-overlay {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.2)) !important;
        transition: all 0.3s ease !important;
    }

    .gallery-video-overlay {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.2)) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        color: var(--gallery-white) !important;
        transition: all 0.3s ease !important;
    }

    .gallery-card:hover .gallery-image-overlay,
    .gallery-card:hover .gallery-video-overlay {
        background: linear-gradient(to top, rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.3)) !important;
    }

    .gallery-card-content {
        position: absolute !important;
        bottom: 0 !important;
        left: 0 !important;
        width: 100% !important;
        padding: 20px !important;
        color: var(--gallery-white) !important;
        z-index: 2 !important;
    }

    .gallery-no-image .gallery-card-content {
        position: relative !important;
        padding: 25px !important;
        text-align: center !important;
        color: var(--gallery-dark-gray) !important;
        display: flex !important;
        flex-direction: column !important;
        justify-content: center !important;
        align-items: center !important;
        height: 100% !important;
    }

    .gallery-card-title {
        font-size: 1.2rem !important;
        font-weight: 700 !important;
        margin-bottom: 10px !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.4) !important;
    }

    .gallery-no-image .gallery-card-title {
        text-shadow: none !important;
        color: var(--gallery-dark-gray) !important;
    }

    .gallery-card-meta {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        align-items: center !important;
    }

    .gallery-badge {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 5px 10px !important;
        border-radius: 5px !important;
        transition: all 0.3s ease !important;
    }

    .gallery-program-badge {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 5px 10px !important;
        border-radius: 5px !important;
        background-color: rgba(255, 255, 255, 0.3) !important;
        color: var(--gallery-white) !important;
    }

    .gallery-no-image .gallery-program-badge {
        background-color: var(--gallery-light) !important;
        color: var(--gallery-dark-gray) !important;
    }

    .gallery-photo-count-badge,
    .gallery-media-badge {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 5px 10px !important;
        border-radius: 5px !important;
        background-color: var(--gallery-teal) !important;
        color: var(--gallery-white) !important;
    }

    .gallery-no-image .gallery-photo-count-badge {
        background-color: var(--gallery-teal) !important;
        color: var(--gallery-white) !important;
    }

    .event-badge {
        background-color: var(--gallery-primary) !important;
    }

    .sport-badge {
        background-color: var(--gallery-blue) !important;
    }

    .art-badge {
        background-color: var(--gallery-purple) !important;
    }

    .gallery-card-date {
        color: rgba(255, 255, 255, 0.95) !important;
        font-size: 0.8rem !important;
    }

    .gallery-no-image .gallery-card-date {
        color: var(--gallery-dark-gray) !important;
    }

    /* Pagination */
    .gallery-modern-pagination {
        gap: 6px !important;
    }

    .gallery-modern-pagination .page-item .page-link {
        width: 40px !important;
        height: 40px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 50% !important;
        border: none !important;
        color: var(--gallery-dark-gray) !important;
        background: var(--gallery-white) !important;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08) !important;
        transition: all 0.3s ease !important;
    }

    .gallery-modern-pagination .page-item .page-link:hover {
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        transform: scale(1.1) !important;
    }

    .gallery-modern-pagination .page-item.active .page-link {
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.2) !important;
    }

    .gallery-modern-pagination .page-item.disabled .page-link {
        opacity: 0.6 !important;
        pointer-events: none !important;
    }

    /* Gallery View Modes */
    .gallery-view-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)) !important;
        gap: 1.5rem !important;
    }

    .gallery-view-compact {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)) !important;
        gap: 1.2rem !important;
    }

    /* Empty State */
    .gallery-empty-state {
        text-align: center !important;
        padding: 40px 15px !important;
        width: 100% !important;
        color: var(--gallery-dark-gray) !important;
        grid-column: 1 / -1 !important;
        background: var(--gallery-white) !important;
        border-radius: 12px !important;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08) !important;
    }

    .gallery-empty-state i {
        font-size: 3rem !important;
        color: var(--gallery-medium-gray) !important;
        margin-bottom: 15px !important;
    }

    .gallery-empty-state h4 {
        font-weight: 700 !important;
        margin-bottom: 10px !important;
        font-size: 1.3rem !important;
    }

    .gallery-empty-state p {
        color: var(--gallery-dark-gray) !important;
        opacity: 0.9 !important;
        font-size: 0.9rem !important;
    }

    /* Lightbox Styles */
    .fslightbox-container {
        background: rgba(0, 0, 0, 0.95) !important;
        backdrop-filter: blur(10px) !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        animation: lightboxFadeIn 0.4s ease !important;
        user-select: none !important;
        -webkit-user-select: none !important;
        -webkit-touch-callout: none !important;
    }

    .fslightbox-slide {
        max-width: 90vw !important;
        max-height: 90vh !important;
        margin: auto !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: center !important;
    }

    .fslightbox-image,
    .fslightbox-video {
        object-fit: contain !important;
        max-width: 100% !important;
        max-height: 80vh !important;
        border-radius: 10px !important;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.4) !important;
        transition: transform 0.4s ease !important;
        pointer-events: none !important;
    }

    .fslightbox-caption {
        position: absolute !important;
        bottom: 20px !important;
        width: 100% !important;
        max-width: 800px !important;
        background: rgba(0, 0, 0, 0.8) !important;
        padding: 12px 20px !important;
        border-radius: 8px !important;
        text-align: center !important;
        font-size: 1rem !important;
        color: var(--gallery-white) !important;
        font-weight: 600 !important;
        transition: opacity 0.3s ease !important;
        backdrop-filter: blur(6px) !important;
        user-select: none !important;
        -webkit-user-select: none !important;
        -webkit-touch-callout: none !important;
    }

    .fslightbox-container .gallery-external-link-btn {
        position: absolute !important;
        bottom: 70px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        padding: 12px 24px !important;
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        border-radius: 40px !important;
        text-decoration: none !important;
        font-size: 0.95rem !important;
        font-weight: 600 !important;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3) !important;
        transition: all 0.3s ease !important;
        z-index: 1000 !important;
    }

    .fslightbox-container .gallery-external-link-btn:hover {
        background: var(--gallery-dark) !important;
        transform: translateX(-50%) scale(1.05) !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4) !important;
    }

    /* Copy Protection Toast */
    .gallery-copy-protection-toast {
        position: fixed !important;
        bottom: 20px !important;
        left: 50% !important;
        transform: translateX(-50%) !important;
        background: var(--gallery-primary) !important;
        color: var(--gallery-white) !important;
        padding: 12px 20px !important;
        border-radius: 8px !important;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2) !important;
        z-index: 9999 !important;
        animation: gallery-fadeIn 0.4s, gallery-fadeOut 0.4s 2.5s !important;
        animation-fill-mode: forwards !important;
        font-size: 0.9rem !important;
        font-weight: 500 !important;
        max-width: 90% !important;
        text-align: center !important;
    }

    /* Card Link */
    .gallery-card-link {
        text-decoration: none !important;
        color: inherit !important;
        display: block !important;
        height: 100% !important;
    }

    /* Animations */
    @keyframes heroFadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes lightboxFadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    @keyframes gallery-fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes gallery-fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-8px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive Adjustments */
    @media (max-width: 1200px) {
        .container {
            max-width: 100%;
            padding: 0 30px;
        }

        .kbit-hero h1 {
            font-size: 2.2rem;
        }

        .kbit-hero-subtitle {
            font-size: 1.1rem;
        }
    }

    @media (max-width: 992px) {
        .gallery-view-grid {
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)) !important;
            gap: 1.2rem !important;
        }

        .gallery-view-compact {
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)) !important;
            gap: 1rem !important;
        }

        .kbit-hero {
            padding: 140px 0 70px;
        }

        .gallery-controls-bar {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 12px !important;
        }

        .gallery-tabs-container {
            width: 100% !important;
            justify-content: flex-start !important;
        }
    }

    @media (max-width: 768px) {
        .gallery-section {
            margin-top: 60px !important;
            margin-bottom: 50px !important;
        }

        .gallery-card-image-container {
            height: 200px !important;
        }

        .kbit-hero {
            padding: 120px 0 60px;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }

        .kbit-hero h1 {
            font-size: 2rem;
        }

        .kbit-hero-subtitle {
            font-size: 1rem;
        }

        .kbit-scroll-down-btn {
            width: 45px;
            height: 45px;
            font-size: 1rem;
        }

        .fslightbox-caption {
            font-size: 0.9rem !important;
            padding: 10px 15px !important;
            bottom: 15px !important;
            max-width: 95% !important;
        }

        .fslightbox-container .gallery-external-link-btn {
            bottom: 60px !important;
            padding: 10px 20px !important;
            font-size: 0.9rem !important;
        }

        .gallery-controls {
            top: 60px !important;
            padding: 10px !important;
        }

        .gallery-media-tabs,
        .gallery-view-options {
            flex-wrap: wrap !important;
            gap: 5px !important;
        }

        .gallery-tab,
        .view-option {
            padding: 7px 14px !important;
            font-size: 0.85rem !important;
        }

        .gallery-sort-toggle {
            padding: 7px 14px !important;
            font-size: 0.85rem !important;
        }

        .gallery-sort-panel {
            min-width: 140px !important;
        }

        .gallery-sort-option {
            padding: 7px 10px !important;
            font-size: 0.8rem !important;
        }

        .gallery-search-container .search-input {
            padding: 8px 12px 8px 35px !important;
            font-size: 0.85rem !important;
        }

        .gallery-search-container .search-icon {
            left: 12px !important;
        }

        .gallery-search-container .search-clear {
            right: 12px !important;
        }

        .gallery-category-filters .category-chip {
            padding: 6px 12px !important;
            font-size: 0.8rem !important;
        }

        .gallery-card-title {
            font-size: 1.1rem !important;
        }

        .gallery-card-meta {
            gap: 5px !important;
        }

        .gallery-badge,
        .gallery-program-badge,
        .gallery-photo-count-badge,
        .gallery-media-badge {
            font-size: 0.7rem !important;
            padding: 4px 8px !important;
        }
    }

    @media (max-width: 576px) {
        .container {
            padding: 0 15px;
        }

        .gallery-view-grid {
            grid-template-columns: 1fr !important;
            gap: 1rem !important;
        }

        .gallery-view-compact {
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)) !important;
            gap: 0.8rem !important;
        }

        .gallery-card-image-container {
            height: 180px !important;
        }

        .gallery-card-title {
            font-size: 1rem !important;
        }

        .gallery-card-content {
            padding: 15px !important;
        }

        .gallery-no-image .gallery-card-content {
            padding: 20px !important;
        }

        .kbit-hero {
            padding: 100px 0 50px;
        }

        .kbit-hero h1 {
            font-size: 1.8rem;
        }

        .kbit-hero-subtitle {
            font-size: 0.9rem;
        }

        .kbit-hero-cta {
            margin-top: 30px;
        }

        .gallery-controls {
            top: 50px !important;
        }

        .gallery-category-filters .category-chip {
            padding: 5px 10px !important;
            font-size: 0.75rem !important;
        }

        .gallery-sort-toggle {
            width: 100% !important;
            justify-content: space-between !important;
        }

        .gallery-modern-pagination .page-item .page-link {
            width: 36px !important;
            height: 36px !important;
            font-size: 0.85rem !important;
        }
    }

    @media (max-width: 400px) {
        .gallery-card-image-container {
            height: 160px !important;
        }

        .kbit-hero {
            padding: 90px 0 45px;
        }

        .kbit-hero h1 {
            font-size: 1.6rem;
        }

        .kbit-hero-subtitle {
            font-size: 0.85rem;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fslightbox/3.3.1/index.min.js"></script>

<script>
    // Initialize AOS animation library
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-out-quad',
        offset: 100
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced Copy Protection
        document.addEventListener('selectstart', function(e) {
            if (e.target.closest('.gallery-section') || e.target.closest('.kbit-hero')) {
                e.preventDefault();
                showCopyProtectionToast('Maaf, teks tidak dapat disalin.');
            }
        });

        document.addEventListener('dragstart', function(e) {
            if (e.target.tagName === 'IMG' && (e.target.closest('.gallery-section') || e.target.closest('.kbit-hero'))) {
                e.preventDefault();
            }
        });

        document.addEventListener('contextmenu', function(e) {
            if (e.target.closest('.gallery-section') || e.target.closest('.kbit-hero')) {
                e.preventDefault();
                showCopyProtectionToast('Maaf, konten tidak dapat disalin atau disimpan.');
            }
        });

        document.addEventListener('copy', function(e) {
            if (e.target.closest('.gallery-section') || e.target.closest('.kbit-hero')) {
                e.preventDefault();
                showCopyProtectionToast('Maaf, konten tidak dapat disalin.');
            }
        });

        document.addEventListener('cut', function(e) {
            if (e.target.closest('.gallery-section') || e.target.closest('.kbit-hero')) {
                e.preventDefault();
                showCopyProtectionToast('Maaf, konten tidak dapat dipotong.');
            }
        });

        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === 'c' || e.key === 'x' || e.key === 's')) {
                if (e.target.closest('.gallery-section') || e.target.closest('.kbit-hero')) {
                    e.preventDefault();
                    showCopyProtectionToast('Maaf, konten tidak dapat disalin atau disimpan.');
                }
            }
        });

        // Current state
        let currentView = 'grid';
        let currentSort = 'date-desc';
        let currentSearch = '';
        let currentCategory = 'all';
        let currentMediaType = 'all';

        // Initialize gallery
        initGallery();

        // View options
        document.querySelectorAll('.view-option').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.view-option').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentView = this.dataset.view;
                applyViewMode();
            });
        });

        // Sort toggle
        const sortToggle = document.querySelector('.gallery-sort-toggle');
        const sortPanel = document.querySelector('.gallery-sort-panel');
        if (sortToggle && sortPanel) {
            sortToggle.addEventListener('click', function() {
                const isExpanded = this.getAttribute('aria-expanded') === 'true';
                this.setAttribute('aria-expanded', !isExpanded);
                sortPanel.classList.toggle('show');
            });

            // Close panel when clicking outside
            document.addEventListener('click', function(e) {
                if (!sortToggle.contains(e.target) && !sortPanel.contains(e.target)) {
                    sortToggle.setAttribute('aria-expanded', 'false');
                    sortPanel.classList.remove('show');
                }
            });
        }

        // Sort options
        document.querySelectorAll('.gallery-sort-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.gallery-sort-option').forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                currentSort = this.dataset.sort;
                document.querySelector('.sort-label').textContent = this.textContent.trim();
                sortToggle.setAttribute('aria-expanded', 'false');
                sortPanel.classList.remove('show');
                sortGallery();
            });
        });

        // Media type tabs
        document.querySelectorAll('.gallery-tab').forEach(tab => {
            tab.addEventListener('click', function() {
                document.querySelectorAll('.gallery-tab').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                currentMediaType = this.dataset.mediaType;
                filterGallery();
            });
        });

        // Category filter
        document.querySelectorAll('.category-chip').forEach(chip => {
            chip.addEventListener('click', function() {
                document.querySelectorAll('.category-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                currentCategory = this.dataset.category;
                filterGallery();
            });
        });

        // Search functionality
        const searchInput = document.getElementById('gallerySearch');
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function() {
                currentSearch = this.value.toLowerCase();
                filterGallery();
            }, 300));
        }

        // Clear search
        const clearSearchBtn = document.getElementById('galleryClearSearch');
        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function() {
                document.getElementById('gallerySearch').value = '';
                currentSearch = '';
                filterGallery();
            });
        }

        // Handle card clicks
        document.querySelectorAll('.gallery-card-link').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const galleryId = this.dataset.galleryId;
                const externalLink = this.dataset.externalLink;
                const galleryItem = document.querySelector(`.gallery-item[data-gallery-id="${galleryId}"]`);
                const mediaType = galleryItem.dataset.mediaType;
                const coverImage = galleryItem.dataset.coverImage;
                const additionalImages = JSON.parse(galleryItem.dataset.additionalImages);
                const totalImages = parseInt(galleryItem.dataset.totalImages);
                const captionBase = this.dataset.caption;

                const sources = [];
                if (mediaType === 'video' && externalLink) {
                    sources.push({
                        src: externalLink,
                        type: 'video',
                        caption: `${captionBase} - Video`
                    });
                } else if (coverImage) {
                    sources.push({
                        src: coverImage,
                        type: 'image',
                        caption: `${captionBase} - Foto 1 dari ${totalImages}`
                    });
                    additionalImages.forEach((img, index) => {
                        sources.push({
                            src: img,
                            type: 'image',
                            caption: `${captionBase} - Foto ${index + 2} dari ${totalImages}`
                        });
                    });
                }

                const lightbox = new FsLightbox();
                lightbox.props.sources = sources.map(s => s.src);
                lightbox.props.types = sources.map(s => s.type);
                lightbox.props.slideDistance = 15;
                lightbox.props.maxZoomLevel = 3;
                lightbox.props.onOpen = () => {
                    const slides = document.querySelectorAll('.fslightbox-slide');
                    slides.forEach((slide, index) => {
                        const existingCaption = slide.querySelector('.fslightbox-caption');
                        if (existingCaption) existingCaption.remove();

                        const caption = document.createElement('div');
                        caption.className = 'fslightbox-caption';
                        caption.textContent = sources[index].caption;
                        slide.appendChild(caption);
                    });

                    if (externalLink && mediaType !== 'video') {
                        const existingButton = document.querySelector('.gallery-external-link-btn');
                        if (existingButton) existingButton.remove();

                        const linkButton = document.createElement('a');
                        linkButton.className = 'gallery-external-link-btn';
                        linkButton.href = externalLink;
                        linkButton.target = '_blank';
                        linkButton.rel = 'noopener noreferrer';
                        linkButton.innerHTML = '<i class="fas fa-external-link-alt me-2"></i> Kunjungi Link';
                        document.querySelector('.fslightbox-container').appendChild(linkButton);

                        lightbox.props.onClose = () => {
                            linkButton.remove();
                        };
                    }

                    const zoomInBtn = document.createElement('button');
                    zoomInBtn.className = 'fslightbox-zoom-in';
                    zoomInBtn.innerHTML = '<i class="fas fa-search-plus"></i>';
                    zoomInBtn.onclick = () => lightbox.zoomIn();

                    const zoomOutBtn = document.createElement('button');
                    zoomOutBtn.className = 'fslightbox-zoom-out';
                    zoomOutBtn.innerHTML = '<i class="fas fa-search-minus"></i>';
                    zoomOutBtn.onclick = () => lightbox.zoomOut();

                    document.querySelector('.fslightbox-container').appendChild(zoomInBtn);
                    document.querySelector('.fslightbox-container').appendChild(zoomOutBtn);

                    lightbox.props.onClose = () => {
                        zoomInBtn.remove();
                        zoomOutBtn.remove();
                    };
                };

                lightbox.open(0);
            });
        });

        // Smooth scroll to content
        document.querySelector('.kbit-scroll-down-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('#gallery-content').scrollIntoView({
                behavior: 'smooth'
            });
        });

        // Intersection Observer for animations
        const animateElements = document.querySelectorAll('.kbit-animate');
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = 1;
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { 
            threshold: 0.1,
            rootMargin: '0px 0px -80px 0px'
        });

        animateElements.forEach(element => {
            element.style.opacity = 0;
            element.style.transform = 'translateY(20px)';
            element.style.transition = 'opacity 0.7s ease, transform 0.7s ease';
            observer.observe(element);
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const targetId = this.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                
                if (targetElement) {
                    window.scrollTo({
                        top: targetElement.offsetTop - 100,
                        behavior: 'smooth'
                    });
                }
            });
        });

        function initGallery() {
            applyViewMode();
            sortGallery();
        }

        function applyViewMode() {
            const container = document.getElementById('galleryContainer');
            if (container) {
                container.classList.remove(
                    'gallery-view-grid',
                    'gallery-view-compact'
                );
                container.classList.add(`gallery-view-${currentView}`);
            }
        }

        function sortGallery() {
            const container = document.getElementById('galleryContainer');
            if (!container) return;

            const items = Array.from(container.querySelectorAll('.gallery-item'));
            const visibleItems = filterItems();

            if (visibleItems === 0) {
                showEmptyState();
                return;
            }

            items.sort((a, b) => {
                if (a.style.display === 'none' || b.style.display === 'none') return 0;

                const aTitle = a.dataset.title;
                const bTitle = b.dataset.title;
                const aDate = parseInt(a.dataset.date);
                const bDate = parseInt(b.dataset.date);

                switch (currentSort) {
                    case 'date-desc':
                        return bDate - aDate;
                    case 'date-asc':
                        return aDate - bDate;
                    case 'title-asc':
                        return aTitle.localeCompare(bTitle);
                    case 'title-desc':
                        return bTitle.localeCompare(aTitle);
                    default:
                        return 0;
                }
            });

            items.forEach(item => container.appendChild(item));
        }

        function filterItems() {
            const container = document.getElementById('galleryContainer');
            if (!container) return 0;

            const items = container.querySelectorAll('.gallery-item');
            const searchTerm = currentSearch.toLowerCase();
            let visibleItems = 0;

            items.forEach(item => {
                const title = item.dataset.title;
                const categories = item.dataset.category.split(' ');
                const mediaType = item.dataset.mediaType;

                const matchesSearch = searchTerm === '' || title.includes(searchTerm);
                const matchesCategory = currentCategory === 'all' || categories.includes(currentCategory);
                const matchesMediaType = currentMediaType === 'all' || mediaType === currentMediaType;

                if (matchesSearch && matchesCategory && matchesMediaType) {
                    item.style.display = '';
                    visibleItems++;
                } else {
                    item.style.display = 'none';
                }
            });

            return visibleItems;
        }

        function filterGallery() {
            const visibleItems = filterItems();
            if (visibleItems === 0) {
                showEmptyState();
            } else {
                hideEmptyState();
                sortGallery();
            }
        }

        function showEmptyState() {
            let emptyState = document.getElementById('galleryEmptyState');
            const container = document.getElementById('galleryContainer');

            if (!emptyState && container) {
                emptyState = document.createElement('div');
                emptyState.id = 'galleryEmptyState';
                emptyState.className = 'gallery-empty-state';
                emptyState.innerHTML = `
                    <i class="fas fa-images"></i>
                    <h4>Tidak ada album yang ditemukan</h4>
                    <p>Coba sesuaikan pencarian atau kriteria filter Anda</p>
                `;
                container.parentNode.insertBefore(emptyState, container.nextSibling);
            }
        }

        function hideEmptyState() {
            const emptyState = document.getElementById('galleryEmptyState');
            if (emptyState) {
                emptyState.remove();
            }
        }

        function showCopyProtectionToast(message) {
            const existingToast = document.querySelector('.gallery-copy-protection-toast');
            if (existingToast) existingToast.remove();

            const toast = document.createElement('div');
            toast.className = 'gallery-copy-protection-toast';
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 2500);
        }

        function debounce(func, wait) {
            let timeout;
            return function() {
                const context = this, args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    func.apply(context, args);
                }, wait);
            };
        }
    });
</script>
@endpush
@endsection