@extends('layouts.app')

@section('content')
<!-- Modern Glassmorphism Header -->
<header class="gallery-detail-header">
    <div class="floating-element circle-1"></div>
    <div class="floating-element circle-2"></div>
    <div class="floating-element circle-3"></div>
    <div class="container">
        <div class="gallery-header-content">
            <h1 class="animate delay-1">{{ $gallery->judul }}</h1>
            <p class="animate delay-2">{{ $gallery->deskripsi }}</p>
            <div class="header-meta animate delay-3">
                <span class="badge bg-primary">{{ $gallery->kategori }}</span>
                <span class="badge bg-success">{{ $gallery->program->nama_program }}</span>
                <span class="date"><i class="far fa-calendar-alt me-1"></i> {{ date('d M Y', strtotime($gallery->tanggal_upload)) }}</span>
            </div>
        </div>
    </div>
</header>

<!-- Main Content -->
<main class="container" id="main-content">
    <!-- Featured Image Section -->
    @if($gallery->photos->count() > 0)
<section class="featured-image-section animate delay-1">
    <div class="arroyyan-gallery-card card h-100 border-0 shadow-sm overflow-hidden">
        <a href="{{ asset('storage/' . $gallery->photos[0]->gambar) }}" 
           class="arroyyan-card-link" 
           data-fslightbox="gallery-{{ $gallery->id_galeri }}"
           data-gallery-id="{{ $gallery->id_galeri }}">
            <div class="arroyyan-card-image-container">
                <img src="{{ asset('storage/' . $gallery->photos[0]->gambar) }}" 
                     class="card-img" 
                     alt="Featured Photo"
                     loading="lazy">
                <div class="arroyyan-image-overlay"></div>
                <div class="arroyyan-card-content">
                    <h3 class="arroyyan-card-title">Foto Utama</h3>
                    <div class="arroyyan-card-meta">
                        <span class="arroyyan-badge">{{ $gallery->kategori }}</span>
                        <span class="arroyyan-program-badge">{{ $gallery->program->nama_program }}</span>
                        <span class="arroyyan-photo-count-badge">
                            <i class="fas fa-images me-1"></i> {{ $gallery->photos->count() }} Foto
                        </span>
                        <small class="arroyyan-card-date">
                            <i class="far fa-calendar-alt me-1"></i> {{ date('d M Y', strtotime($gallery->tanggal_upload)) }}
                        </small>
                    </div>
                </div>
                <div class="arroyyan-card-actions">
                    <button class="arroyyan-action-btn arroyyan-like-btn" data-id="{{ $gallery->id_galeri }}" aria-label="Suka foto ini">
                        <i class="far fa-heart"></i>
                        <span class="arroyyan-count">0</span>
                    </button>
                    <button class="arroyyan-action-btn arroyyan-view-btn" aria-label="Jumlah dilihat">
                        <i class="far fa-eye"></i>
                        <span class="arroyyan-count">0</span>
                    </button>
                    <a href="{{ asset('storage/' . $gallery->photos[0]->gambar) }}" 
                       class="arroyyan-action-btn arroyyan-expand-btn" 
                       data-fslightbox="gallery-{{ $gallery->id_galeri }}"
                       aria-label="Perbesar gambar">
                        <i class="fas fa-expand"></i>
                    </a>
                </div>
            </div>
        </a>
    </div>
</section>
    @endif

    <!-- Gallery Grid Section -->
    @if($gallery->photos->count() > 1)
