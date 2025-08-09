@extends('layouts.app')

@section('content')
<div class="arroyyan-news-section bg-soft-gradient">
    <!-- Hero Header with Parallax Effect -->
    <section class="berita-header">
        <div class="berita-header-overlay"></div>
        <div class="container">
            <div class="berita-header-content kbit-animate kbit-delay-1">
                <h1 style="font-size: {{ $background ? $background->font_size : '3.5rem' }}">{{ $background ? $background->title : 'Berita Ar-Royyan' }}</h1>
                <p class="berita-header-subtitle"style="font-size: {{ $background ? $background->font_size_subtitle : '1.5rem' }}">{{ $background ? $background->subtitle : '---' }}</p>
                <div class="berita-header-cta kbit-animate kbit-delay-2">
                    <a href="#news-content" class="kbit-scroll-down-btn">
                        <i class="fas fa-chevron-down"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="container mt-5" id="news-content">
        <!-- Enhanced News Controls -->
        <div class="news-controls mb-4" data-aos="fade-up">
            <div class="news-controls-bar">
                <!-- Category Tabs and View Options -->
                <div class="news-tabs-container">
                    <div class="news-view-options">
                        <button type="button" class="view-option active" data-view="grid" title="Tampilan Grid" aria-label="Grid view">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button type="button" class="view-option" data-view="compact" title="Tampilan Padat" aria-label="Compact view">
                            <i class="fas fa-th"></i>
                        </button>
                    </div>
                </div>
                <!-- Sort Button -->
                <div class="news-sort-container">
                    <button class="news-sort-toggle" type="button" aria-expanded="false">
                        <i class="fas fa-sort me-2"></i> Urutkan: <span class="sort-label">Terbaru</span>
                        <i class="fas fa-chevron-down ms-2"></i>
                    </button>
                    <div class="news-sort-panel">
                        <button class="news-sort-option active" data-sort="date-desc"><i class="fas fa-clock me-2"></i> Terbaru</button>
                        <button class="news-sort-option" data-sort="date-asc"><i class="fas fa-hourglass-start me-2"></i> Terlama</button>
                        <button class="news-sort-option" data-sort="title-asc"><i class="fas fa-sort-alpha-down me-2"></i> A-Z</button>
                        <button class="news-sort-option" data-sort="title-desc"><i class="fas fa-sort-alpha-up-alt me-2"></i> Z-A</button>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-3">
                <div class="col-12 col-md-6">
                    <div class="news-search-container">
                        <i class="fas fa-search search-icon"></i>
                        <input type="text" id="arroyyanNewsSearch" class="search-input" placeholder="Cari berita..." aria-label="Search news">
                        <button class="search-clear" type="button" id="arroyyanClearSearch" aria-label="Clear search">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <!-- Category Filters -->
                    <div class="news-category-filters">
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

        <!-- News Content -->
        <div id="arroyyanNewsContainer" class="row g-4 news-view-grid">
            @foreach($berita as $item)
            <div class="news-item" 
                 data-title="{{ strtolower($item->judul) }}"
                 data-date="{{ strtotime($item->tanggal_publikasi) }}"
                 data-category="{{ $item->kategori }} program-{{ $item->id_program }}"
                 data-news-id="{{ $item->id_berita }}"
                 data-content="{{ htmlspecialchars($item->isi_berita) }}"
                 data-image="{{ asset('storage/' . $item->gambar) }}"
                 data-likes="0"
                 data-views="0">
                <div class="news-card card h-100 border-0 shadow-lg overflow-hidden">
                    <a href="#" class="news-card-link" data-bs-toggle="modal" data-bs-target="#newsModal" data-news-id="{{ $item->id_berita }}">
                        <div class="news-card-image-container">
                            <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img" alt="{{ $item->judul }}" loading="lazy" onerror="this.src='{{ asset('images/placeholder.jpg') }}'">
                            <div class="news-image-overlay"></div>
                            <div class="news-card-content">
                                <h3 class="news-card-title">{{ $item->judul }}</h3>
                                <div class="news-card-meta">
                                    <span class="news-badge 
                                        @if($item->kategori == 'Kegiatan') event-badge
                                        @elseif($item->kategori == 'Dokumentasi') sport-badge
                                        @elseif($item->kategori == 'Pengumuman') art-badge
                                        @endif">
                                        {{ $item->kategori }}
                                    </span>
                                    <span class="news-program-badge">
                                        {{ $item->program->nama_program }}
                                    </span>
                                    <small class="news-card-date"><i class="far fa-calendar-alt me-1"></i> {{ date('d M Y', strtotime($item->tanggal_publikasi)) }}</small>
                                </div>
                            </div>
                            <div class="news-card-actions">
                                <button class="news-action-btn news-like-btn" data-id="{{ $item->id_berita }}" aria-label="Suka berita ini">
                                    <i class="far fa-heart"></i>
                                    <span class="news-count">0</span>
                                </button>
                                <button class="news-action-btn news-view-btn" aria-label="Jumlah dilihat">
                                    <i class="far fa-eye"></i>
                                    <span class="news-count">0</span>
                                </button>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        <!-- News Modal -->
        <div class="modal fade" id="newsModal" tabindex="-1" aria-labelledby="newsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="newsModalLabel"></h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="news-modal-image-container">
                            <img src="" class="news-modal-image img-fluid mb-3" alt="">
                        </div>
                        <div class="news-modal-meta mb-3"></div>
                        <div class="news-modal-content"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modern Pagination -->
        @if($berita->hasPages())
        <div class="d-flex justify-content-center mt-5" data-aos="fade-up">
            <nav aria-label="News pagination">
                <ul class="pagination news-modern-pagination">
                    @if($berita->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true">
                            <span class="page-link"><i class="fas fa-chevron-left"></i></span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $berita->previousPageUrl() }}" rel="prev" aria-label="Previous">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    @endif

                    @foreach($berita->getUrlRange(1, $berita->lastPage()) as $page => $url)
                        @if($page == $berita->currentPage())
                            <li class="page-item active" aria-current="page">
                                <span class="page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach

                    @if($berita->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $berita->nextPageUrl() }}" rel="next" aria-label="Next">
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

