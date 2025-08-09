@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="tkit-hero">
    <div class="tkit-hero-overlay"></div>
    <div class="container">
        <div class="tkit-hero-content tkit-animate tkit-delay-1">
            <h1 style="font-size: {{ $background ? $background->font_size : '3.5rem' }}">{{ $background ? $background->title : 'TKIT Ar-Royyan' }}</h1>
            <p class="tkit-hero-subtitle" style="font-size: {{ $background ? $background->font_size_subtitle : '1.5rem' }}">{{ $background ? $background->subtitle : 'Membentuk Generasi Qur\'ani Sejak Dini' }}</p>
            <div class="tkit-hero-cta tkit-animate tkit-delay-2">
                <a href="#tkit-about" class="tkit-scroll-down-btn">
                    <i class="fas fa-chevron-down"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="tkit-about-section" id="tkit-about">
    <div class="container">
        <div class="tkit-section-header tkit-animate">
            <span class="tkit-section-subtitle">Tentang Kami</span>
            <h2 class="tkit-section-title">
                <span class="tkit-icon-wrapper">
                    <i class="fas fa-school"></i>
                </span>
                <span>Mengenal TKIT Ar-Royyan</span>
            </h2>
            <div class="tkit-section-divider"></div>
        </div>
        
        <div class="tkit-about-content">
            <div class="tkit-about-image tkit-animate tkit-delay-1">
                <div class="tkit-image-frame">
                    <img src="{{ asset('storage/' . $tentang[0]->gambar) }}" alt="TKIT Ar-Royyan">  
                </div>
            </div>
            <div class="tkit-about-text tkit-animate tkit-delay-2">
                <p>{{ $tentang[0]->deskripsi }}</p>
                
                <div class="tkit-feature-list">
                    @foreach($tentang->whereNotIn('judul', ['Tentang Kami', 'Visi', 'Misi', 'Tujuan']) as $item)
                    <div class="tkit-feature-item">
                        <div class="tkit-feature-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="tkit-feature-text">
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
<section class="tkit-facilities-section" id="tkit-facilities">
    <div class="container">
        <div class="tkit-section-header tkit-animate">
            <span class="tkit-section-subtitle">Fasilitas</span>
            <h2 class="tkit-section-title">
                <span class="tkit-icon-wrapper">
                    <i class="fas fa-building"></i>
                </span>
                <span>Fasilitas Ramah Anak</span>
            </h2>
            <div class="tkit-section-divider"></div>
        </div>
        
        <div class="tkit-facilities-container">
            @foreach($fasilitas as $facility)
            <div class="tkit-facility-card tkit-animate tkit-delay-{{ $loop->iteration % 2 + 1 }}" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="tkit-facility-icon">
                    @if($facility->icon)
                        <i class="{{ $facility->icon }}"></i>
                    @else
                        <i class="fas fa-school"></i>
                    @endif
                </div>
                <div class="tkit-facility-content">
                    <h3>{{ $facility->nama }}</h3>
                    <p>{{ $facility->deskripsi }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Gallery Section -->
<section class="tkit-gallery-section" id="tkit-gallery">
    <div class="container">
        <div class="tkit-section-header tkit-animate">
            <span class="tkit-section-subtitle">Galeri</span>
            <h2 class="tkit-section-title">
                <span class="tkit-icon-wrapper">
                    <i class="fas fa-images"></i>
                </span>
                <span>TKIT Ar Royyan</span>
            </h2>
            <div class="tkit-section-divider"></div>
        </div>
        
        <div class="tkit-gallery-grid">
            @foreach($galeri as $item)
            <div class="tkit-gallery-item tkit-animate tkit-delay-1" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}">
                <div class="tkit-gallery-caption">
                    <h4>{{ $item->judul }}</h4>
                    <p>{{ $item->deskripsi }}</p>
                    <a href="{{ asset('storage/' . $item->gambar) }}" class="tkit-gallery-view" data-lightbox="tkit-gallery" data-title="{{ $item->judul }}">
                        <i class="fas fa-expand"></i>
                    </a>
                </div>
            </div>
            @endforeach
            
            @if($galeri->isEmpty())
                <p class="text-center">Belum ada galeri yang tersedia.</p>
            @endif
        </div>
        
        <div class="text-center mt-5 tkit-animate" data-aos="fade-up">
            <a href="/gallery" class="tkit-btn-secondary">
                <i class="fas fa-images"></i> Lihat Galeri Lengkap
            </a>
        </div>
    </div>
</section>