<section class="gallery-grid-section animate delay-2">
    <div class="section-header">
        <h2 class="section-title">
            <span class="icon-wrapper">
                <i class="fas fa-images"></i>
            </span>
            <span>Foto Lainnya</span>
        </h2>
        <p class="section-subtitle">Total {{ $gallery->photos->count() - 1 }} foto dalam album ini</p>
    </div>
    
    <div class="row g-4 arroyyan-gallery-view-grid">
        @foreach($gallery->photos->slice(1) as $photo)
        <div class="col-12 col-md-6 col-lg-4 arroyyan-gallery-item" 
             data-title="{{ strtolower($photo->gambar) }}"
             data-date="{{ strtotime($gallery->tanggal_upload) }}"
             data-category="{{ $gallery->kategori }} program-{{ $gallery->id_program }}"
             data-likes="0"
             data-views="0">
            <div class="arroyyan-gallery-card card h-100 border-0 shadow-sm overflow-hidden">
                <a href="{{ asset('storage/' . $photo->gambar) }}" 
                   class="arroyyan-card-link" 
                   data-fslightbox="gallery-{{ $gallery->id_galeri }}"
                   data-gallery-id="{{ $gallery->id_galeri }}">
                    <div class="arroyyan-card-image-container">
                        <img src="{{ asset('storage/' . $photo->gambar) }}" 
                             class="card-img" 
                             alt="Gallery Photo"
                             loading="lazy">
                        <div class="arroyyan-image-overlay"></div>
                        <div class="arroyyan-card-content">
                            <h3 class="arroyyan-card-title">Foto {{ $loop->iteration + 1 }}</h3>
                            <div class="arroyyan-card-meta">
                                <span class="arroyyan-badge">{{ $gallery->kategori }}</span>
                                <span class="arroyyan-program-badge">{{ $gallery->program->nama_program }}</span>
                            </div>
                        </div>
                        <div class="arroyyan-card-actions">
                            <button class="arroyyan-action-btn arroyyan-like-btn" data-id="{{ $gallery->id_galeri }}-{{ $loop->iteration }}" aria-label="Suka foto ini">
                                <i class="far fa-heart"></i>
                                <span class="arroyyan-count">0</span>
                            </button>
                            <button class="arroyyan-action-btn arroyyan-view-btn" aria-label="Jumlah dilihat">
                                <i class="far fa-eye"></i>
                                <span class="arroyyan-count">0</span>
                            </button>
                            <a href="{{ asset('storage/' . $photo->gambar) }}" 
                               class="arroyyan-action-btn arroyyan-expand-btn" 
                               data-fslightbox="gallery-{{ $gallery->id_galeri }}"
                               aria-label="Perbesar gambar">
                                <i class="fas fa-expand"></i>
                            </a>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif

    <!-- Back to Gallery Button -->
    <div class="text-center mt-5 animate delay-3">
        <a href="{{ route('gallery') }}" class="btn btn-back-to-gallery">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Galeri
        </a>
    </div>
</main>

@push('styles')
<style>
    @push('styles')