<style>
    :root {
        --arroyyan-primary: #27ae60 !important;
        --arroyyan-secondary: #2ecc71 !important;
        --arroyyan-dark: #219653 !important;
        --arroyyan-light: #d5f5e3 !important;
        --arroyyan-soft: #e8f8f5 !important;
        --arroyyan-forest: #1e8449 !important;
        --arroyyan-white: #ffffff !important;
        --arroyyan-light-gray: #f8f9fa !important;
        --arroyyan-medium-gray: #e9ecef !important;
        --arroyyan-dark-gray: #495057 !important;
        --arroyyan-black: #212529 !important;
        --arroyyan-teal: #26a69a !important;
        --arroyyan-blue: #3498db !important;
        --arroyyan-purple: #9b59b6 !important;
        --gold: #FFD700;
    }

    /* Prevent text selection */
    .arroyyan-news-section, .berita-header {
        user-select: none !important;
        -webkit-user-select: none !important;
        -moz-user-select: none !important;
        -ms-user-select: none !important;
        -webkit-touch-callout: none !important;
        font-family: 'Inter', 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif !important;
        line-height: 1.6 !important;
        margin-top: 50px !important;
        position: relative !important;
        overflow: hidden !important;
        padding-bottom: 60px !important;
    }

    .arroyyan-news-section img, .berita-header img {
        pointer-events: none !important;
        -webkit-user-drag: none !important;
        user-drag: none !important;
        draggable: false !important;
    }

    /* Hero Header */
    .berita-header {
        position: relative;
        padding: 160px 0 80px;
        text-align: center;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(58, 181, 136, 0.35), rgba(45, 142, 93, 0.25)),
                    url('{{ $background ? asset("storage/" . $background->image_path) : asset("images/news-hero.jpg") }}') center/cover no-repeat;
        color: var(--arroyyan-white);
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
    }

    .berita-header-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.5));
        z-index: 0;
    }

    .berita-header-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .berita-header h1 {
        font-family: 'Montserrat', sans-serif;
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 15px;
        line-height: 1.2;
        background: linear-gradient(to right, var(--arroyyan-white), var(--gold));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .berita-header-subtitle {
        font-size: 1.3rem;
        font-weight: 300;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 30px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .berita-header-cta {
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
        color: var(--arroyyan-white);
        font-size: 1.2rem;
        text-decoration: none;
        transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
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
            transform: translateY(-8px);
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

    /* Background Gradient */
    .bg-soft-gradient {
        background: linear-gradient(135deg, #f5f7fa 0%, #e8f8f5 100%) !important;
    }

    /* News Controls */
    .news-controls {
        background: rgba(255, 255, 255, 0.9) !important;
        backdrop-filter: blur(10px) !important;
        padding: 15px !important;
        border-radius: 15px !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15) !important;
        position: sticky !important;
        top: 80px !important;
        z-index: 1000 !important;
    }

    .news-controls-bar {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        flex-wrap: wrap !important;
        gap: 10px !important;
    }

    .news-tabs-container {
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        flex-wrap: wrap !important;
    }

    /* View Options */
    .news-view-options {
        display: flex !important;
        gap: 6px !important;
    }

    .news-view-options .view-option {
        width: 34px !important;
        height: 34px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        background: transparent !important;
        border: 1px solid var(--arroyyan-light-gray) !important;
        border-radius: 6px !important;
        color: var(--arroyyan-dark-gray) !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
    }

    .news-view-options .view-option:hover {
        background: var(--arroyyan-light) !important;
        color: var(--arroyyan-primary) !important;
        transform: scale(1.05) !important;
    }

    .news-view-options .view-option.active {
        background: var(--arroyyan-primary) !important;
        color: var(--arroyyan-white) !important;
        border-color: var(--arroyyan-primary) !important;
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3) !important;
    }

    /* Sort Container */
    .news-sort-container {
        position: relative !important;
    }

    .news-sort-toggle {
        display: flex !important;
        align-items: center !important;
        padding: 8px 16px !important;
        font-size: 0.95rem !important;
        font-weight: 500 !important;
        color: var(--arroyyan-dark-gray) !important;
        background: var(--arroyyan-white) !important;
        border: 1px solid var(--arroyyan-light-gray) !important;
        border-radius: 6px !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
    }

    .news-sort-toggle:hover {
        background: var(--arroyyan-primary) !important;
        color: var(--arroyyan-white) !important;
        border-color: var(--arroyyan-primary) !important;
        transform: scale(1.05) !important;
    }

    .news-sort-toggle[aria-expanded="true"] .fa-chevron-down {
        transform: rotate(180deg) !important;
    }

    .news-sort-panel {
        display: none !important;
        position: absolute !important;
        top: 100% !important;
        right: 0 !important;
        background: var(--arroyyan-white) !important;
        border-radius: 6px !important;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2) !important;
        padding: 8px !important;
        z-index: 1200 !important;
        min-width: 160px !important;
        animation: slideDown 0.3s ease !important;
    }

    .news-sort-panel.show {
        display: block !important;
    }

    .news-sort-option {
        display: flex !important;
        align-items: center !important;
        padding: 8px 12px !important;
        font-size: 0.9rem !important;
        color: var(--arroyyan-dark-gray) !important;
        background: transparent !important;
        border: none !important;
        width: 100% !important;
        text-align: left !important;
        transition: all 0.3s ease !important;
    }

    .news-sort-option:hover {
        background: var(--arroyyan-light) !important;
        color: var(--arroyyan-primary) !important;
        transform: translateX(5px) !important;
    }

    .news-sort-option.active {
        background: var(--arroyyan-primary) !important;
        color: var(--arroyyan-white) !important;
        font-weight: 600 !important;
    }

    /* Search Container */
    .news-search-container {
        position: relative !important;
        width: 100% !important;
        transition: all 0.3s ease !important;
    }

    .news-search-container .search-icon {
        position: absolute !important;
        left: 15px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        color: var(--arroyyan-dark-gray) !important;
        z-index: 2 !important;
    }

    .news-search-container .search-input {
        width: 100% !important;
        padding: 10px 15px 10px 40px !important;
        border-radius: 6px !important;
        border: none !important;
        background: var(--arroyyan-white) !important;
        font-size: 0.95rem !important;
        transition: all 0.4s ease !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
    }

    .news-search-container .search-input:focus {
        outline: none !important;
        box-shadow: 0 6px 20px rgba(39, 174, 96, 0.3) !important;
        transform: scale(1.02) !important;
    }

    .news-search-container .search-clear {
        position: absolute !important;
        right: 15px !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        background: none !important;
        border: none !important;
        color: var(--arroyyan-dark-gray) !important;
        cursor: pointer !important;
        opacity: 0.7 !important;
        transition: all 0.3s ease !important;
    }

    .news-search-container .search-clear:hover {
        opacity: 1 !important;
        color: var(--arroyyan-primary) !important;
    }

    /* Category Filters */
    .news-category-filters {
        overflow-x: auto !important;
        padding-bottom: 8px !important;
        -webkit-overflow-scrolling: touch !important;
    }

    .news-category-filters .scroll-container {
        display: flex !important;
        gap: 8px !important;
        padding: 8px 0 !important;
    }

    .news-category-filters .category-chip {
        display: inline-flex !important;
        align-items: center !important;
        padding: 6px 12px !important;
        background: var(--arroyyan-white) !important;
        border: 1px solid var(--arroyyan-light-gray) !important;
        border-radius: 6px !important;
        font-size: 0.85rem !important;
        font-weight: 500 !important;
        color: var(--arroyyan-dark-gray) !important;
        cursor: pointer !important;
        transition: all 0.3s ease !important;
        white-space: nowrap !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08) !important;
    }

    .news-category-filters .category-chip:hover {
        color: var(--arroyyan-primary) !important;
        border-color: var(--arroyyan-primary) !important;
        transform: scale(1.05) !important;
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.2) !important;
    }

    .news-category-filters .category-chip.active {
        background: var(--arroyyan-primary) !important;
        color: var(--arroyyan-white) !important;
        border-color: var(--arroyyan-primary) !important;
        box-shadow: 0 4px 12px rgba(39, 174, 96, 0.2) !important;
    }

    /* News Card Styles */
    .news-card {
        transition: all 0.4s ease !important;
        border-radius: 12px !important;
        overflow: hidden !important;
        background: var(--arroyyan-white) !important;
        position: relative !important;
        z-index: 900 !important;
    }

    .news-card:hover {
        transform: translateY(-8px) !important;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2) !important;
    }

    .news-card-image-container {
        position: relative !important;
        height: 280px !important;
        overflow: hidden !important;
    }

    .news-card .card-img {
        width: 100% !important;
        height: 100% !important;
        object-fit: cover !important;
        transition: transform 0.6s ease !important;
    }

    .news-card:hover .card-img {
        transform: scale(1.1) !important;
    }

    .news-image-overlay {
        position: absolute !important;
        top: 0 !important;
        left: 0 !important;
        width: 100% !important;
        height: 100% !important;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.8), rgba(0, 0, 0, 0.2)) !important;
        transition: all 0.3s ease !important;
    }

    .news-card:hover .news-image-overlay {
        background: linear-gradient(to top, rgba(0, 0, 0, 0.9), rgba(0, 0, 0, 0.3)) !important;
    }

    .news-card-content {
        position: absolute !important;
        bottom: 0 !important;
        left: 0 !important;
        width: 100% !important;
        padding: 20px !important;
        color: var(--arroyyan-white) !important;
        z-index: 2 !important;
    }

    .news-card-title {
        font-size: 1.25rem !important;
        font-weight: 700 !important;
        margin-bottom: 10px !important;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5) !important;
    }

    .news-card-meta {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        align-items: center !important;
    }

    .news-badge {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 5px 10px !important;
        border-radius: 5px !important;
        transition: all 0.3s ease !important;
    }

    .news-program-badge {
        font-size: 0.75rem !important;
        font-weight: 600 !important;
        padding: 5px 10px !important;
        border-radius: 5px !important;
        background-color: rgba(255, 255, 255, 0.3) !important;
        color: var(--arroyyan-white) !important;
    }

    .event-badge {
        background-color: var(--arroyyan-primary) !important;
    }

    .sport-badge {
        background-color: var(--arroyyan-blue) !important;
    }

    .art-badge {
        background-color: var(--arroyyan-purple) !important;
    }

    .news-card-date {
        color: rgba(255, 255, 255, 0.95) !important;
        font-size: 0.8rem !important;
    }

    .news-card-actions {
        position: absolute !important;
        top: 12px !important;
        left: 12px !important;
        display: flex !important;
        gap: 6px !important;
        opacity: 0 !important;
        transform: translateY(-10px) !important;
        transition: all 0.3s ease !important;
        z-index: 2 !important;
    }

    .news-card:hover .news-card-actions {
        opacity: 1 !important;
        transform: translateY(0) !important;
    }

    .news-action-btn {
        display: flex !important;
        align-items: center !important;
        gap: 4px !important;
        padding: 5px 8px !important;
        background: rgba(255, 255, 255, 0.9) !important;
        border: none !important;
        border-radius: 20px !important;
        color: var(--arroyyan-dark-gray) !important;
        font-size: 0.75rem !important;
        cursor: pointer !important;
        transition: all 0.2s !important;
    }

    .news-action-btn:hover {
        background: var(--arroyyan-white) !important;
        color: var(--arroyyan-primary) !important;
    }

    .news-action-btn .news-count {
        font-size: 0.7rem !important;
        font-weight: 500 !important;
    }

    .news-like-btn.active {
        color: #e74c3c !important;
    }

    /* Pagination */
    .news-modern-pagination {
        gap: 6px !important;
    }

    .news-modern-pagination .page-item .page-link {
        width: 40px !important;
        height: 40px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 50% !important;
        border: none !important;
        color: var(--arroyyan-dark-gray) !important;
        background: var(--arroyyan-white) !important;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        transition: all 0.3s ease !important;
    }

    .news-modern-pagination .page-item .page-link:hover {
        background: var(--arroyyan-primary) !important;
        color: var(--arroyyan-white) !important;
        transform: scale(1.1) !important;
    }

    .news-modern-pagination .page-item.active .page-link {
        background: var(--arroyyan-primary) !important;
        color: var(--arroyyan-white) !important;
        box-shadow: 0 6px 15px rgba(39, 174, 96, 0.3) !important;
    }

    .news-modern-pagination .page-item.disabled .page-link {
        opacity: 0.6 !important;
        pointer-events: none !important;
    }

    /* News View Modes */
    .news-view-grid {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)) !important;
        gap: 1.5rem !important;
    }

    .news-view-compact {
        display: grid !important;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)) !important;
        gap: 1rem !important;
    }

    /* Empty State */
    .news-empty-state {
        text-align: center !important;
        padding: 40px 15px !important;
        width: 100% !important;
        color: var(--arroyyan-dark-gray) !important;
        grid-column: 1 / -1 !important;
        background: var(--arroyyan-white) !important;
        border-radius: 12px !important;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1) !important;
    }

    .news-empty-state i {
        font-size: 3rem !important;
        color: var(--arroyyan-medium-gray) !important;
        margin-bottom: 15px !important;
    }

    .news-empty-state h4 {
        font-weight: 700 !important;
        margin-bottom: 10px !important;
        font-size: 1.4rem !important;
    }

    .news-empty-state p {
        color: var(--arroyyan-dark-gray) !important;
        opacity: 0.9 !important;
        font-size: 0.95rem !important;
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 12px !important;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.3) !important;
        background: var(--arroyyan-white) !important;
    }

    .modal-header {
        border-bottom: none !important;
        padding: 15px 20px !important;
    }

    .modal-title {
        font-size: 1.6rem !important;
        font-weight: 700 !important;
        color: var(--arroyyan-dark-gray) !important;
    }

    .modal-body {
        padding: 0 20px 20px !important;
    }

    .news-modal-image-container {
        width: 100% !important;
        max-height: 300px !important;
        overflow: hidden !important;
        border-radius: 8px !important;
        margin-bottom: 15px !important;
    }

    .news-modal-image {
        width: 100% !important;
        height: auto !important;
        max-height: 300px !important;
        object-fit: contain !important;
        object-position: center !important;
        border-radius: 8px !important;
    }

    .news-modal-meta {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 8px !important;
        margin-bottom: 15px !important;
    }

    .news-modal-content {
        font-size: 0.95rem !important;
        color: var(--arroyyan-dark-gray) !important;
        line-height: 1.7 !important;
    }

    .modal-footer {
        border-top: none !important;
        padding: 15px 20px !important;
    }

    .modal-footer .btn-secondary {
        background: var(--arroyyan-primary) !important;
        border: none !important;
        border-radius: 6px !important;
        padding: 8px 16px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
    }

    .modal-footer .btn-secondary:hover {
        background: var(--arroyyan-dark) !important;
        transform: scale(1.05) !important;
    }

    /* Copy Protection Toast */
    .news-copy-protection-toast {
        position: fixed !important;
        bottom: 20px !important;
        right: 20px !important;
        background: var(--arroyyan-primary) !important;
        color: var(--arroyyan-white) !important;
        padding: 12px 20px !important;
        border-radius: 8px !important;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2) !important;
        z-index: 9999 !important;
        animation: news-fadeIn 0.4s, news-fadeOut 0.4s 2.5s !important;
        animation-fill-mode: forwards !important;
        font-size: 0.9rem !important;
        font-weight: 500 !important;
    }

    /* Card Link */
    .news-card-link {
        text-decoration: none !important;
        color: inherit !important;
        display: block !important;
        height: 100% !important;
    }

    /* Animations */
    @keyframes heroFadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes news-fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes news-fadeOut {
        from { opacity: 1; }
        to { opacity: 0; }
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Responsive Adjustments */
    @media (max-width: 1200px) {
        .container {
            max-width: 100%;
            padding: 0 30px;
        }

        .berita-header h1 {
            font-size: 2.5rem;
        }

        .berita-header-subtitle {
            font-size: 1.2rem;
        }
    }

    @media (max-width: 992px) {
        .news-view-grid {
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)) !important;
        }

        .news-view-compact {
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)) !important;
        }

        .berita-header {
            padding: 140px 0 70px;
        }

        .news-controls-bar {
            flex-direction: column !important;
            align-items: flex-start !important;
        }

        .news-tabs-container {
            width: 100% !important;
            justify-content: space-between !important;
        }
    }

    @media (max-width: 768px) {
        .arroyyan-news-section {
            margin-top: 60px !important;
            padding-bottom: 80px !important;
        }

        .news-card-image-container {
            height: 200px !important;
        }

        .berita-header {
            padding: 120px 0 60px;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }

        .berita-header h1 {
            font-size: 2.2rem;
        }

        .berita-header-subtitle {
            font-size: 1.1rem;
        }

        .kbit-scroll-down-btn {
            width: 45px;
            height: 45px;
            font-size: 1rem;
        }

        .news-controls {
            top: 60px !important;
            padding: 12px !important;
        }

        .news-view-options .view-option {
            width: 32px !important;
            height: 32px !important;
            font-size: 0.85rem !important;
        }

        .news-sort-toggle {
            padding: 7px 14px !important;
            font-size: 0.9rem !important;
        }

        .news-sort-panel {
            min-width: 140px !important;
        }

        .news-sort-option {
            padding: 7px 10px !important;
            font-size: 0.85rem !important;
        }

        .news-search-container .search-input {
            padding: 8px 12px 8px 35px !important;
            font-size: 0.9rem !important;
        }

        .news-search-container .search-icon {
            left: 12px !important;
        }

        .news-search-container .search-clear {
            right: 12px !important;
        }

        .news-card-title {
            font-size: 1.15rem !important;
        }

        .news-card-content {
            padding: 15px !important;
        }
    }

    @media (max-width: 576px) {
        .container {
            padding: 0 15px;
        }

        .news-view-grid {
            grid-template-columns: 1fr !important;
        }

        .news-view-compact {
            grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)) !important;
        }

        .news-card-image-container {
            height: 180px !important;
        }

        .berita-header {
            padding: 100px 0 50px;
        }

        .berita-header h1 {
            font-size: 1.8rem;
        }

        .berita-header-subtitle {
            font-size: 0.95rem;
        }

        .news-category-filters .category-chip {
            padding: 6px 10px !important;
            font-size: 0.8rem !important;
        }

        .news-sort-toggle {
            width: 100% !important;
            justify-content: space-between !important;
            padding: 6px 12px !important;
        }

        .news-card-title {
            font-size: 1.1rem !important;
        }

        .news-card-meta {
            gap: 5px !important;
        }

        .news-badge,
        .news-program-badge {
            font-size: 0.7rem !important;
            padding: 4px 8px !important;
        }

        .news-card-date {
            font-size: 0.75rem !important;
        }

        .news-card-actions {
            top: 10px !important;
            left: 10px !important;
            gap: 5px !important;
        }

        .news-action-btn {
            padding: 4px 6px !important;
            font-size: 0.7rem !important;
        }

        .news-action-btn .news-count {
            font-size: 0.65rem !important;
        }

        .modal-dialog {
            margin: 0.5rem !important;
        }

        .modal-content {
            border-radius: 10px !important;
        }

        .modal-header {
            padding: 12px 15px !important;
        }

        .modal-title {
            font-size: 1.4rem !important;
        }

        .modal-body {
            padding: 0 15px 15px !important;
        }

        .news-modal-image-container {
            max-height: 200px !important;
            margin-bottom: 12px !important;
        }

        .news-modal-image {
            max-height: 200px !important;
        }

        .news-modal-content {
            font-size: 0.9rem !important;
        }

        .modal-footer {
            padding: 12px 15px !important;
        }

        .modal-footer .btn-secondary {
            padding: 6px 12px !important;
            font-size: 0.9rem !important;
        }

        .news-modern-pagination .page-item .page-link {
            width: 36px !important;
            height: 36px !important;
            font-size: 0.9rem !important;
        }

        .news-copy-protection-toast {
            bottom: 15px !important;
            right: 15px !important;
            padding: 10px 15px !important;
            font-size: 0.8rem !important;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize AOS animations
        AOS.init({
            duration: 800,
            easing: 'ease-out-quad',
            once: true,
            offset: 100
        });

        // Prevent text selection and image dragging
        document.addEventListener('selectstart', function(e) {
            if (e.target.closest('.arroyyan-news-section') || e.target.closest('.berita-header')) {
                e.preventDefault();
                showCopyProtectionToast('Maaf, teks tidak dapat disalin.');
            }
        });

        document.addEventListener('dragstart', function(e) {
            if (e.target.tagName === 'IMG' && (e.target.closest('.arroyyan-news-section') || e.target.closest('.berita-header'))) {
                e.preventDefault();
            }
        });

        document.addEventListener('contextmenu', function(e) {
            if (e.target.closest('.arroyyan-news-section') || e.target.closest('.berita-header')) {
                e.preventDefault();
                showCopyProtectionToast('Maaf, konten tidak dapat disalin atau disimpan.');
            }
        });

        document.addEventListener('copy', function(e) {
            if (e.target.closest('.arroyyan-news-section') || e.target.closest('.berita-header')) {
                e.preventDefault();
                showCopyProtectionToast('Maaf, menyalin konten tidak diizinkan.');
            }
        });

        document.addEventListener('paste', function(e) {
            if (e.target.closest('.arroyyan-news-section') || e.target.closest('.berita-header')) {
                e.preventDefault();
                showCopyProtectionToast('Maaf, menempel konten tidak diizinkan.');
            }
        });

        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && (e.key === 'c' || e.key === 'v' || e.key === 's')) {
                if (e.target.closest('.arroyyan-news-section') || e.target.closest('.berita-header')) {
                    e.preventDefault();
                    showCopyProtectionToast('Maaf, tindakan ini tidak diizinkan.');
                }
            }
        });

        // Current state
        let currentView = 'grid';
        let currentSort = 'date-desc';
        let currentSearch = '';
        let currentCategory = 'all';

        // Initialize news
        initNews();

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
        const sortToggle = document.querySelector('.news-sort-toggle');
        const sortPanel = document.querySelector('.news-sort-panel');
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
        document.querySelectorAll('.news-sort-option').forEach(option => {
            option.addEventListener('click', function() {
                document.querySelectorAll('.news-sort-option').forEach(opt => opt.classList.remove('active'));
                this.classList.add('active');
                currentSort = this.dataset.sort;
                document.querySelector('.sort-label').textContent = this.textContent.trim();
                sortToggle.setAttribute('aria-expanded', 'false');
                sortPanel.classList.remove('show');
                sortNews();
            });
        });

        // Category filter (chips)
        document.querySelectorAll('.category-chip').forEach(chip => {
            chip.addEventListener('click', function() {
                document.querySelectorAll('.category-chip').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                currentCategory = this.dataset.category;
                filterNews();
            });
        });

        // Search functionality
        const searchInput = document.getElementById('arroyyanNewsSearch');
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function() {
                currentSearch = this.value.toLowerCase();
                filterNews();
            }, 300));
        }

        // Clear search
        const clearSearchBtn = document.getElementById('arroyyanClearSearch');
        if (clearSearchBtn) {
            clearSearchBtn.addEventListener('click', function() {
                document.getElementById('arroyyanNewsSearch').value = '';
                currentSearch = '';
                filterNews();
            });
        }

        // Prevent action buttons from triggering modal
        document.querySelectorAll('.news-action-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
            });
        });

        // Modal content population
        document.querySelectorAll('.news-card-link').forEach(link => {
            link.addEventListener('click', function() {
                const newsId = this.dataset.newsId;
                const newsItem = document.querySelector(`.news-item[data-news-id="${newsId}"]`);
                
                if (newsItem) {
                    const title = newsItem.dataset.title.charAt(0).toUpperCase() + newsItem.dataset.title.slice(1);
                    const image = newsItem.dataset.image;
                    const content = newsItem.dataset.content;
                    const category = newsItem.dataset.category.split(' ')[0];
                    const date = new Date(parseInt(newsItem.dataset.date) * 1000).toLocaleDateString('id-ID', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    });
                    const program = newsItem.querySelector('.news-program-badge').textContent;

                    // Populate modal
                    document.querySelector('#newsModalLabel').textContent = title;
                    document.querySelector('.news-modal-image').src = image;
                    document.querySelector('.news-modal-image').alt = title;
                    document.querySelector('.news-modal-content').innerHTML = decodeURIComponent(content);

                    // Populate meta
                    const metaContainer = document.querySelector('.news-modal-meta');
                    metaContainer.innerHTML = `
                        <span class="news-badge ${category === 'Kegiatan' ? 'event-badge' : category === 'Dokumentasi' ? 'sport-badge' : 'art-badge'}">
                            ${category}
                        </span>
                        <span class="news-program-badge">${program}</span>
                        <small class="news-card-date"><i class="far fa-calendar-alt me-1"></i> ${date}</small>
                    `;
                }
            });
        });

        // Smooth scroll to content
        document.querySelector('.kbit-scroll-down-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('#news-content').scrollIntoView({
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
            element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
            observer.observe(element);
        });

        function initNews() {
            applyViewMode();
            sortNews();
        }

        function applyViewMode() {
            const container = document.getElementById('arroyyanNewsContainer');
            if (container) {
                container.classList.remove(
                    'news-view-grid',
                    'news-view-compact'
                );
                container.classList.add(`news-view-${currentView}`);
            }
        }

        function sortNews() {
            const container = document.getElementById('arroyyanNewsContainer');
            if (!container) return;

            const items = Array.from(container.querySelectorAll('.news-item'));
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
            const container = document.getElementById('arroyyanNewsContainer');
            if (!container) return 0;

            const items = container.querySelectorAll('.news-item');
            const searchTerm = currentSearch.toLowerCase();
            let visibleItems = 0;

            items.forEach(item => {
                const title = item.dataset.title;
                const categories = item.dataset.category.split(' ');

                const matchesSearch = searchTerm === '' || title.includes(searchTerm);
                const matchesCategory = currentCategory === 'all' || categories.includes(currentCategory);

                if (matchesSearch && matchesCategory) {
                    item.style.display = '';
                    visibleItems++;
                } else {
                    item.style.display = 'none';
                }
            });

            return visibleItems;
        }

        function filterNews() {
            const visibleItems = filterItems();
            if (visibleItems === 0) {
                showEmptyState();
            } else {
                hideEmptyState();
                sortNews();
            }
        }

        function showEmptyState() {
            let emptyState = document.getElementById('arroyyanNewsEmptyState');
            const container = document.getElementById('arroyyanNewsContainer');

            if (!emptyState && container) {
                emptyState = document.createElement('div');
                emptyState.id = 'arroyyanNewsEmptyState';
                emptyState.className = 'news-empty-state';
                emptyState.innerHTML = `
                    <i class="fas fa-newspaper"></i>
                    <h4>Tidak ada berita yang ditemukan</h4>
                    <p>Coba sesuaikan pencarian atau kriteria filter Anda</p>
                `;
                container.parentNode.insertBefore(emptyState, container.nextSibling);
            }
        }

        function hideEmptyState() {
            const emptyState = document.getElementById('arroyyanNewsEmptyState');
            if (emptyState) {
                emptyState.remove();
            }
        }

        function showCopyProtectionToast(message) {
            const existingToast = document.querySelector('.news-copy-protection-toast');
            if (existingToast) existingToast.remove();

            const toast = document.createElement('div');
            toast.className = 'news-copy-protection-toast';
            toast.textContent = message;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.remove();
            }, 3000);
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