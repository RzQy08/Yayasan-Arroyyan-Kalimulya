@extends('layouts.app')

@section('content')
<!-- Navigation Dots -->
<div class="scroll-nav">
    <div class="scroll-dot active" data-target="home"></div>
    <div class="scroll-dot" data-target="ketua"></div>
    <div class="scroll-dot" data-target="berita"></div>
    <div class="scroll-dot" data-target="aktivitas"></div>
</div>

<!-- Home Section - Redesigned -->
<section id="home">
    <div class="home-content">
        @if($background && $background->title)
            <h1 data-aos="fade-down" data-aos-delay="200" style="font-size: {{ $background->font_size }}px">{{ $background->title }}</h1>
        @else
            <h1 data-aos="fade-down" data-aos-delay="200">Yayasan Ar-Royyan</h1>
        @endif
        @if($background && $background->subtitle)
            <p class="lead" data-aos="fade-up" data-aos-delay="400" style="font-size: {{ $background->font_size_subtitle }}px">{{ $background->subtitle }}</p>
        @else
            <p class="lead" data-aos="fade-up" data-aos-delay="400">Membentuk Masyarakat Madani yang Beriman, Bertaqwa, dan Berakhlak Mulia</p>
        @endif
        <div class="home-buttons" data-aos="fade-up" data-aos-delay="600">
            <a href="/tentang" class="btn btn-primary">Selengkapnya <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
    <div class="scroll-indicator">
        <i class="fas fa-chevron-down"></i>
    </div>
</section>

<!-- Pesan Ketua Yayasan - Redesigned with Carousel -->
<section id="ketua" class="ketua-section section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center mb-5">
                <h2 class="section-title" data-aos="fade-down">Pesan Ketua Yayasan</h2>
                <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Kata Sambutan dari Pimpinan Kami</p>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-12">
                <div class="ketua-carousel-container">
                    <button class="carousel-btn prev" disabled>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div class="ketua-carousel">
                        <div class="carousel-track">
                            @foreach($yayasanMessages as $index => $message)
                            <div class="ketua-slide {{ $index === 0 ? 'active' : '' }}" @if($index === 0) data-aos="fade-right" @endif>
                                <div class="row align-items-center">
                                    <div class="col-lg-5 mb-4 mb-lg-0">
                                        <div class="ketua-img">
                                            <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='800' height='600' viewBox='0 0 800 600'%3E%3Crect fill='%234caf50' width='800' height='600'/%3E%3Ctext fill='%23ffffff' font-family='Arial' font-size='40' text-anchor='middle' x='400' y='300'%3E{{ $message->position }}%3C/text%3E%3E" 
                                                 data-src="{{ $message->image_path }}" 
                                                 alt="{{ $message->name }}" 
                                                 loading="lazy" 
                                                 class="lazy" 
                                                 draggable="false">
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="ketua-card">
                                            <h3>{{ $message->name }}</h3>
                                            <div class="ketua-position">{{ $message->position }}</div>
                                            <div class="divider"></div>
                                            <blockquote class="blockquote">{!! $message->message !!}</blockquote>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                            @if($yayasanMessages->isEmpty())
                            <div class="ketua-slide active" data-aos="fade-right">
                                <div class="row align-items-center">
                                    <div class="col-lg-5 mb-4 mb-lg-0">
                                        <div class="ketua-img">
                                            <img src="{{ asset('images/default-placeholder.jpg') }}" 
                                                 alt="Placeholder" 
                                                 loading="lazy" 
                                                 class="lazy" 
                                                 draggable="false">
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="ketua-card">
                                            <h3>Tidak Ada Pesan</h3>
                                            <div class="ketua-position">Yayasan Ar-Royyan</div>
                                            <div class="divider"></div>
                                            <blockquote class="blockquote">
                                                <p>Belum ada pesan dari yayasan yang tersedia saat ini.</p>
                                            </blockquote>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                    <button class="carousel-btn next">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <!-- Carousel Indicators -->
                    <div class="carousel-indicators">
                        @foreach($yayasanMessages as $index => $message)
                        <span class="indicator {{ $index === 0 ? 'active' : '' }}" 
                              data-slide="{{ $index }}"
                              data-tooltip="{{ $message->name }} - {{ $message->position }}"></span>
                        @endforeach
                        @if($yayasanMessages->isEmpty())
                        <span class="indicator active" data-slide="0" data-tooltip="Tidak Ada Pesan"></span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Berita Section - Simplified with only search bar -->