<style>
    :root {
        --arroyyan-primary: #27ae60;
        --arroyyan-secondary: #2ecc71;
        --arroyyan-dark: #219653;
        --arroyyan-light: #d5f5e3;
        --arroyyan-soft: #e8f8f5;
        --arroyyan-forest: #1e8449;
        --arroyyan-white: #ffffff;
        --arroyyan-light-gray: #f8f9fa;
        --arroyyan-medium-gray: #e9ecef;
        --arroyyan-dark-gray: #495057;
        --arroyyan-black: #212529;
        --section-padding: 100px 0;
        --border-radius: 16px;
        --card-radius: 24px;
        --transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Gallery Detail Header */
    .gallery-detail-header {
        position: relative;
        padding: 180px 0 120px;
        text-align: center;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(58, 181, 136, 0.35), rgba(45, 142, 93, 0.25)),
                    url('{{ asset("images/gallery-bg.jpg") }}') center/cover no-repeat;
        color: var(--arroyyan-white);
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
        margin-bottom: 60px;
    }

    .gallery-header-content {
        position: relative;
        z-index: 2;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .gallery-detail-header h1 {
        font-size: 3rem;
        font-weight: 800;
        margin-bottom: 24px;
        line-height: 1.2;
        background: linear-gradient(to right, var(--arroyyan-white), var(--arroyyan-secondary));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
        text-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .gallery-detail-header p {
        font-size: 1.3rem;
        font-weight: 300;
        line-height: 1.6;
        opacity: 0.95;
        margin-bottom: 30px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    .header-meta {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
    }

    .header-meta .badge {
        font-size: 0.9rem;
        padding: 8px 16px;
        border-radius: 50px;
        font-weight: 600;
        background: var(--arroyyan-primary);
        color: var(--arroyyan-white);
    }

    .header-meta .date {
        font-size: 0.95rem;
        opacity: 0.9;
        display: flex;
        align-items: center;
    }

    /* Featured Image and Gallery Grid */
    .featured-image-section, .gallery-grid-section {
        margin-bottom: 80px;
    }

    .section-header {
        text-align: center;
        margin-bottom: 40px;
    }

    .section-title {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        font-size: 2rem;
        color: var(--arroyyan-dark);
        margin-bottom: 10px;
    }

    .icon-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--arroyyan-primary), var(--arroyyan-secondary));
        border-radius: 50%;
        color: var(--arroyyan-white);
        font-size: 1.5rem;
        box-shadow: 0 5px 15px rgba(26, 140, 75, 0.3);
    }

    .section-subtitle {
        font-size: 1rem;
        color: var(--arroyyan-dark-gray);
    }

    /* Gallery Card Styles */
    .arroyyan-gallery-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 12px !important;
        overflow: hidden;
        background: var(--arroyyan-white);
    }

    .arroyyan-gallery-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }

    .arroyyan-card-image-container {
        position: relative;
        height: 500px; /* Adjust height for featured image */
    }

    .arroyyan-gallery-view-grid .arroyyan-card-image-container {
        height: 250px; /* Adjust height for grid items */
    }

    .arroyyan-gallery-card .card-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .arroyyan-gallery-card:hover .card-img {
        transform: scale(1.05);
    }

    .arroyyan-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to top, rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.1));
    }

    .arroyyan-card-content {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        padding: 20px;
        color: var(--arroyyan-white);
        z-index: 2;
    }

    .arroyyan-card-title {
        font-size: 1.2rem;
        font-weight: 600;
        margin-bottom: 8px;
        text-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    .arroyyan-card-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
    }

    .arroyyan-badge {
        font-size: 0.7rem;
        font-weight: 500;
        padding: 4px 8px;
        border-radius: 4px;
        background-color: rgba(39, 174, 96, 0.9);
        color: var(--arroyyan-white);
    }

    .arroyyan-program-badge,
    .arroyyan-photo-count-badge {
        font-size: 0.7rem;
        font-weight: 500;
        padding: 4px 8px;
        border-radius: 4px;
        background-color: rgba(255, 255, 255, 0.2);
        color: var(--arroyyan-white);
    }

    .arroyyan-card-date {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.8rem;
    }

    .arroyyan-card-actions {
        position: absolute;
        top: 15px;
        left: 15px;
        display: flex;
        gap: 8px;
        opacity: 0;
        transform: translateY(-10px);
        transition: all 0.3s ease;
        z-index: 2;
    }

    .arroyyan-gallery-card:hover .arroyyan-card-actions {
        opacity: 1;
        transform: translateY(0);
    }

    .arroyyan-action-btn {
        display: flex;
        align-items: center;
        gap: 4px;
        padding: 6px 10px;
        background: rgba(255, 255, 255, 0.9);
        border: none;
        border-radius: 20px;
        color: var(--arroyyan-dark-gray);
        font-size: 0.8rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .arroyyan-action-btn:hover {
        background: var(--arroyyan-white);
        color: var(--arroyyan-primary);
    }

    .arroyyan-action-btn .arroyyan-count {
        font-size: 0.75rem;
        font-weight: 500;
    }

    .arroyyan-like-btn.active {
        color: #e74c3c;
    }

    /* Gallery Grid */
    .arroyyan-gallery-view-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
    }

    /* Back Button */
    .btn-back-to-gallery {
        display: inline-flex;
        align-items: center;
        padding: 12px 30px;
        background: var(--arroyyan-primary);
        color: var(--arroyyan-white);
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        border: none;
    }

    .btn-back-to-gallery:hover {
        background: var(--arroyyan-dark);
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(26, 140, 75, 0.3);
    }

    /* Floating Elements and Animations */
    .floating-element {
        position: absolute;
        border-radius: 50%;
        opacity: 0.1;
        z-index: 1;
        animation: float 12s ease-in-out infinite;
    }

    .circle-1 {
        width: 400px;
        height: 400px;
        background: var(--arroyyan-secondary);
        top: -200px;
        right: -200px;
        animation-delay: 0s;
    }

    .circle-2 {
        width: 300px;
        height: 300px;
        background: var(--arroyyan-white);
        bottom: -150px;
        left: -150px;
        animation-delay: 2s;
    }

    .circle-3 {
        width: 200px;
        height: 200px;
        background: var(--arroyyan-primary);
        top: 50%;
        left: 10%;
        animation-delay: 4s;
    }

    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .animate {
        animation: fadeIn 1s ease forwards;
        opacity: 0;
    }

    .delay-1 { animation-delay: 0.2s; }
    .delay-2 { animation-delay: 0.4s; }
    .delay-3 { animation-delay: 0.6s; }

    /* Responsive Styles */
    @media (max-width: 992px) {
        .gallery-detail-header {
            padding: 150px 0 100px;
        }
        
        .gallery-detail-header h1 {
            font-size: 2.5rem;
        }
        
        .arroyyan-card-image-container {
            height: 400px; /* Adjust for featured image */
        }
        
        .arroyyan-gallery-view-grid .arroyyan-card-image-container {
            height: 250px;
        }
    }

    @media (max-width: 768px) {
        .gallery-detail-header {
            padding: 120px 0 80px;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }
        
        .gallery-detail-header h1 {
            font-size: 2rem;
        }
        
        .gallery-detail-header p {
            font-size: 1.1rem;
        }
        
        .arroyyan-card-image-container {
            height: 300px;
        }
        
        .arroyyan-gallery-view-grid .arroyyan-card-image-container {
            height: 200px;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .icon-wrapper {
            width: 50px;
            height: 50px;
            font-size: 1.3rem;
        }
    }

    @media (max-width: 576px) {
        .gallery-detail-header {
            padding: 100px 0 60px;
        }
        
        .header-meta {
            flex-direction: column;
            gap: 10px;
        }
        
        .arroyyan-card-image-container {
            height: 250px;
        }
        
        .arroyyan-gallery-view-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/fslightbox/3.3.1/index.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize lightbox for gallery
        if (typeof FsLightbox !== 'undefined') {
            const lightbox = new FsLightbox();
            lightbox.props.sources = [
                @foreach($gallery->photos as $photo)
                    "{{ asset('storage/' . $photo->gambar) }}",
                @endforeach
            ];
            lightbox.props.type = 'image';
        }

        // Intersection Observer for animations
        const animateElements = document.querySelectorAll('.animate');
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

        // Handle like button
        document.querySelectorAll('.arroyyan-like-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                this.classList.toggle('active');
                const countSpan = this.querySelector('.arroyyan-count');
                let count = parseInt(countSpan.textContent);
                countSpan.textContent = this.classList.contains('active') ? count + 1 : count - 1;
            });
        });

        // Handle view button (increment view count on click)
        document.querySelectorAll('.arroyyan-view-btn').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const countSpan = this.querySelector('.arroyyan-count');
                countSpan.textContent = parseInt(countSpan.textContent) + 1;
            });
        });

        // Handle card clicks
        document.querySelectorAll('.arroyyan-card-link').forEach(link => {
            link.addEventListener('click', function(e) {
                // If it's an external link or detail page, let it navigate
                if (this.getAttribute('href').includes('detail_aktivitas') || this.getAttribute('target') === '_blank') {
                    return true;
                }

                // Otherwise, prevent default and let fslightbox handle it
                e.preventDefault();
                const galleryId = this.dataset.galleryId;
                fsLightboxInstances[`gallery-${galleryId}`].open(0);
            });
        });
    });
</script>
@endpush
@endsection