<!-- Map Section -->
<section class="tkit-map-section">
    <div class="container">
        <div class="tkit-section-header tkit-animate">
            <span class="tkit-section-subtitle">Lokasi</span>
            <h2 class="tkit-section-title">
                <span class="tkit-icon-wrapper">
                    <i class="fas fa-map-marker-alt"></i>
                </span>
                <span>TKIT Ar Royyan</span>
            </h2>
            <div class="tkit-section-divider"></div>
        </div>
        <div class="tkit-map-container tkit-animate" data-aos="fade-up">
            @if($location && $location->latitude && $location->longitude)
                <div id="tkit-map" style="height: 350px; width: 100%; border-radius: var(--card-radius); overflow: hidden;" 
                     data-lat="{{ $location->latitude }}" 
                     data-lng="{{ $location->longitude }}" 
                     data-address="{{ $location->address }}"></div>
            @else
                <p class="text-center text-gray-500">Lokasi TKIT Ar-Royyan belum tersedia.</p>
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
    .tkit-hero {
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

    .tkit-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.5));
        z-index: 0;
    }

    .tkit-hero-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .tkit-hero h1 {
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

    .tkit-hero-subtitle {
        font-weight: 300;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 40px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .tkit-hero-cta {
        margin-top: 60px;
    }

    .tkit-scroll-down-btn {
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
        animation: tkit-bounce 2s infinite;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
    }

    .tkit-scroll-down-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(5px);
    }

    @keyframes tkit-bounce {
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
    .tkit-section-header {
        text-align: center;
        margin-bottom: 70px;
        position: relative;
        padding-top: 30px;
    }

    .tkit-section-subtitle {
        display: block;
        font-size: 1rem;
        color: var(--secondary);
        font-weight: 600;
        margin-bottom: 8px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .tkit-section-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 20px;
        color: var(--primary-dark);
        font-size: 2.25rem;
        font-weight: 700;
    }

    .tkit-icon-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, var(--primary), var(--accent));
        border-radius: 50%;
        color: var(--white);
        font-size: 2rem;
        box-shadow: 0 8px 20px rgba(58, 181, 136, 0.3);
    }

    .tkit-section-divider {
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, var(--primary), var(--gold));
        margin: 0 auto 15px;
        border-radius: 2px;
    }

    /* Buttons */
    .tkit-btn-primary {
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
        box-shadow: 0 5px 15px rgba(58, 181, 136, 0.3);
        position: relative;
        overflow: hidden;
        z-index: 1;
        cursor: pointer;
    }

    .tkit-btn-primary:hover {
        color: var(--white);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(58, 181, 136, 0.4);
    }

    .tkit-btn-primary::before {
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

    .tkit-btn-primary:hover::before {
        opacity: 1;
    }

    .tkit-btn-secondary {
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

    .tkit-btn-secondary:hover {
        color: var(--white);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(58, 181, 136, 0.2);
    }

    .tkit-btn-secondary::before {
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

    .tkit-btn-secondary:hover::before {
        width: 100%;
    }

    /* About Section */
    .tkit-about-section {
        padding: var(--section-padding);
        background-color: var(--light);
        position: relative;
        overflow: hidden;
    }

    .tkit-about-content {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 40px;
    }

    .tkit-about-image {
        width: 100%;
        position: relative;
    }

    .tkit-image-frame {
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: var(--glass-shadow);
        transition: var(--transition);
        position: relative;
        background: var(--glass);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(10px);
    }

    .tkit-image-frame img {
        width: 100%;
        height: auto;
        display: block;
        transition: var(--transition);
    }

    .tkit-image-frame:hover img {
        transform: scale(1.05);
    }

    .tkit-about-text {
        width: 100%;
    }

    .tkit-about-text p {
        color: var(--gray);
        font-size: 1rem;
        line-height: 1.7;
        margin-bottom: 25px;
    }

    .tkit-feature-list {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .tkit-feature-item {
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

    .tkit-feature-item:hover {
        transform: translateX(5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .tkit-feature-icon {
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
        box-shadow: 0 5px 15px rgba(58, 181, 136, 0.3);
        transition: var(--transition);
    }

    .tkit-feature-item:hover .tkit-feature-icon {
        transform: rotate(15deg) scale(1.1);
        background: linear-gradient(135deg, var(--gold), var(--secondary));
    }

    .tkit-feature-text h4 {
        font-size: 1.1rem;
        color: var(--primary-dark);
        margin-bottom: 5px;
        transition: var(--transition);
    }

    .tkit-feature-item:hover .tkit-feature-text h4 {
        color: var(--secondary);
    }

    .tkit-feature-text p {
        margin: 0;
        font-size: 0.9rem;
        color: var(--gray);
    }

    /* Facilities Section */
    .tkit-facilities-section {
        padding: var(--section-padding);
        background: linear-gradient(to bottom, var(--white), var(--primary-light));
    }

    .tkit-facilities-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }

    .tkit-facility-card {
        background: var(--glass);
        border: 1px solid var(--glass-border);
        border-radius: var(--card-radius);
        padding: 20px;
        text-align: center;
        transition: var(--transition);
        box-shadow: var(--glass-shadow);
        backdrop-filter: blur(10px);
    }

    .tkit-facility-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .tkit-facility-icon {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 15px;
        transition: var(--transition);
    }

    .tkit-facility-card:hover .tkit-facility-icon {
        color: var(--gold);
        transform: scale(1.1);
    }

    .tkit-facility-content h3 {
        font-size: 1.3rem;
        color: var(--primary-dark);
        margin-bottom: 10px;
        transition: var(--transition);
    }

    .tkit-facility-card:hover .tkit-facility-content h3 {
        color: var(--secondary);
    }

    .tkit-facility-content p {
        font-size: 0.9rem;
        color: var(--gray);
    }

    /* Gallery Section */
    .tkit-gallery-section {
        padding: var(--section-padding);
        background-color: var(--light);
    }

    .tkit-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .tkit-gallery-item {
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

    .tkit-gallery-item::before {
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

    .tkit-gallery-item:hover {
        transform: scale(1.03);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    .tkit-gallery-item:hover::before {
        opacity: 1;
    }

    .tkit-gallery-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .tkit-gallery-item:hover img {
        transform: scale(1.1);
    }

    .tkit-gallery-caption {
        position: absolute;
        bottom: -100%;
        left: 0;
        width: 100%;
        padding: 15px;
        color: white;
        z-index: 2;
        transition: var(--transition);
    }

    .tkit-gallery-item:hover .tkit-gallery-caption {
        bottom: 0;
    }

    .tkit-gallery-caption h4 {
        font-size: 1.1rem;
        margin-bottom: 5px;
    }

    .tkit-gallery-caption p {
        font-size: 0.8rem;
        opacity: 0.9;
        margin-bottom: 8px;
    }

    .tkit-gallery-view {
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

    .tkit-gallery-view:hover {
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
    .tkit-map-section {
        padding-bottom: var(--section-padding);
    }

    .tkit-map-container {
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: var(--glass-shadow);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(10px);
    }

    /* Animations */
    @keyframes tkit-fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .tkit-animate {
        animation: tkit-fadeIn 1s ease forwards;
        opacity: 0;
    }

    .tkit-delay-1 { animation-delay: 0.2s; }
    .tkit-delay-2 { animation-delay: 0.4s; }
    .tkit-delay-3 { animation-delay: 0.6s; }

    /* Responsive Adjustments */
    @media (max-width: 1200px) {
        .container {
            max-width: 100%;
            padding: 0 40px;
        }

        .tkit-hero h1 {
            font-size: {{ $background ? $background->font_size : '3rem' }};
        }

        .tkit-hero-subtitle {
            font-size: {{ $background ? $background->font_size_subtitle : '1.3rem' }};
        }

        .tkit-gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        }
    }

    @media (max-width: 992px) {
        .tkit-hero {
            padding: 180px 0 120px;
        }

        .tkit-about-content {
            flex-direction: column;
            gap: 30px;
        }

        .tkit-gallery-item {
            height: 250px;
        }

        .tkit-map-container {
            height: 400px;
        }
    }

    @media (max-width: 768px) {
        .tkit-hero {
            padding: 150px 0 100px;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }

        .tkit-hero h1 {
            font-size: {{ $background ? ($background->font_size ? 'calc(' . $background->font_size . ' * 0.714)' : '2.5rem') : '2.5rem' }};
        }

        .tkit-hero-subtitle {
            font-size: {{ $background ? ($background->font_size_subtitle ? 'calc(' . $background->font_size_subtitle . ' * 0.867)' : '1.2rem') : '1.2rem' }};
        }

        .tkit-section-title {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .tkit-icon-wrapper {
            width: 70px;
            height: 70px;
            font-size: 1.8rem;
        }

        .tkit-gallery-grid {
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        }
    }

    @media (max-width: 576px) {
        .container {
            padding: 0 20px;
        }

        .tkit-hero {
            padding: 120px 0 80px;
        }

        .tkit-hero h1 {
            font-size: {{ $background ? ($background->font_size ? 'calc(' . $background->font_size . ' * 0.571)' : '2rem') : '2rem' }};
        }

        .tkit-hero-subtitle {
            font-size: {{ $background ? ($background->font_size_subtitle ? 'calc(' . $background->font_size_subtitle . ' * 0.667)' : '1rem') : '1rem' }};
        }

        .tkit-facility-card {
            padding: 15px;
        }

        .tkit-gallery-item {
            height: 200px;
        }

        .tkit-map-container {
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
    .tkit-hero, .tkit-about-section, .tkit-facilities-section, .tkit-gallery-section, .tkit-map-section {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }

    .tkit-hero img, .tkit-about-section img, .tkit-facilities-section img, .tkit-gallery-section img, .tkit-map-section img {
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
        if (document.getElementById('tkit-particles-js')) {
            particlesJS('tkit-particles-js', {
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
        const mapElement = document.getElementById('tkit-map');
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
                            stylers: [{ color: "#3AB588" }]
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
                    title: "TKIT Ar-Royyan",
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
                                <h3 style="font-size: 1.2rem; color: #3AB588; margin-bottom: 5px;">TKIT Ar-Royyan</h3>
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
        document.querySelector('.tkit-scroll-down-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('#tkit-about').scrollIntoView({
                behavior: 'smooth'
            });
        });

        // Intersection Observer for animations
        const animateElements = document.querySelectorAll('.tkit-animate');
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