<section id="berita" class="arroyyan-news-section section-padding">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <div class="section-title">
                    <h2 data-aos="fade-down">Berita Terbaru</h2>
                    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Informasi dan Kegiatan Terkini dari Arroyyan</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mb-4">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="search-bar">
                    <input type="text" id="arroyyanNewsSearch" class="form-control" placeholder="Cari berita..." data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-search search-icon"></i>
                </div>
            </div>
        </div>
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
                                    <span class="news-card-date"><i class="far fa-calendar-alt me-1"></i> {{ date('d M Y', strtotime($item->tanggal_publikasi)) }}</span>
                                </div>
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
        <!-- View More Button -->
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="/berita" class="btn btn-more">
                <i class="fas fa-bullhorn me-2"></i>Lihat Lebih Banyak
            </a>
        </div>
    </div>
</section>

<!-- Aktivitas Terbaru - Redesigned with Search Bar -->
<section id="aktivitas" class="gallery-section section-padding">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <div class="section-title">
                    <h2 data-aos="fade-down">Aktivitas Terbaru</h2>
                    <p class="section-subtitle" data-aos="fade-up" data-aos-delay="100">Momen Berharga di Yayasan Ar-Royyan</p>
                </div>
            </div>
        </div>
        <div class="row justify-content-center mb-4">
            <div class="col-lg-6 col-md-8 col-sm-10">
                <div class="search-bar">
                    <input type="text" id="gallery-search" class="form-control" placeholder="Cari aktivitas..." data-aos="fade-up" data-aos-delay="200">
                    <i class="fas fa-search search-icon"></i>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="gallery-grid">
                    @foreach($galleries as $gallery)
                    <div class="gallery-item" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 50 }}" data-category="{{ strtolower($gallery->kategori) }}" data-title="{{ strtolower($gallery->judul) }}">
                        <figure class="gallery-figure">
                            <img src="{{ asset('storage/' . $gallery->gambar) }}" 
                                 alt="{{ $gallery->judul }}" 
                                 loading="lazy"
                                 class="gallery-image" 
                                 draggable="false">
                            <figcaption class="gallery-caption">
                                <h5 class="gallery-title">{{ $gallery->judul }}</h5>
                                <div class="gallery-meta">
                                    <span class="gallery-category">{{ $gallery->kategori }}</span>
                                    <span class="gallery-date">
                                        <i class="far fa-calendar-alt"></i> {{ $gallery->tanggal_upload->format('d M Y') }}
                                    </span>
                                </div>
                            </figcaption>
                            <div class="gallery-overlay">
                                <div class="gallery-actions">
                                    <button class="gallery-zoom-btn" data-image="{{ asset('storage/' . $gallery->gambar) }}" data-title="{{ $gallery->judul }}" data-category="{{ $gallery->kategori }}" data-date="{{ $gallery->tanggal_upload->format('d M Y') }}">
                                        <i class="fas fa-expand"></i>
                                    </button>
                                </div>
                            </div>
                        </figure>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="/gallery" class="btn btn-more">
                <i class="fas fa-images me-2"></i>Lihat Lebih Banyak
            </a>
        </div>
    </div>
</section>

<!-- Enhanced Gallery Modal -->
<div class="gallery-modal">
    <div class="modal-container">
        <span class="close-modal">&times;</span>
        <div class="modal-navigation">
            <button class="modal-nav-btn prev-btn"><i class="fas fa-chevron-left"></i></button>
            <div class="modal-content">
                <img id="modal-image" src="" alt="" class="modal-img" draggable="false">
                <div class="modal-caption">
                    <h4 id="modal-title"></h4>
                    <div class="modal-meta">
                        <span id="modal-category" class="badge-category"></span>
                        <span id="modal-date"><i class="far fa-calendar-alt"></i> </span>
                    </div>
                </div>
            </div>
            <button class="modal-nav-btn next-btn"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>
</div>

