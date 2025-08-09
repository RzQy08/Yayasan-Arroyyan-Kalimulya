@extends('layouts.app')

@section('content')
<!-- Floating Particles Background -->
<div class="structure-particles-container">
    <div id="structure-particles-js"></div>
</div>

<!-- Hero Section -->
<section class="structure-hero">
    <div class="structure-hero-overlay"></div>
    <div class="container">
        <div class="structure-hero-content structure-animate structure-delay-1">
            @if($background && $background->title)
                <h1 style="font-size: {{ $background->font_size }}px">{{ $background->title }}</h1>
            @else
                <h1>Struktur Organisasi</h1>
            @endif
            @if($background && $background->subtitle)
                <p class="structure-hero-subtitle" style="font-size: {{ $background->font_size_subtitle }}px">{{ $background->subtitle }}</p>
            @else
                <p class="structure-hero-subtitle">Struktur organisasi yang solid untuk mendukung visi dan misi yayasan</p>
            @endif
            <div class="structure-hero-cta structure-animate structure-delay-2">
                <a href="#structure-main-content" class="structure-scroll-down-btn">
                    <i class="fas fa-chevron-down"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="structure-section" id="structure-main-content">
    <div class="container">
        <div class="structure-section-header structure-animate">
            <h2 class="structure-section-title">
                <span class="structure-icon-wrapper">
                    <i class="fas fa-sitemap"></i>
                </span>
                <span>Struktur Yayasan Ar-Royyan</span>
            </h2>
            <p class="structure-section-description">Mendukung pendidikan dan dakwah melalui kepemimpinan yang terorganisir</p>
        </div>

        <div class="structure-container">
            @forelse($structures as $item)
                @if($item->card_type === 'wide')
                    <!-- Wide Card (Full width) -->
                    <div class="structure-card structure-wide-card structure-animate structure-delay-{{ $loop->iteration % 2 + 1 }}" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 150 }}">
                        <div class="structure-card-decoration"></div>
                        @if($item->badge_label)
                            <div class="structure-card-badge {{ $item->badge_color }}">{{ $item->badge_label }}</div>
                        @endif
                        <div class="structure-card-overlay"></div>
                        <div class="structure-card-content">
                            <div class="structure-card-image-container">
                                @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->name }}" class="structure-card-image">
                                    <div class="structure-image-overlay"></div>
                                @else
                                    <div class="structure-icon-placeholder">
                                        <i class="fas {{ in_array($item->position, ['Pengawas', 'Ketua', 'Pimpinan']) ? 'fa-user-tie' : 'fa-user' }}"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="structure-card-text">
                                <h3 class="structure-position-animate">{{ $item->position }}</h3>
                                <h4>{{ $item->name }}</h4>
                                <p>{{ $item->description }}</p>
                                @if($item->signature_text)
                                    <div class="structure-signature">
                                        <i class="fas fa-signature"></i>
                                        <span>{{ $item->signature_text }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="structure-empty-state structure-animate" data-aos="fade-up">
                    <div class="structure-empty-content structure-glass-card">
                        <i class="fas fa-users-slash"></i>
                        <h3>Belum ada data struktur organisasi</h3>
                        <p>Data pengurus akan ditampilkan di sini</p>
                    </div>
                </div>
            @endforelse

            <!-- Regular Cards Grid -->
            <div class="structure-grid">
                @forelse($structures as $item)
                    @if($item->card_type !== 'wide')
                        <div class="structure-card structure-animate structure-delay-{{ $loop->iteration % 2 + 1 }}" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 150 }}">
                            <div class="structure-card-decoration"></div>
                            @if($item->badge_label)
                                <div class="structure-card-badge {{ $item->badge_color }}">{{ $item->badge_label }}</div>
                            @endif
                            <div class="structure-card-overlay"></div>
                            <div class="structure-card-content">
                                <div class="structure-card-image-container">
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->name }}" class="structure-card-image">
                                        <div class="structure-image-overlay"></div>
                                    @else
                                        <div class="structure-icon-placeholder">
                                            <i class="fas {{ in_array($item->position, ['Pengawas', 'Ketua', 'Pimpinan']) ? 'fa-user-tie' : 'fa-user' }}"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="structure-card-text">
                                    <h3 class="structure-position-animate">{{ $item->position }}</h3>
                                    <h4>{{ $item->name }}</h4>
                                    <p>{{ $item->description }}</p>
                                    @if($item->signature_text)
                                        <div class="structure-signature">
                                            <i class="fas fa-signature"></i>
                                            <span>{{ $item->signature_text }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <!-- Empty state handled above -->
                @endforelse
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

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
        --light-gray: #f5f7fa;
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

    /* Hero Section */
    .structure-hero {
        position: relative;
        padding: 200px 0 150px;
        text-align: center;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(58, 181, 136, 0.35), rgba(45, 142, 93, 0.25)),
                    url('{{ $background ? asset("storage/" . $background->image_path) : "https://via.placeholder.com/1920x1080/0d6e3c/094a29?text=Struktur+Hero" }}') center/cover no-repeat;
        color: var(--white);
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        margin-bottom: 60px;
    }

    .structure-hero-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(27, 94, 32, 0.45);
        z-index: 0;
    }

    .structure-hero-content {
        position: relative;
        z-index: 1;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .structure-hero h1 {
        font-family: 'Montserrat', sans-serif;
        font-size: 3.5rem;
        font-weight: 800;
        margin-bottom: 24px;
        line-height: 1.2;
        background: linear-gradient(to right, var(--white), var(--gold));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .structure-hero-subtitle {
        font-size: 1.5rem;
        font-weight: 300;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 40px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .structure-hero-cta {
        margin-top: 60px;
    }

    .structure-scroll-down-btn {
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
        animation: structure-bounce 2s infinite;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
    }

    .structure-scroll-down-btn:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(5px);
    }

    @keyframes structure-bounce {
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
    .structure-section-header {
        text-align: center;
        margin-bottom: 70px;
        position: relative;
        padding-top: 30px;
    }

    .structure-section-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 20px;
        margin-bottom: 20px;
        color: var(--primary-dark);
        font-size: 2.25rem;
        font-weight: 700;
    }

    .structure-icon-wrapper {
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

    .structure-section-description {
        font-size: 1.1rem;
        color: var(--gray);
        max-width: 700px;
        margin: 0 auto;
        line-height: 1.7;
    }

    /* Structure Section */
    .structure-section {
        padding: var(--section-padding);
        background-color: var(--light);
        position: relative;
        overflow: hidden;
    }

    .structure-container {
        display: flex;
        flex-direction: column;
        gap: 40px;
    }

    .structure-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 30px;
    }

    .structure-card {
        background: var(--glass);
        border-radius: var(--card-radius);
        overflow: hidden;
        box-shadow: var(--glass-shadow);
        transition: var(--transition);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(10px);
        position: relative;
        padding: 30px;
    }

    .structure-wide-card {
        display: flex;
        align-items: center;
        gap: 40px;
        padding: 40px;
    }

    .structure-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .structure-card-decoration {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 8px;
        background: linear-gradient(to right, var(--primary), var(--gold));
    }

    .structure-card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 8px 16px;
        font-size: 0.9rem;
        font-weight: 600;
        border-radius: 20px;
        background: var(--secondary);
        color: var(--white);
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
        z-index: 2;
        transition: var(--transition);
    }

    .structure-card-badge.primary {
        background: var(--primary);
    }

    .structure-card-badge.accent {
        background: var(--accent);
    }

    .structure-card-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0));
        z-index: 1;
        transition: var(--transition);
    }

    .structure-card:hover .structure-card-overlay {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.2), rgba(255, 255, 255, 0));
    }

    .structure-card-content {
        position: relative;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 20px;
    }

    .structure-wide-card .structure-card-content {
        flex-direction: row;
        text-align: left;
        align-items: center;
    }

    .structure-card-image-container {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        overflow: hidden;
        position: relative;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        flex-shrink: 0;
    }

    .structure-wide-card .structure-card-image-container {
        width: 200px;
        height: 200px;
    }

    .structure-card-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .structure-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(13, 110, 60, 0.3);
        border-radius: 50%;
        z-index: 1;
        transition: var(--transition);
    }

    .structure-card-image-container:hover .structure-image-overlay {
        opacity: 1;
    }

    .structure-card-image-container:hover .structure-card-image {
        transform: scale(1.05);
    }

    .structure-icon-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--white);
        font-size: 2.5rem;
        box-shadow: 0 4px 12px rgba(13, 110, 60, 0.2);
        transition: var(--transition);
    }

    .structure-card:hover .structure-icon-placeholder {
        background: linear-gradient(135deg, var(--gold), var(--secondary));
        transform: scale(1.05);
    }

    .structure-card-text {
        flex: 1;
    }

    .structure-card-text h3 {
        font-size: 1.5rem;
        color: var(--primary-dark);
        font-weight: 700;
        margin-bottom: 8px;
    }

    .structure-card-text h4 {
        font-size: 1.3rem;
        color: var(--accent);
        margin-bottom: 12px;
        font-weight: 600;
    }

    .structure-card-text p {
        font-size: 1rem;
        color: var(--gray);
        line-height: 1.7;
    }

    .structure-card:hover .structure-card-text h3 {
        color: var(--secondary);
    }

    .structure-signature {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid rgba(0, 0, 0, 0.08);
    }

    .structure-wide-card .structure-signature {
        justify-content: flex-start;
    }

    .structure-signature i {
        color: var(--primary-dark);
        font-size: 1.1rem;
    }

    .structure-signature span {
        font-size: 0.95rem;
        color: var(--gray);
        font-style: italic;
    }

    .structure-empty-state {
        text-align: center;
        padding: 50px;
    }

    .structure-empty-content {
        padding: 40px;
    }

    .structure-empty-content i {
        font-size: 3.5rem;
        color: var(--gray);
        margin-bottom: 20px;
        opacity: 0.7;
    }

    .structure-empty-content h3 {
        font-size: 1.5rem;
        color: var(--primary-dark);
        margin-bottom: 12px;
    }

    .structure-empty-content p {
        font-size: 1.05rem;
        color: var(--gray);
        opacity: 0.8;
    }

    /* Glass Card */
    .structure-glass-card {
        background: var(--glass);
        border-radius: var(--border-radius);
        box-shadow: var(--glass-shadow);
        border: 1px solid var(--glass-border);
        backdrop-filter: blur(10px);
        transition: var(--transition);
    }

    .structure-glass-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }

    /* Particles Background */
    .structure-particles-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: -3;
        pointer-events: none;
    }

    /* Animations */
    @keyframes structure-float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }

    @keyframes structure-fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .structure-animate {
        animation: structure-fadeIn 1s ease forwards;
        opacity: 0;
    }

    .structure-position-animate {
        animation: structure-fadeIn 0.8s ease forwards;
        opacity: 0;
        transition: color 0.4s ease;
    }

    .structure-delay-1 { animation-delay: 0.2s; }
    .structure-delay-2 { animation-delay: 0.4s; }
    .structure-delay-3 { animation-delay: 0.6s; }

    /* Remove animation from images */
    .structure-card-image {
        animation: none !important;
    }

    /* Responsive Adjustments */
    @media (max-width: 1200px) {
        .container {
            max-width: 100%;
            padding: 0 40px;
        }

        .structure-hero h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.85);
        }

        .structure-hero-subtitle {
            font-size: calc({{ $background->font_size_subtitle ?? 24 }}px * 0.85);
        }

        .structure-wide-card {
            gap: 30px;
        }

        .structure-wide-card .structure-card-image-container {
            width: 180px;
            height: 180px;
        }
    }

    @media (max-width: 992px) {
        .structure-hero {
            padding: 180px 0 120px;
        }

        .structure-card {
            padding: 25px;
        }

        .structure-wide-card {
            flex-direction: column;
            text-align: center;
        }

        .structure-wide-card .structure-card-content {
            flex-direction: column;
            text-align: center;
        }

        .structure-wide-card .structure-card-image-container {
            margin-bottom: 20px;
        }
    }

    @media (max-width: 768px) {
        .structure-hero {
            padding: 150px 0 100px;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }

        .structure-hero h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.65);
        }

        . Tap to modify the artifact
        .structure-hero-subtitle {
            font-size: calc({{ $background->font_size_subtitle ?? 24 }}px * 0.75);
        }

        .structure-card {
            padding: 20px;
        }

        .structure-section-title {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }

        .structure-icon-wrapper {
            width: 70px;
            height: 70px;
            font-size: 1.8rem;
        }
    }

    @media (max-width: 576px) {
        .container {
            padding: 0 20px;
        }

        .structure-hero {
            padding: 120px 0 80px;
        }

        .structure-hero h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.5);
        }

        .structure-hero-subtitle {
            font-size: calc({{ $background->font_size_subtitle ?? 24 }}px * 0.65);
        }

        .structure-card {
            padding: 15px;
        }

        .structure-card-image-container {
            width: 120px;
            height: 120px;
        }

        .structure-wide-card .structure-card-image-container {
            width: 150px;
            height: 150px;
        }

        .structure-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Utility Classes */
    .text-center {
        text-align: center;
    }

    .mt-4 {
        margin-top: 1.5rem;
    }

    /* Prevent content copying */
    .structure-hero, .structure-section {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }

    .structure-hero img, .structure-section img {
        pointer-events: none;
        -webkit-user-drag: none;
        user-drag: none;
    }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/particles.js@2.0.0/particles.min.js"></script>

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
        if (document.getElementById('structure-particles-js')) {
            particlesJS('structure-particles-js', {
                "particles": {
                    "number": {
                        "value": 60,
                        "density": {
                            "enable": true,
                            "value_area": 1200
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
                        "value": 0.2,
                        "random": true,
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
                        "distance": 180,
                        "color": "#ffffff",
                        "opacity": 0.1,
                        "width": 1
                    },
                    "move": {
                        "enable": true,
                        "speed": 1.2,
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
                            "distance": 150,
                            "line_linked": {
                                "opacity": 0.3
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
        document.querySelector('.structure-scroll-down-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('#structure-main-content').scrollIntoView({
                behavior: 'smooth'
            });
        });

        // Intersection Observer for animations
        const animateElements = document.querySelectorAll('.structure-animate');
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