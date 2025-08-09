@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="sdit-hero">
    <div class="sdit-hero-overlay"></div>
    <div class="container">
        <div class="sdit-hero-content sdit-animate sdit-delay-1">
            <h1 style="font-size: {{ $background ? $background->font_size : '3.5rem' }}">{{ $background ? $background->title : 'SDIT Ar-Royyan' }}</h1>
            <p class="sdit-hero-subtitle" style="font-size: {{ $background ? $background->font_size_subtitle : '1.5rem' }}">{{ $background ? $background->subtitle : 'Membentuk Generasi Qur\'ani Berwawasan Global' }}</p>
            <div class="sdit-hero-cta sdit-animate sdit-delay-2">
                <a href="#sdit-about" class="sdit-scroll-down-btn">
                    <i class="fas fa-chevron-down"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="sdit-about-section" id="sdit-about">
    <div class="container">
        <div class="sdit-section-header sdit-animate">
            <span class="sdit-section-subtitle">Tentang Kami</span>
            <h2 class="sdit-section-title">
                <span class="sdit-icon-wrapper">
                    <i class="fas fa-school"></i>
                </span>
                <span>Mengenal SDIT Ar-Royyan</span>
            </h2>
            <div class="sdit-section-divider"></div>
        </div>
        
        <div class="sdit-about-content">
            <div class="sdit-about-image sdit-animate sdit-delay-1">
                <div class="sdit-image-frame">
                    <img src="{{ asset('storage/' . $tentang[0]->gambar) }}" alt="SDIT Ar-Royyan">
                </div>
            </div>
            <div class="sdit-about-text sdit-animate sdit-delay-2">
                <p>{{ $tentang[0]->deskripsi }}</p>
                
                <div class="sdit-feature-list">
                    @foreach($tentang->slice(3) as $item)
                    <div class="sdit-feature-item">
                        <div class="sdit-feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <div class="sdit-feature-text">
                            <h4>{{ $item->judul }}</h4>
                            <p>{{ $item->deskripsi }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Facilities Section -->
<section class="sdit-facilities-section" id="sdit-facilities">
    <div class="container">
        <div class="sdit-section-header sdit-animate">
            <span class="sdit-section-subtitle">Fasilitas</span>
            <h2 class="sdit-section-title">
                <span class="sdit-icon-wrapper">
                    <i class="fas fa-building"></i>
                </span>
                <span>Fasilitas Ar Royyan</span>
            </h2>
            <div class="sdit-section-divider"></div>
        </div>
        
        <div class="sdit-facilities-container">
            @foreach($fasilitas as $item)
            <div class="sdit-facility-card sdit-animate sdit-delay-{{ $loop->iteration % 2 + 1 }}" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="sdit-facility-icon">
                    <i class="{{ $item->icon }}"></i>
                </div>
                <div class="sdit-facility-content">
                    <h3>{{ $item->nama }}</h3>
                    <p>{{ $item->deskripsi }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="sdit-gallery-section" id="sdit-gallery">
    <div class="container">
        <div class="sdit-section-header sdit-animate">
            <span class="sdit-section-subtitle">Galeri</span>
            <h2 class="sdit-section-title">
                <span class="sdit-icon-wrapper">
                    <i class="fas fa-images"></i>
                </span>
                <span>SDIT Ar Royyan</span>
            </h2>
            <div class="sdit-section-divider"></div>
        </div>
        
        <div class="sdit-gallery-grid">
            @foreach($galeri as $item)
            <div class="sdit-gallery-item sdit-animate sdit-delay-1" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
                <div class="sdit-gallery-caption">
                    <h4>{{ $item->judul }}</h4>
                    <p>{{ $item->deskripsi }}</p>
                    <a href="{{ asset('storage/' . $item->gambar) }}" class="sdit-gallery-view" data-lightbox="sdit-gallery" data-title="{{ $item->judul }}">
                        <i class="fas fa-expand"></i>
                    </a>
                </div>
            </div>
            @endforeach
            
            @if($galeri->isEmpty())
                <p class="text-center">Belum ada galeri yang tersedia.</p>
            @endif
        </div>
        
        <div class="text-center mt-5 sdit-animate" data-aos="fade-up">
            <a href="/gallery" class="sdit-btn-secondary">
                <i class="fas fa-images"></i> Lihat Galeri Lengkap
            </a>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="sdit-map-section">
    <div class="container">
        <div class="sdit-section-header sdit-animate">
            <span class="sdit-section-subtitle">Lokasi</span>
            <h2 class="sdit-section-title">
                <span class="sdit-icon-wrapper">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <span>SDIT Ar Royyan</span>
            </h2>
            <div class="sdit-section-divider"></div>
        </div>
        <div class="sdit-map-container sdit-animate" data-aos="fade-up">
            @if($location && $location->latitude && $location->longitude)
                <div id="sdit-map" style="height: 350px; width: 100%; border-radius: var(--card-radius); overflow: hidden;" 
                     data-lat="{{ $location->latitude }}" 
                     data-lng="{{ $location->longitude }}" 
                     data-address="{{ $location->address }}"></div>
            @else
                <p class="text-center text-gray-500">Lokasi SDIT Ar-Royyan belum tersedia.</p>
            @endif
        </div>
    </div>
</section>
@endsection

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">

<style>
    :root {
        --primary: #0d6e3c;
        --primary-dark: #094a29;
        --primary-light: #e8f5e9;
        --accent: #43a047;
        --secondary: #ff6b00;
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
    }

    /* Base Styles */
    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
       
        color: var(--dark);
        background-color: var(--light);
        line-height: 1.6;
        overflow-x: hidden;
    }

    .container {
        max-width: 1280px;
        margin: 0 auto;
        padding: 0 24px;
    }

    a {
        text-decoration: none;
        color: inherit;
        transition: var(--transition);
    }

    /* Hero Section */
    .sdit-hero {
        position: relative;
        margin-top: 100px;
        padding: 200px 0 150px;
        text-align: center;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(58, 181, 136, 0.35), rgba(45, 142, 93, 0.25)),
                    url('{{ $background ? asset("storage/" . $background->image_path) : asset("images/default-background.jpg") }}') center/cover no-repeat;
        color: var(--white);
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        margin-bottom: 60px;
    }

    .sdit-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.5));
        z-index: 0;
    }

    .sdit-hero-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .sdit-hero h1 {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        margin-bottom: 24px;
        line-height: 1.2;
        background: linear-gradient(to right, var(--white), var(--gold));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .sdit-hero-subtitle {
        font-weight: 300;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 40px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .sdit-hero-cta {
        margin-top: 60px;
    }

    .sdit-scroll-down-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        color: var(--white);
        font-size: 1.5rem;
        text-decoration: none;
        transition: var(--transition);
        animation: sdit-bounce 2s infinite;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
    }

    .sdit-scroll-down-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(5px);
    }

    @keyframes sdit-bounce {
        0%, 20%, 50%, 80%, 100% {
            transform: translateY(0);
        }
        40% {
            transform: translateY(-20px);
        }
        60% {
            transform: translateY(-10px);
        }
    }

    /* Section Header */
    .sdit-section-header {
        text-align: center;
        margin-bottom: 70px;
        position: relative;
        padding-top: 30px;
    }

    .sdit-section-subtitle {
        display: block;
        font-size: 1rem;
        color: var(--secondary);
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .sdit-section-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 20px;
        color: var(--primary-dark);
        font-size: 2.25rem;
        font-weight: 700;
    }

    .sdit-icon-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        border-radius: 50%;
        color: var(--white);
        font-size: 2rem;
        box-shadow: 0 8px 20px rgba(13, 110, 60, 0.3);
    }

    .sdit-section-divider {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--gold));
        margin: 0 auto 15px;
        border-radius: 2px;
    }

    /* Buttons */
    .sdit-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: var(--white);
        border: none;
        border-radius: 50px;
        padding: 12px 25px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        box-shadow: 0 5px 15px rgba(13, 110, 60, 0.3);
        position: relative;
        overflow: hidden;
        z-index: 1;
        cursor: pointer;
    }

    .sdit-btn-primary:hover {
        color: var(--white);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(13, 110, 60, 0.4);
    }

    .sdit-btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-dark), var(--primary));
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .sdit-btn-primary:hover::before {
        opacity: 1;
    }

    .sdit-btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--white);
        color: var(--primary-dark);
        border: 2px solid var(--primary);
        border-radius: 50px;
        padding: 10px 25px;
        font-size: 1rem;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .sdit-btn-secondary:hover {
        color: var(--white);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(13, 110, 60, 0.2);
    }

    .sdit-btn-secondary::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 100%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        transition: var(--transition);
        z-index: -1;
    }

    .sdit-btn-secondary:hover::before {
        width: 100%;
    }

    /* About Section */
    .sdit-about-section {
        padding: var(--section-padding);
        background-color: var(--light);
        position: relative;
        overflow: hidden;
    }

    .sdit-about-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 40px;
    }

    .sdit-about-image {
        width: 100%;
        position: relative;
    }

    .sdit-image-frame {
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: var(--glass-shadow);
        transition: var(--transition);
        position: relative;
        background: var(--glass);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(10px);
    }

    .sdit-image-frame img {
        width: 100%;
        height: auto;
        display: block;
        transition: var(--transition);
    }

    .sdit-image-frame:hover img {
        transform: scale(1.05);
    }

    .sdit-about-text {
        width: 100%;
    }

    .sdit-about-text p {
        color: var(--gray);
        font-size: 1rem;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    .sdit-feature-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .sdit-feature-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        transition: var(--transition);
        padding: 12px;
        border-radius: var(--border-radius);
        background: var(--glass);
        border: 1px solid var(--glass-border);
        box-shadow: var(--glass-shadow);
        backdrop-filter: blur(10px);
    }

    .sdit-feature-item:hover {
        transform: translateX(5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .sdit-feature-icon {
        flex-shrink: 0;
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 1.4rem;
        box-shadow: 0 5px 15px rgba(13, 110, 60, 0.3);
        transition: var(--transition);
    }

    .sdit-feature-item:hover .sdit-feature-icon {
        transform: rotate(15deg) scale(1.1);
        background: linear-gradient(135deg, var(--gold), var(--secondary));
    }

    .sdit-feature-text h4 {
        font-size: 1.1rem;
        color: var(--primary-dark);
        margin-bottom: 5px;
        transition: var(--transition);
    }

    .sdit-feature-item:hover .sdit-feature-text h4 {
        color: var(--secondary);
    }

    .sdit-feature-text p {
        margin: 0;
        font-size: 0.9rem;
        color: var(--gray);
    }

    /* Facilities Section */
    .sdit-facilities-section {
        padding: var(--section-padding);
        background: linear-gradient(to bottom, var(--white), var(--primary-light));
    }

    .sdit-facilities-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }

    .sdit-facility-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: var(--card-radius);
        padding: 20px;
        text-align: center;
        transition: var(--transition);
        box-shadow: var(--glass-shadow);
        backdrop-filter: blur(10px);
    }

    .sdit-facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .sdit-facility-icon {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 15px;
        transition: var(--transition);
    }

    .sdit-facility-card:hover .sdit-facility-icon {
        color: var(--gold);
        transform: scale(1.1);
    }

    .sdit-facility-content h3 {
        font-size: 1.3rem;
        color: var(--primary-dark);
        margin-bottom: 10px;
        transition: var(--transition);
    }

    .sdit-facility-card:hover .sdit-facility-content h3 {
        color: var(--secondary);
    }

    .sdit-facility-content p {
        font-size: 0.9rem;
        color: var(--gray);
    }

    /* Gallery Section */
    .sdit-gallery-section {
        padding: var(--section-padding);
        background-color: var(--light);
    }

    .sdit-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .sdit-gallery-item {
        border-radius: var(--border-radius);
        overflow: hidden;
        box-shadow: var(--glass-shadow);
        transition: var(--transition);
        position: relative;
        height: 200px;
        background: var(--glass);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(10px);
    }

    .sdit-gallery-item::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(0,0,0,0.7), transparent 70%);
        opacity: 0;
        transition: var(--transition);
        z-index: 1;
    }

    .sdit-gallery-item:hover {
        transform: scale(1.03);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .sdit-gallery-item:hover::before {
        opacity: 1;
    }

    .sdit-gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .sdit-gallery-item:hover img {
        transform: scale(1.1);
    }

    .sdit-gallery-caption {
        position: absolute;
        bottom: -100%;
        left: 0;
        width: 100%;
        padding: 15px;
        color: white;
        z-index: 2;
        transition: var(--transition);
    }

    .sdit-gallery-item:hover .sdit-gallery-caption {
        bottom: 0;
    }

    .sdit-gallery-caption h4 {
        font-size: 1.1rem;
        margin-bottom: 5px;
    }

    .sdit-gallery-caption p {
        font-size: 0.8rem;
        opacity: 0.9;
        margin-bottom: 8px;
    }

    .sdit-gallery-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        background: var(--white);
        color: var(--primary-dark);
        border-radius: 50%;
        transition: var(--transition);
    }

    .sdit-gallery-view:hover {
        background: var(--gold);
        color: var(--white);
        transform: scale(1.1);
    }

    /* Lightbox Custom Styles */
    .lb-number {
        color: var(--white);
        font-size: 1rem;
        font-family: 'Poppins', sans-serif;
        background: rgba(0, 0, 0, 0.7);
        padding: 5px 10px;
        border-radius: 5px;
        margin-top: 10px;
    }

    .lb-image {
        border-radius: var(--border-radius);
        border: 5px solid var(--white);
        box-shadow: 0 10px 20px rgba(0,0,0,0.3);
    }

    .lb-outerContainer {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(10px);
        border-radius: var(--card-radius);
    }

    .lb-nav a.lb-prev, .lb-nav a.lb-next {
        background: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .lb-nav a.lb-prev:hover, .lb-nav a.lb-next:hover {
        background: var(--primary);
    }

    .lb-data .lb-caption {
        font-family: 'Poppins', sans-serif;
        font-size: 1.2rem;
        font-weight: 600;
        color: var(--white);
        background: rgba(0, 0, 0, 0.7);
        padding: 10px;
        border-radius: 5px;
    }

    .lb-data .lb-close {
        background: var(--secondary);
        border-radius: 50%;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .lb-data .lb-close:hover {
        background: var(--gold);
    }

    /* Map Section */
    .sdit-map-section {
        padding-bottom: var(--section-padding);
    }

    .sdit-map-container {
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: var(--glass-shadow);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(10px);
    }

    /* Animations */
    @keyframes sdit-fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .sdit-animate {
        animation: sdit-fadeIn 1s ease forwards;
        opacity: 0;
    }

    .sdit-delay-1 { animation-delay: 0.2s; }
    .sdit-delay-2 { animation-delay: 0.4s; }
    .sdit-delay-3 { animation-delay: 0.6s; }

    /* Responsive Adjustments */
    @media (max-width: 1200px) {
        .container {
            max-width: 100%;
            padding: 0 40px;
        }

        .sdit-hero h1 {
            font-size: {{ $background ? $background->font_size : '3rem' }};
        }

        .sdit-hero-subtitle {
            font-size: {{ $background ? $background->font_size_subtitle : '1.3rem' }};
        }

        .sdit-gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        }
    }

    @media (max-width: 992px) {
        .sdit-hero {
            padding: 180px 0 120px;
        }

        .sdit-about-content {
            flex-direction: column;
            gap: 30px;
        }

        .sdit-gallery-item {
            height: 250px;
        }

        .sdit-map-container {
            height: 400px;
        }
    }

    @media (max-width: 768px) {
        .sdit-hero {
            padding: 150px 0 100px;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }

        .sdit-hero h1 {
            font-size: {{ $background ? ($background->font_size ? 'calc(' . $background->font_size . ' * 0.714)' : '2.5rem') : '2.5rem' }};
        }

        .sdit-hero-subtitle {
            font-size: {{ $background ? ($background->font_size_subtitle ? 'calc(' . $background->font_size_subtitle . ' * 0.867)' : '1.2rem') : '1.2rem' }};
        }

        .sdit-section-title {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .sdit-icon-wrapper {
            width: 70px;
            height: 70px;
            font-size: 1.8rem;
        }

        .sdit-gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }

    @media (max-width: 576px) {
        .container {
            padding: 0 20px;
        }

        .sdit-hero {
            padding: 120px 0 80px;
        }

        .sdit-hero h1 {
            font-size: {{ $background ? ($background->font_size ? 'calc(' . $background->font_size . ' * 0.571)' : '2rem') : '2rem' }};
        }

        .sdit-hero-subtitle {
            font-size: {{ $background ? ($background->font_size_subtitle ? 'calc(' . $background->font_size_subtitle . ' * 0.667)' : '1rem') : '1rem' }};
        }

        .sdit-facility-card {
            padding: 15px;
        }

        .sdit-gallery-item {
            height: 200px;
        }

        .sdit-map-container {
            height: 350px;
        }
    }

    /* Utility Classes */
    .text-center {
        text-align: center;
    }

    .mt-5 {
        margin-top: 3rem;
    }

    /* Prevent content copying */
    .sdit-hero, .sdit-about-section, .sdit-facilities-section, .sdit-gallery-section, .sdit-map-section {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }

    .sdit-hero img, .sdit-about-section img, .sdit-facilities-section img, .sdit-gallery-section img, .sdit-map-section img {
        pointer-events: none;
        -webkit-user-drag: none;
        user-drag: none;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>
<!-- Google Maps JavaScript API -->
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDXbmsnN9ezbAScphNgcMnpMEez5r0gHZI&callback=initMap" async defer></script>

<script>
    // Initialize AOS animation library
    AOS.init({
        duration: 1000,
        once: true,
        easing: 'ease-out-quad',
        offset: 120
    });

    // Initialize particles.js
    document.addEventListener('DOMContentLoaded', function() {
        if (document.getElementById('sdit-particles-js')) {
            particlesJS('sdit-particles-js', {
                "particles": {
                    "number": {
                        "value": 60,
                        "density": {
                            "enable": true,
                            "value_area": 800
                        }
                    },
                    "color": {
                        "value": "#ffffff"
                    },
                    "shape": {
                        "type": "circle",
                        "stroke": {
                            "width": 0,
                            "color": "#000000"
                        }
                    },
                    "opacity": {
                        "value": 0.3,
                        "random": false,
                        "anim": {
                            "enable": false,
                            "speed": 1,
                            "opacity_min": 0.1,
                            "sync": false
                        }
                    },
                    "size": {
                        "value": 3,
                        "random": true,
                        "anim": {
                            "enable": false,
                            "speed": 40,
                            "size_min": 0.1,
                            "sync": false
                        }
                    },
                    "line_linked": {
                        "enable": true,
                        "distance": 150,
                        "color": "#ffffff",
                        "opacity": 0.2,
                        "width": 1
                    },
                    "move": {
                        "enable": true,
                        "speed": 2,
                        "direction": "none",
                        "random": false,
                        "straight": false,
                        "out_mode": "out",
                        "bounce": false,
                        "attract": {
                            "enable": false,
                            "rotateX": 600,
                            "rotateY": 1200
                        }
                    }
                },
                "interactivity": {
                    "detect_on": "canvas",
                    "events": {
                        "onhover": {
                            "enable": true,
                            "mode": "grab"
                        },
                        "onclick": {
                            "enable": true,
                            "mode": "push"
                        },
                        "resize": true
                    },
                    "modes": {
                        "grab": {
                            "distance": 140,
                            "line_linked": {
                                "opacity": 1
                            }
                        },
                        "bubble": {
                            "distance": 400,
                            "size": 40,
                            "duration": 2,
                            "opacity": 8,
                            "speed": 3
                        },
                        "repulse": {
                            "distance": 200,
                            "duration": 0.4
                        },
                        "push": {
                            "particles_nb": 4
                        },
                        "remove": {
                            "particles_nb": 2
                        }
                    }
                },
                "retina_detect": true
            });
        }
    });

    // Initialize Google Map
    function initMap() {
        const mapElement = document.getElementById('sdit-map');
        if (mapElement) {
            const lat = parseFloat(mapElement.dataset.lat);
            const lng = parseFloat(mapElement.dataset.lng);
            const address = mapElement.dataset.address;

            if (!isNaN(lat) && !isNaN(lng)) {
                const map = new google.maps.Map(mapElement, {
                    zoom: 15,
                    center: { lat: lat, lng: lng },
                    mapTypeId: google.maps.MapTypeId.ROADMAP,
                    styles: [
                        {
                            featureType: "all",
                            elementType: "labels.text.fill",
                            stylers: [{ color: "#0d6e3c" }]
                        },
                        {
                            featureType: "poi",
                            elementType: "all",
                            stylers: [{ visibility: "simplified" }]
                        },
                        {
                            featureType: "road",
                            elementType: "all",
                            stylers: [{ saturation: -30 }]
                        }
                    ]
                });

                const marker = new google.maps.Marker({
                    position: { lat: lat, lng: lng },
                    map: map,
                    title: "SDIT Ar-Royyan",
                    icon: {
                        path: google.maps.SymbolPath.CIRCLE,
                        scale: 10,
                        fillColor: "#FF0000",
                        fillOpacity: 1,
                        strokeColor: "#FFFFFF",
                        strokeWeight: 2
                    }
                });

                const infoWindow = new google.maps.InfoWindow({
                    content: `<div style="font-family: 'Poppins', sans-serif; padding: 10px;">
                                <h3 style="font-size: 1.2rem; color: #0d6e3c; margin-bottom: 5px;">SDIT Ar-Royyan</h3>
                                <p style="font-size: 0.9rem; color: #5a5a5a;">${address}</p>
                              </div>`
                });

                marker.addListener('click', () => {
                    infoWindow.open(map, marker);
                });

                // Open info window by default
                infoWindow.open(map, marker);
            } else {
                console.error('Invalid latitude or longitude values');
            }
        }
    }

    // Lightbox configuration
    document.addEventListener('DOMContentLoaded', function() {
        lightbox.option({
            'resizeDuration': 200,
            'wrapAround': true,
            'alwaysShowNavOnTouchDevices': true,
            'showImageNumberLabel': true,
            'albumLabel': "Gambar %1 dari %2"
        });
    });

    // Animation trigger
    document.addEventListener('DOMContentLoaded', function() {
        // Prevent content copying
        document.addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        document.addEventListener('selectstart', function(e) {
            e.preventDefault();
        });

        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('dragstart', function(e) {
                e.preventDefault();
            });
        });

        // Smooth scroll to content
        document.querySelector('.sdit-scroll-down-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('#sdit-about').scrollIntoView({
                behavior: 'smooth'
            });
        });

        // Intersection Observer for animations
        const animateElements = document.querySelectorAll('.sdit-animate');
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
            rootMargin: '0px 0px -100px 0px'
        });

        animateElements.forEach(element => {
            element.style.opacity = 0;
            element.style.transform = 'translateY(30px)';
            element.style.transition = 'opacity 0.8s ease, transform 0.8s ease';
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
                        top: targetElement.offsetTop - 120,
                        behavior: 'smooth'
                    });
                }
            });
        });
    });
</script>
@endpush