@push('styles')
<style>
    :root {
        --primary: #2e7d32; /* Hijau gelap */
        --secondary: #4caf50; /* Hijau medium */
        --accent: #81c784; /* Hijau muda */
        --light: #f1f8e9; /* Hijau sangat muda */
        --dark: #1b5e20; /* Hijau sangat gelap */
        --soft-green: #e8f5e9;
        --text-dark: #333;
        --text-medium: #555;
        --text-light: #777;
        --gold: #FFD700;
        --light-gold: #FFF9C4;
        --gradient-green: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
        --navbar-height: 70px;
        --transition: all 0.3s ease;
        /* From berita.blade.php */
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
    }
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        color: var(--text-dark);
        overflow-x: hidden;
        background-color: #f9f9f9;
        line-height: 1.6;
        padding-top: var(--navbar-height);
        user-select: none; /* Prevent text selection */
    }
    
    /* Hide scrollbar */
    body::-webkit-scrollbar {
        display: none;
    }
    
    body {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
    
    h1, h2, h3, h4, h5, h6 {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        color: var(--dark);
    }
    
    p {
        color: var(--text-medium);
        font-size: 1rem;
        line-height: 1.7;
    }
    
    .section-padding {
        padding: 80px 0;
    }
    
    .section-title {
        position: relative;
        margin-bottom: 50px;
        text-align: center;
    }
    
    .section-title h2 {
        font-size: 2.5rem;
        color: var(--dark);
        margin-bottom: 15px;
    }
    
    .section-subtitle {
        font-size: 1.1rem;
        max-width: 700px;
        margin: 0 auto;
        color: var(--text-medium);
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, var(--secondary), var(--accent));
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        border-radius: 2px;
    }
    
    /* Search Bar Styles */
    .search-bar {
        position: relative;
        max-width: 500px;
        margin: 0 auto;
    }
    
    .search-bar input.form-control {
        padding: 12px 40px 12px 20px;
        border-radius: 30px;
        border: 1px solid var(--light);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        font-size: 1rem;
        transition: var(--transition);
    }
    
    .search-bar input.form-control:focus {
        border-color: var(--secondary);
        box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.2);
        outline: none;
    }
    
    .search-bar .search-icon {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        font-size: 1.2rem;
    }
    
    /* Home Section - Improved */
    #home {
        background: url('{{ $background ? asset("storage/" . $background->image_path) : asset("images/default-background.jpg") }}') center/cover no-repeat;
        background-attachment: fixed;
        color: white;
        min-height: calc(100vh - var(--navbar-height));
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        text-align: center;
    }
    
    #home::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(27, 94, 32, 0.45); /* Changed opacity to 80% */
        z-index: 0;
    }
    
    .home-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        padding: 0 20px;
    }
    
    .home-content h1 {
        font-weight: 800;
        margin-bottom: 20px;
        line-height: 1.2;
        color: white;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }
    
    .home-content .lead {
        max-width: 700px;
        margin: 0 auto 30px;
        color: rgba(255, 255, 255, 0.9);
        text-shadow: 0 1px 3px rgba(0,0,0,0.2);
    }
    
    .home-buttons {
        display: flex;
        gap: 15px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-primary {
        background: var(--gold);
        border: none;
        padding: 12px 30px;
        font-weight: 600;
        border-radius: 30px;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
        color: var(--dark);
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.95rem;
    }
    
    .btn-primary:hover {
        background: white;
        transform: translateY(-3px);
        box-shadow: 0 7px 20px rgba(255, 255, 255, 0.4);
        color: var(--dark);
    }
    
    .scroll-indicator {
        position: absolute;
        bottom: 30px;
        left: 50%;
        transform: translateX(-50%);
        color: white;
        font-size: 1.5rem;
        animation: bounce 2s infinite;
        cursor: pointer;
    }
    
    @keyframes bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0) translateX(-50%);
        }
        40% {
            transform: translateY(-20px) translateX(-50%);
        }
        60% {
            transform: translateY(-10px) translateX(-50%);
        }
    }
    
    /* Navigation Dots - Improved */
    .scroll-nav {
        position: fixed;
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
        z-index: 1000;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    
    .scroll-dot {
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        border: 2px solid rgba(255, 255, 255, 0.5);
        cursor: pointer;
        transition: var(--transition);
        position: relative;
    }
    
    .scroll-dot.active {
        background: transparent;
        border-color: var(--gold);
        transform: scale(1.3);
    }
    
    .scroll-dot.active::before {
        content: '';
        position: absolute;
        width: 8px;
        height: 8px;
        background: var(--gold);
        border-radius: 50%;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
    }
    
    /* Ketua Yayasan - Improved with Carousel */
    .ketua-section {
        background: white;
        padding: 80px 0;
        position: relative;
        overflow: hidden;
    }
    
    .ketua-carousel-container {
        position: relative;
        padding: 0 50px;
    }
    
    .ketua-carousel {
        overflow: hidden;
        position: relative;
    }
    
    .ketua-carousel .carousel-track {
        display: flex;
        transition: transform 0.5s ease-in-out;
        touch-action: pan-y;
    }
    
    .ketua-slide {
        min-width: 100%;
        opacity: 0;
        transition: opacity 0.5s ease-in-out;
    }
    
    .ketua-slide.active {
        opacity: 1;
    }
    
    .ketua-card {
        background: white;
        border-radius: 15px;
        padding: 40px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        position: relative;
        overflow: hidden;
        transition: all 0.5s ease;
        border-left: 5px solid var(--secondary);
        height: 100%;
    }
    
    .ketua-card h3 {
        color: var(--dark);
        font-size: 2rem;
        margin-bottom: 5px;
    }
    
    .ketua-position {
        color: var(--secondary);
        font-weight: 600;
        margin-bottom: 20px;
    }
    
    .divider {
        width: 60px;
        height: 3px;
        background: var(--secondary);
        margin-bottom: 20px;
    }
    
    .ketua-card blockquote {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--text-medium);
        position: relative;
    }
    
    .ketua-card blockquote p {
        margin-bottom: 20px;
    }
    
    .ketua-img {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        height: 100%;
        position: relative;
    }
    
    .ketua-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.8s ease;
    }
    
    /* Carousel Buttons */
    .carousel-btn {
        position: absolute;
        top: -50px;
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.8);
        border: none;
        border-radius: 50%;
        color: var(--dark);
        font-size: 1.2rem;
        cursor: pointer;
        transition: var(--transition);
        z-index: 10;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .carousel-btn.prev {
        left: 0;
    }
    
    .carousel-btn.next {
        right: 0;
    }
    
    .carousel-btn:hover {
        background: var(--gold);
        color: var(--dark);
        transform: scale(1.1);
    }
    
    /* Carousel Indicators */
    .carousel-indicators {
        text-align: center;
        margin-top: 20px;
        display: flex;
        justify-content: center;
        gap: 15px;
    }
    
    .indicator {
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background: var(--text-light);
        cursor: pointer;
        transition: var(--transition);
    }
    
    .indicator.active {
        background: var(--gold);
        transform: scale(1.2);
    }
    
    .indicator[data-tooltip] {
        position: relative;
    }
    
    .indicator[data-tooltip]::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        background: var(--dark);
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 0.8rem;
        white-space: nowrap;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
        z-index: 10;
    }
    
    .indicator[data-tooltip]::before {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 50%;
        transform: translateX(-50%);
        border-width: 5px 5px 0;
        border-style: solid;
        border-color: var(--dark) transparent transparent;
        opacity: 0;
        visibility: hidden;
        transition: var(--transition);
    }
    
    .indicator[data-tooltip]:hover::after,
    .indicator[data-tooltip]:hover::before {
        opacity: 1;
        visibility: visible;
        bottom: calc(100% + 5px);
    }
    
    /* News Section - Enhanced Poster Design */
    .arroyyan-news-section {
        background: var(--light);
        position: relative;
        overflow: hidden;
    }
    
    .news-view-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin: 0 auto;
    }
    
    .news-item {
        transition: var(--transition);
    }
    
    .news-card {
        background: linear-gradient(135deg, var(--arroyyan-dark), var(--arroyyan-primary));
        border-radius: 15px;
        overflow: hidden;
        transition: var(--transition);
        position: relative;
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        border: 2px solid var(--light-gold);
    }
    
    .news-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        border-color: var(--gold);
    }
    
    .news-card-link {
        text-decoration: none;
        color: inherit;
        display: block;
    }
    
    .news-card-image-container {
        position: relative;
        height: 260px;
        overflow: hidden;
        border-bottom: 3px solid var(--gold);
    }
    
    .news-card-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
        filter: brightness(0.9);
    }
    
    .news-card:hover .news-card-image-container img {
        transform: scale(1.1);
        filter: brightness(1);
    }
    
    .news-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.6));
        transition: var(--transition);
    }
    
    .news-card:hover .news-image-overlay {
        background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.7));
    }
    
    .news-card-content {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 20px;
        color: white;
        text-align: left;
    }
    
    .news-card-title {
        font-size: 1.4rem;
        margin-bottom: 12px;
        text-shadow: 0 2px 5px rgba(0,0,0,0.4);
        font-weight: 700;
        color: var(--arroyyan-white);
        line-height: 1.3;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .news-card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    
    .news-badge {
        background: var(--arroyyan-secondary);
        color: var(--arroyyan-white);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    
    .event-badge {
        background: var(--arroyyan-blue);
    }
    
    .sport-badge {
        background: var(--arroyyan-teal);
    }
    
    .art-badge {
        background: var(--arroyyan-purple);
    }
    
    .news-program-badge {
        background: var(--light-gold);
        color: var(--dark);
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    
    .news-card-date {
        font-size: 0.9rem;
        color: rgba(255, 255, 255, 0.9);
        text-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }
    
    /* News Modal */
    .news-modal-image-container {
        max-height: 300px;
        overflow: hidden;
        border-radius: 10px;
    }
    
    .news-modal-image {
        width: 100%;
        max-height: 300px;
        object-fit: cover;
    }
    
    .news-modal-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    
    .news-modal-content {
        font-size: 1rem;
        line-height: 1.8;
        color: var(--text-dark);
    }
    
    .modal-footer .btn-secondary {
        background: var(--secondary);
        border: none;
        border-radius: 20px;
        padding: 8px 20px;
        font-weight: 600;
        transition: var(--transition);
    }
    
    .modal-footer .btn-secondary:hover {
        background: var(--dark);
        transform: translateY(-2px);
    }
    
    /* Copy Protection Toast */
    .news-copy-protection-toast {
        position: fixed;
        bottom: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: var(--dark);
        color: white;
        padding: 10px 20px;
        border-radius: 5px;
        z-index: 2000;
        font-size: 0.9rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    
    /* Enhanced Gallery Section */
    .gallery-section {
        background: white;
        position: relative;
        overflow: hidden;
    }
    
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin: 0 auto;
    }
    
    .gallery-item {
        border-radius: 10px;
        overflow: hidden;
        position: relative;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        transition: var(--transition);
    }
    
    .gallery-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }
    
    .gallery-figure {
        position: relative;
        width: 100%;
        margin: 0;
        padding: 0;
    }
    
    .gallery-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        display: block;
        transition: transform 0.5s ease;
    }
    
    .gallery-item:hover .gallery-image {
        transform: scale(1.05);
    }
    
    .gallery-caption {
        padding: 15px;
        background: white;
    }
    
    .gallery-title {
        font-size: 1.1rem;
        margin-bottom: 5px;
        color: var(--dark);
    }
    
    .gallery-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.85rem;
        color: var(--text-light);
    }
    
    .gallery-category {
        background: var(--light);
        color: var(--secondary);
        padding: 3px 10px;
        border-radius: 15px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .gallery-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        opacity: 0;
        transition: opacity 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }
    
    .gallery-zoom-btn {
        width: 50px;
        height: 50px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        border: none;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .gallery-zoom-btn:hover {
        background: var(--gold);
        color: var(--dark);
        transform: scale(1.1);
        box-shadow: 0 4px 10px rgba(255, 215, 0, 0.3);
    }
    
    /* Enhanced Gallery Modal */
    .gallery-modal {
        display: none;
        position: fixed;
        z-index: 2000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.9);
        overflow: auto;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .gallery-modal.show {
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
    }
    
    .modal-container {
        width: 90%;
        max-width: 1200px;
        position: relative;
    }
    
    .modal-navigation {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
    }
    
    .modal-nav-btn {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        width: 50px;
        height: 50px;
        border-radius: 50%;
        color: white;
        font-size: 1.2rem;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .modal-nav-btn:hover {
        background: var(--gold);
        color: var(--dark);
    }
    
    .modal-content {
        position: relative;
        text-align: center;
        margin: 0 20px;
    }
    
    .modal-img {
        max-width: 100%;
        max-height: 70vh;
        object-fit: contain;
        border-radius: 5px;
        box-shadow: 0 5px 30px rgba(0,0,0,0.3);
    }
    
    .modal-caption {
        padding: 20px;
        color: white;
        text-align: center;
        background: rgba(0,0,0,0.7);
        border-radius: 0 0 10px 10px;
        margin-top: -5px;
    }
    
    .modal-caption h4 {
        margin-bottom: 10px;
        font-size: 1.5rem;
    }
    
    .modal-meta {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .badge-category {
        background: var(--gold);
        color: var(--dark);
        padding: 5px 15px;
        border-radius: 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    .close-modal {
        position: absolute;
        top: 20px;
        right: 20px;
        color: white;
        font-size: 40px;
        font-weight: bold;
        cursor: pointer;
        transition: var(--transition);
    }
    
    .close-modal:hover {
        color: var(--gold);
        transform: rotate(90deg);
    }
    
    /* View More Button */
    .btn-more {
        background: var(--secondary);
        color: white;
        padding: 10px 25px;
        border-radius: 30px;
        font-weight: 600;
        transition: var(--transition);
        border: none;
    }
    
    .btn-more:hover {
        background: var(--dark);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        color: white;
    }
    
    /* Prevent text and image selection */
    .ketua-section,
    .arroyyan-news-section,
    .gallery-section,
    .home-content {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }
    
    img {
        pointer-events: none; /* Prevent right-click and drag */
    }
    
    /* Responsive Styles */
    @media (max-width: 1199px) {
        .home-content h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.85);
        }
        
        .home-content .lead {
            font-size: calc({{ $background->font_size_subtitle ?? 22 }}px * 0.85);
        }
        
        .section-padding {
            padding: 70px 0;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
        
        .carousel-indicators {
            gap: 12px;
        }
        
        .indicator {
            width: 14px;
            height: 14px;
        }
        
        .news-view-grid {
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        }
    }
    
    @media (max-width: 991px) {
        .section-title h2 {
            font-size: 2.2rem;
        }
        
        .scroll-nav {
            right: 15px;
        }
        
        .section-padding {
            padding: 60px 0;
        }
        
        .ketua-card {
            padding: 30px;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        }
        
        .modal-container {
            width: 95%;
        }
        
        .modal-img {
            max-height: 60vh;
        }
        
        .carousel-indicators {
            gap: 10px;
            margin-top: 20px;
        }
        
        .indicator {
            width: 12px;
            height: 12px;
        }
        
        .news-card-image-container {
            height: 240px;
        }
    }
    
    @media (max-width: 767px) {
        :root {
            --navbar-height: 60px;
        }
        
        .home-content h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.65);
        }
        
        .home-content .lead {
            font-size: calc({{ $background->font_size_subtitle ?? 22 }}px * 0.75);
        }
        
        .section-title h2 {
            font-size: 2rem;
        }
        
        .scroll-nav {
            display: none;
        }
        
        .section-padding {
            padding: 50px 0;
        }
        
        .ketua-card {
            margin-bottom: 15px;
        }
        
        .gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }
        
        .home-buttons {
            flex-direction: column;
            align-items: center;
        }
        
        .home-buttons .btn {
            width: 100%;
            max-width: 250px;
        }
        
        .modal-navigation {
            gap: 10px;
        }
        
        .modal-nav-btn {
            width: 40px;
            height: 40px;
            font-size: 1rem;
        }
        
        .modal-caption h4 {
            font-size: 1.2rem;
        }
        
        .search-bar input.form-control {
            padding: 10px 35px 10px 15px;
            font-size: 0.9rem;
        }
        
        .search-bar .search-icon {
            font-size: 1rem;
        }
        
        .carousel-indicators {
            gap: 8px;
            margin-top: 15px;
        }
        
        .indicator {
            width: 10px;
            height: 10px;
        }
        
        .indicator[data-tooltip]::after,
        .indicator[data-tooltip]::before {
            display: none; /* Hide tooltip on mobile */
        }
        
        .news-view-grid {
            grid-template-columns: 1fr;
        }
        
        .news-card-image-container {
            height: 200px;
        }
        
        .carousel-btn {
            display: none;
        }
        
        .ketua-carousel {
            touch-action: pan-x;
        }
    }
    
    @media (max-width: 575px) {
        .home-content h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.5);
        }
        
        .section-title h2 {
            font-size: 1.8rem;
        }
        
        .home-content .lead {
            font-size: calc({{ $background->font_size_subtitle ?? 22 }}px * 0.65);
        }
        
        .ketua-card {
            padding: 20px;
        }
        
        .ketua-card h3 {
            font-size: 1.5rem;
        }
        
        .ketua-card blockquote {
            font-size: 1rem;
        }
        
        .section-padding {
            padding: 40px 0;
        }
        
        .gallery-grid {
            grid-template-columns: 1fr;
        }
        
        .close-modal {
            font-size: 30px;
            top: 15px;
            right: 25px;
        }
        
        .modal-container {
            width: 100%;
            padding: 0 15px;
        }
        
        .modal-img {
            max-height: 50vh;
        }
        
        .modal-caption {
            padding: 15px;
        }
        
        .carousel-indicators {
            gap: 6px;
            margin-top: 10px;
        }
        
        .indicator {
            width: 8px;
            height: 8px;
        }
        
        .news-card-image-container {
            height: 180px;
        }
        
        .news-card-title {
            font-size: 1.2rem;
        }
        
        .news-card-meta {
            gap: 5px;
        }
        
        .news-badge,
        .news-program-badge {
            font-size: 0.7rem;
            padding: 4px 8px;
        }
        
        .news-card-date {
            font-size: 0.75rem;
        }
        
        .modal-dialog {
            margin: 0.5rem;
        }
        
        .modal-content {
            border-radius: 10px;
        }
        
        .modal-header {
            padding: 12px 15px;
        }
        
        .modal-title {
            font-size: 1.4rem;
        }
        
        .modal-body {
            padding: 0 15px 15px;
        }
        
        .news-modal-image-container {
            max-height: 200px;
            margin-bottom: 12px;
        }
        
        .news-modal-image {
            max-height: 200px;
        }
        
        .news-modal-content {
            font-size: 0.9rem;
        }
        
        .modal-footer {
            padding: 12px 15px;
        }
        
        .modal-footer .btn-secondary {
            padding: 6px 12px;
            font-size: 0.9rem;
        }
    }
    
    /* Untuk perangkat dengan tinggi layar kecil */
    @media (max-height: 600px) {
        #home {
            min-height: 600px;
        }
        
        .modal-img {
            max-height: 50vh;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // Prevent right-click on images and text
    document.addEventListener('contextmenu', function(e) {
        if (e.target.tagName === 'IMG' || 
            e.target.closest('.ketua-section, .arroyyan-news-section, .gallery-section, .home-content')) {
            e.preventDefault();
            showCopyProtectionToast('Maaf, konten tidak dapat disalin atau disimpan.');
        }
    });

    // Prevent drag-and-drop on images
    document.addEventListener('dragstart', function(e) {
        if (e.target.tagName === 'IMG') {
            e.preventDefault();
        }
    });

    // Prevent text selection
    document.addEventListener('selectstart', function(e) {
        if (e.target.closest('.arroyyan-news-section')) {
            e.preventDefault();
            showCopyProtectionToast('Maaf, teks tidak dapat disalin.');
        }
    });

    // Inisialisasi AOS
    AOS.init({
        duration: 1000,
        once: true,
        easing: 'ease-in-out'
    });
    
    // Navigation dots functionality
    const sections = document.querySelectorAll('section[id]');
    const dots = document.querySelectorAll('.scroll-dot');
    
    // Update navigation dots on scroll
    function updateActiveDot() {
        const scrollPosition = window.scrollY + 100;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollPosition >= sectionTop && scrollPosition < sectionTop + sectionHeight) {
                dots.forEach(dot => {
                    if (dot.getAttribute('data-target') === sectionId) {
                        dot.classList.add('active');
                    } else {
                        dot.classList.remove('active');
                    }
                });
            }
        });
    }
    
    window.addEventListener('scroll', updateActiveDot);
    
    // Click event for navigation dots
    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            const targetId = dot.getAttribute('data-target');
            const targetSection = document.getElementById(targetId);
            
            if (targetSection) {
                window.scrollTo({
                    top: targetSection.offsetTop - 70,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Scroll indicator click
    document.querySelector('.scroll-indicator')?.addEventListener('click', () => {
        const nextSection = document.querySelector('section:nth-of-type(2)');
        if (nextSection) {
            window.scrollTo({
                top: nextSection.offsetTop - 70,
                behavior: 'smooth'
            });
        }
    });
    
    // Carousel untuk Ketua Yayasan
    document.addEventListener('DOMContentLoaded', function() {
        const ketuaTrack = document.querySelector('.ketua-carousel .carousel-track');
        const ketuaSlides = document.querySelectorAll('.ketua-slide');
        const ketuaPrevBtn = document.querySelector('.ketua-carousel-container .carousel-btn.prev');
        const ketuaNextBtn = document.querySelector('.ketua-carousel-container .carousel-btn.next');
        const indicators = document.querySelectorAll('.carousel-indicators .indicator');
        let currentKetuaIndex = 0;
        let autoSlideInterval;
        let touchStartX = 0;
        let touchEndX = 0;

        function updateKetuaCarousel() {
            ketuaSlides.forEach((slide, index) => {
                slide.classList.remove('active');
                if (index === currentKetuaIndex) {
                    slide.classList.add('active');
                }
            });

            ketuaTrack.style.transform = `translateX(-${currentKetuaIndex * 100}%)`;

            ketuaPrevBtn.disabled = currentKetuaIndex === 0;
            ketuaNextBtn.disabled = currentKetuaIndex === ketuaSlides.length - 1;

            indicators.forEach((indicator, index) => {
                indicator.classList.remove('active');
                if (index === currentKetuaIndex) {
                    indicator.classList.add('active');
                }
            });
        }

        function slideKetuaNext() {
            if (currentKetuaIndex < ketuaSlides.length - 1) {
                currentKetuaIndex++;
                updateKetuaCarousel();
            }
        }

        function slideKetuaPrev() {
            if (currentKetuaIndex > 0) {
                currentKetuaIndex--;
                updateKetuaCarousel();
            }
        }

        function startAutoSlide() {
            autoSlideInterval = setInterval(() => {
                if (currentKetuaIndex < ketuaSlides.length - 1) {
                    currentKetuaIndex++;
                } else {
                    currentKetuaIndex = 0;
                }
                updateKetuaCarousel();
            }, 10000); // 10 seconds
        }

        function stopAutoSlide() {
            clearInterval(autoSlideInterval);
        }

        ketuaNextBtn.addEventListener('click', () => {
            stopAutoSlide();
            slideKetuaNext();
            startAutoSlide();
        });

        ketuaPrevBtn.addEventListener('click', () => {
            stopAutoSlide();
            slideKetuaPrev();
            startAutoSlide();
        });

        indicators.forEach((indicator, index) => {
            indicator.addEventListener('click', () => {
                stopAutoSlide();
                currentKetuaIndex = index;
                updateKetuaCarousel();
                startAutoSlide();
            });
        });

        // Touch swipe functionality
        ketuaTrack.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
            stopAutoSlide();
        });

        ketuaTrack.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
            startAutoSlide();
        });

        function handleSwipe() {
            const swipeDistance = touchEndX - touchStartX;
            if (swipeDistance > 50 && currentKetuaIndex > 0) {
                slideKetuaPrev();
            } else if (swipeDistance < -50 && currentKetuaIndex < ketuaSlides.length - 1) {
                slideKetuaNext();
            }
        }

        // Start auto-slide
        startAutoSlide();

        // Pause auto-slide on hover
        document.querySelector('.ketua-carousel').addEventListener('mouseenter', stopAutoSlide);
        document.querySelector('.ketua-carousel').addEventListener('mouseleave', startAutoSlide);

        updateKetuaCarousel();
    });
    
    // Berita functionality - Simplified with only search
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('arroyyanNewsSearch');
        
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                const newsItems = document.querySelectorAll('.news-item');
                
                newsItems.forEach(item => {
                    const title = item.dataset.title.toLowerCase();
                    if (title.includes(searchTerm)) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        }

        // News modal functionality
        const newsModal = document.getElementById('newsModal');
        if (newsModal) {
            newsModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const newsId = button.dataset.newsId;
                const newsItem = document.querySelector(`.news-item[data-news-id="${newsId}"]`);
                
                if (newsItem) {
                    const title = newsItem.dataset.title.replace(/(^\w|\s\w)/g, m => m.toUpperCase());
                    const content = newsItem.dataset.content;
                    const image = newsItem.dataset.image;
                    const category = newsItem.dataset.category.split(' ')[0];
                    const program = newsItem.querySelector('.news-program-badge').textContent;
                    const date = newsItem.querySelector('.news-card-date').textContent;

                    const modalTitle = newsModal.querySelector('.modal-title');
                    const modalImage = newsModal.querySelector('.news-modal-image');
                    const modalMeta = newsModal.querySelector('.news-modal-meta');
                    const modalContent = newsModal.querySelector('.news-modal-content');

                    modalTitle.textContent = title;
                    modalImage.src = image;
                    modalImage.alt = title;
                    modalMeta.innerHTML = `
                        <span class="news-badge ${category.toLowerCase()}-badge">${category}</span>
                        <span class="news-program-badge">${program}</span>
                        <small class="news-card-date"><i class="far fa-calendar-alt me-1"></i> ${date}</small>
                    `;
                    modalContent.innerHTML = content;
                }
            });
        }

        // Copy protection toast
        function showCopyProtectionToast(message) {
            const toast = document.createElement('div');
            toast.className = 'news-copy-protection-toast';
            toast.textContent = message;
            document.body.appendChild(toast);
            setTimeout(() => {
                toast.remove();
            }, 3000);
        }
    });

    // Gallery functionality
    const galleryItems = document.querySelectorAll('.gallery-item');
    const galleryModal = document.querySelector('.gallery-modal');
    const modalImage = document.getElementById('modal-image');
    const modalTitle = document.getElementById('modal-title');
    const modalCategory = document.getElementById('modal-category');
    const modalDate = document.getElementById('modal-date');
    const closeModal = document.querySelector('.close-modal');
    const prevBtn = document.querySelector('.modal-nav-btn.prev-btn');
    const nextBtn = document.querySelector('.modal-nav-btn.next-btn');
    let currentGalleryIndex = 0;

    function updateGalleryModal(index) {
        const item = galleryItems[index];
        modalImage.src = item.querySelector('.gallery-image').src;
        modalTitle.textContent = item.dataset.title;
        modalCategory.textContent = item.dataset.category.replace(/(^\w|\s\w)/g, m => m.toUpperCase());
        modalDate.innerHTML = `<i class="far fa-calendar-alt"></i> ${item.querySelector('.gallery-date').textContent}`;
        currentGalleryIndex = index;

        prevBtn.style.display = index === 0 ? 'none' : 'flex';
        nextBtn.style.display = index === galleryItems.length - 1 ? 'none' : 'flex';
    }

    galleryItems.forEach((item, index) => {
        item.querySelector('.gallery-zoom-btn').addEventListener('click', () => {
            galleryModal.classList.add('show');
            updateGalleryModal(index);
        });
    });

    closeModal.addEventListener('click', () => {
        galleryModal.classList.remove('show');
    });

    prevBtn.addEventListener('click', () => {
        if (currentGalleryIndex > 0) {
            updateGalleryModal(currentGalleryIndex - 1);
        }
    });

    nextBtn.addEventListener('click', () => {
        if (currentGalleryIndex < galleryItems.length - 1) {
            updateGalleryModal(currentGalleryIndex + 1);
        }
    });

    // Gallery search
    const gallerySearch = document.getElementById('gallery-search');
    gallerySearch.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        galleryItems.forEach(item => {
            const title = item.dataset.title.toLowerCase();
            const category = item.dataset.category.toLowerCase();
            if (title.includes(searchTerm) || category.includes(searchTerm)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });

    // Close modal on outside click
    galleryModal.addEventListener('click', (e) => {
        if (e.target === galleryModal) {
            galleryModal.classList.remove('show');
        }
    });

    // Lazy loading images
    const lazyImages = document.querySelectorAll('img.lazy');
    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                img.src = img.dataset.src;
                img.classList.remove('lazy');
                observer.unobserve(img);
            }
        });
    }, {
        rootMargin: '0px 0px 200px 0px',
        threshold: 0.1
    });

    lazyImages.forEach(img => observer.observe(img));
</script>
@endpush
@endsection