@extends('layouts.app')

@section('content')
<!-- Modern Glassmorphism Header -->
<header class="about-page-header">
    <div class="about-floating-element about-circle-1"></div>
    <div class="about-floating-element about-circle-2"></div>
    <div class="about-floating-element about-circle-3"></div>
    <div class="container">
        <div class="about-header-content">
            @if($background && $background->title)
                <h1 class="about-animate about-delay-1" style="font-size: {{ $background->font_size }}px">{{ $background->title }}</h1>
            @else
                <h1 class="about-animate about-delay-1">{{ $profil->nama_yayasan ?? 'Yayasan Ar-Royyan Kalimulya' }}</h1>
            @endif
            @if($background && $background->subtitle)
                <p class="about-animate about-delay-2" style="font-size: {{ $background->font_size_subtitle }}px">{{ $background->subtitle }}</p>
            @else
                <p class="about-animate about-delay-2">{{ $profil->slogan ?? 'Membentuk masyarakat madani yang beriman, bertaqwa dan berakhlak mulia melalui pendidikan Islami' }}</p>
            @endif
            <div class="about-header-cta about-animate about-delay-3">
                <a href="#about-main-content" class="about-scroll-down-btn">
                    <i class="fas fa-chevron-down"></i>
                </a>
            </div>
        </div>
    </div>
</header>

<!-- Main Content -->
<main class="container" id="about-main-content">
    <div class="about-content">
        <!-- About Foundation Card -->
        <div class="about-page-card about-animate about-delay-1">
            <div class="about-card-decoration"></div>
            <h2 class="about-section-title">
                <span class="about-icon-wrapper">
                    <i class="fas fa-info-circle"></i>
                </span>
                <span>Tentang Yayasan</span>
            </h2>
            <div class="about-card-content">
                <p>{{ $profil->deskripsi ?? 'Berdirinya Yayasan AR-ROYYAN memiliki tujuan besar dalam dunia Pendidikan. Kami berharap dengan semboyan untuk lebih amanah, jujur dan profesional dapat terwujud. Juga apa yang kami cita-citakan untuk mencerdaskan bangsa ini dapat tercapai.' }}</p>
                
                @if($pengurus->isNotEmpty())
                <div class="about-profile-box about-glass-card">
                    @php $ketua = $pengurus->firstWhere('jabatan', 'like', '%Ketua%') ?? $pengurus->first() @endphp
                    <div class="about-profile-image-container">
                        <img src="{{ asset('storage/' . $ketua->foto) }}" alt="{{ $ketua->jabatan }}" class="about-profile-image about-floating" onerror="this.src='{{ asset('images/default-profile.jpg') }}'">
                        <div class="about-image-overlay"></div>
                    </div>
                    <div class="about-profile-info">
                        <div class="about-profile-title">{{ $ketua->jabatan }}</div>
                        <h3>{{ $ketua->nama }}</h3>
                        @if($ketua->kutipan)
                        <blockquote>"{{ $ketua->kutipan }}"</blockquote>
                        @endif
                    </div>
                </div>
                @endif
                
                <h3 class="about-section-subtitle">Profil Yayasan</h3>
                <div class="about-profile-grid">
                    <div class="about-profile-item">
                        <i class="fas fa-landmark"></i>
                        <div>
                            <h4>Nama Yayasan</h4>
                            <p>{{ $profil->nama_yayasan ?? 'Yayasan Ar-Royyan' }}</p>
                        </div>
                    </div>
                    <div class="about-profile-item">
                        <i class="fas fa-file-contract"></i>
                        <div>
                            <h4>Akte Notaris</h4>
                            <p>{{ $profil->akte_notaris ?? 'Arsin Effendy S.H. No: 59 22 Juli 2019' }}</p>
                        </div>
                    </div>
                    <div class="about-profile-item">
                        <i class="fas fa-stamp"></i>
                        <div>
                            <h4>SK MenHukHam</h4>
                            <p>{{ $profil->sk_menhukham ?? 'AHU-0013409.AH.01.12.Tahun 2019' }}</p>
                        </div>
                    </div>
                    <div class="about-profile-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p>{{ $profil->email ?? 'yayasanarroyyankalimulya.com' }}</p>
                        </div>
                    </div>
                    <div class="about-profile-item">
                        <i class="fas fa-map-marked-alt"></i>
                        <div>
                            <h4>Lingkungan</h4>
                            <p>{{ $profil->lingkungan ?? 'Baik dan Kondusif' }}</p>
                        </div>
                    </div>
                    @if($profil && $profil->telepon)
                    <div class="about-profile-item">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <h4>Telepon</h4>
                            <p>{{ $profil->telepon }}</p>
                        </div>
                    </div>
                    @endif
                    @if($profil && $profil->alamat)
                    <div class="about-profile-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Alamat</h4>
                            <p>{{ $profil->alamat }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- History Card -->
        @if($sejarah->isNotEmpty())
        <div class="about-page-card about-animate about-delay-2">
            <div class="about-card-decoration"></div>
            <h2 class="about-section-title">
                <span class="about-icon-wrapper">
                    <i class="fas fa-history"></i>
                </span>
                <span>Sejarah Singkat</span>
            </h2>
            <div class="about-card-content">
                <div class="about-timeline">
                    @foreach($sejarah as $item)
                    <div class="about-timeline-item">
                        <div class="about-timeline-marker">
                            <div class="about-marker-dot"></div>
                            <div class="about-marker-line"></div>
                        </div>
                        <div class="about-timeline-content about-glass-card">
                            <div class="about-timeline-date">
                                <i class="fas fa-calendar-alt"></i>
                                <span>{{ $item->tanggal->format('d F Y') }}</span>
                            </div>
                            <h4>{{ $item->judul }}</h4>
                            <p>{{ $item->deskripsi }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center mt-4" id="about-load-more-container">
                    <button id="about-load-more-sejarah" class="btn about-btn-load-more">
                        <span>Muat Lebih Banyak</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                </div>
            </div>
        </div>
        @endif
        
        <!-- Vision & Mission Card -->
        <div class="about-page-card about-animate about-delay-2">
            <div class="about-card-decoration"></div>
            <h2 class="about-section-title">
                <span class="about-icon-wrapper">
                    <i class="fas fa-bullseye"></i>
                </span>
                <span>Visi & Misi</span>
            </h2>
            <div class="about-card-content">
                <div class="about-vision-mission-grid">
                    <div class="about-vision-box about-glass-card">
                        <h3 class="about-section-subtitle">Visi</h3>
                        <p>{{ $profil->visi ?? 'Menjadikan Lembaga dakwah dan Pendidikan islam yang unggul dalam membentuk masyarakat yang madani, beriman, bertaqwa dan berkhlaq mulia serta menuju kemajuan umat dan bangsa.' }}</p>
                    </div>
                    
                    @if($misi->isNotEmpty())
                    <div class="about-mission-box">
                        <h3 class="about-section-subtitle">Misi</h3>
                        <div class="about-mission-grid">
                            @foreach($misi as $item)
                            <div class="about-mission-item about-glass-card">
                                <div class="about-mission-icon">
                                    <i class="{{ $item->icon }}"></i>
                                </div>
                                <h4>{{ $item->judul }}</h4>
                                <p>{{ $item->deskripsi }}</p>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Goals & Strategy Card -->
        <div class="about-page-card about-animate about-delay-3">
            <div class="about-card-decoration"></div>
            <h2 class="about-section-title">
                <span class="about-icon-wrapper">
                    <i class="fas fa-tasks"></i>
                </span>
                <span>Tujuan & Strategi</span>
            </h2>
            <div class="about-card-content">
                <div class="about-goals-strategy-grid">
                    @if($tujuan->isNotEmpty())
                    <div class="about-goals-box about-glass-card">
                        <h3 class="about-section-subtitle">Tujuan</h3>
                        <ul class="about-styled-list">
                            @foreach($tujuan as $item)
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>{{ $item->deskripsi }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                    
                    @if($strategi->isNotEmpty())
                    <div class="about-strategy-box about-glass-card">
                        <h3 class="about-section-subtitle">Strategi</h3>
                        <ul class="about-styled-list">
                            @foreach($strategi as $item)
                            <li>
                                <i class="fas fa-chess-knight"></i>
                                <span>{{ $item->deskripsi }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Pendiri Yayasan -->
        @if($pendiri->isNotEmpty())
        <div class="about-page-card about-animate about-delay-3">
            <div class="about-card-decoration"></div>
            <h2 class="about-section-title">
                <span class="about-icon-wrapper">
                    <i class="fas fa-user-tie"></i>
                </span>
                <span>Pendiri Yayasan</span>
            </h2>
            <div class="about-card-content">
                <div class="about-founders-container">
                    @php $pendiriUtama = $pendiri->first() @endphp
                    <div class="about-main-founder about-glass-card">
                        @if($pendiriUtama->foto)
                        <div class="about-founder-image-container">
                            <img src="{{ asset('storage/' . $pendiriUtama->foto) }}" alt="{{ $pendiriUtama->nama }}" class="about-founder-image" onerror="this.src='{{ asset('images/default-profile.jpg') }}'">
                            <div class="about-image-overlay"></div>
                        </div>
                        @endif
                        <div class="about-founder-info">
                            <div class="about-founder-role">{{ $pendiriUtama->peran }}</div>
                            <h3>{{ $pendiriUtama->nama }}</h3>
                            @if($pendiriUtama->deskripsi)
                            <p>{{ $pendiriUtama->deskripsi }}</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($pendiri->count() > 1)
                    <div class="about-other-founders">
                        <h3 class="about-section-subtitle">Anggota Pendiri</h3>
                        <div class="about-founders-grid">
                            @foreach($pendiri->skip(1) as $item)
                            <div class="about-founder-card about-glass-card">
                                @if($item->foto)
                                <div class="about-founder-thumbnail">
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}" onerror="this.src='{{ asset('images/default-profile.jpg') }}'">
                                </div>
                                @endif
                                <div class="about-founder-details">
                                    <h4>{{ $item->nama }}</h4>
                                    <p class="about-role">{{ $item->peran }}</p>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @endif
        
        <!-- Pencapaian Yayasan -->
        @if($pencapaian->isNotEmpty())
        <div class="about-page-card about-animate about-delay-4">
            <div class="about-card-decoration"></div>
            <h2 class="about-section-title">
                <span class="about-icon-wrapper">
                    <i class="fas fa-trophy"></i>
                </span>
                <span>Pencapaian</span>
            </h2>
            <div class="about-card-content">
                <div class="about-achievements-grid">
                    @foreach($pencapaian as $item)
                    <div class="about-achievement-card about-glass-card">
                        <div class="about-achievement-icon">
                            @if($item->icon)
                            <i class="{{ $item->icon }}"></i>
                            @else
                            <i class="fas fa-award"></i>
                            @endif
                        </div>
                        <div class="about-achievement-content">
                            <h4>{{ $item->judul }}</h4>
                            <div class="about-achievement-meta">
                                <span class="about-year">{{ $item->tahun }}</span>
                            </div>
                            <p>{{ $item->deskripsi }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
        
        <!-- Dokumentasi Kegiatan -->
        @if($dokumentasi->isNotEmpty())
        <div class="about-page-card about-animate about-delay-4">
            <div class="about-card-decoration"></div>
            <h2 class="about-section-title">
                <span class="about-icon-wrapper">
                    <i class="fas fa-images"></i>
                </span>
                <span>Dokumentasi Kegiatan</span>
            </h2>
            <div class="about-card-content">
                <div class="about-gallery-grid">
                    @foreach($dokumentasi as $item)
                    <div class="about-gallery-item about-glass-card">
                        <div class="about-gallery-image-container">
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->judul }}" onerror="this.src='{{ asset('images/default-image.jpg') }}'">
                            <div class="about-image-overlay">
                                <i class="fas fa-search-plus"></i>
                            </div>
                        </div>
                        <div class="about-gallery-info">
                            <h5>{{ $item->judul }}</h5>
                            <p class="about-gallery-date">{{ $item->tanggal->format('d F Y') }}</p>
                            @if($item->deskripsi)
                            <p class="about-gallery-desc">{{ Str::limit($item->deskripsi, 100) }}</p>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="text-center mt-4">
                    <a href="{{ route('galeri') }}" class="btn about-btn-view-all">
                        <span>Lihat Semua Dokumentasi</span>
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</main>

@push('styles')
<style>
    :root {
        --primary: #1a8c4b;
        --primary-dark: #0d5c2e;
        --primary-light: #e6f4ea;
        --accent: #4caf50;
        --secondary: #ff8c00;
        --light: #f9fbfc;
        --dark: #121212;
        --gray: #4a4a4a;
        --light-gray: #f0f2f5;
        --white: #ffffff;
        --gold: #FFD700;
        --border-radius: 15px;
        --transition: all 0.3s ease;
        --navbar-height: 80px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background: var(--light);
        color: var(--dark);
        overflow-x: hidden;
    }

    /* Header */
    .about-page-header {
        position: relative;
        padding: 200px 0 150px;
        background: url('{{ $background ? asset("storage/" . $background->image_path) : asset("images/default-background.jpg") }}') center/cover no-repeat;
        background-attachment: fixed;
        color: var(--white);
        text-align: center;
        overflow: hidden;
        z-index: 1;
        clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%);
    }

    .about-page-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(27, 94, 32, 0.45);
        z-index: 0;
    }

    .about-header-content {
        position: relative;
        z-index: 2;
        max-width: 900px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .about-page-header h1 {
        font-size: 3.5rem;
        font-weight: 700;
        margin-bottom: 20px;
        text-shadow: 0 2px 10px rgba(0,0,0,0.3);
    }

    .about-page-header p {
        font-size: 1.5rem;
        line-height: 1.6;
        max-width: 700px;
        margin: 0 auto 30px;
        text-shadow: 0 1px 5px rgba(0,0,0,0.2);
    }

    .about-scroll-down-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        color: var(--white);
        font-size: 1.5rem;
        transition: var(--transition);
        text-decoration: none;
        border: 2px solid var(--white);
    }

    .about-scroll-down-btn:hover {
        background: var(--gold);
        color: var(--dark);
        transform: translateY(-5px);
    }

    /* Main Content */
    .about-content {
        padding: 80px 0;
    }

    .about-page-card {
        background: var(--white);
        border-radius: var(--border-radius);
        box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        padding: 60px;
        margin-bottom: 50px;
        position: relative;
        overflow: hidden;
    }

    .about-card-decoration {
        position: absolute;
        top: 0;
        left: 0;
        width: 8px;
        height: 100%;
        background: linear-gradient(to bottom, var(--primary), var(--accent));
    }

    .about-section-title {
        display: flex;
        align-items: center;
        gap: 20px;
        font-size: 2.2rem;
        color: var(--primary-dark);
        margin-bottom: 30px;
    }

    .about-icon-wrapper {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 80px;
        height: 80px;
        background: var(--primary-light);
        border-radius: 50%;
        font-size: 2rem;
        color: var(--primary);
    }

    .about-section-subtitle {
        font-size: 1.8rem;
        color: var(--primary-dark);
        margin-bottom: 20px;
        font-weight: 600;
    }

    .about-card-content p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: var(--gray);
        margin-bottom: 30px;
    }

    /* Glass Card */
    .about-glass-card {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: var(--border-radius);
        box-shadow: 0 8px 20px rgba(0,0,0,0.05);
        padding: 30px;
    }

    /* Profile Box */
    .about-profile-box {
        display: flex;
        align-items: center;
        gap: 40px;
        margin: 40px 0;
    }

    .about-profile-image-container {
        position: relative;
        flex-shrink: 0;
    }

    .about-profile-image {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--white);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .about-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(26, 140, 75, 0.2);
        border-radius: 50%;
        transition: var(--transition);
    }

    .about-profile-box:hover .about-image-overlay {
        background: rgba(26, 140, 75, 0.4);
    }

    .about-profile-title {
        display: inline-block;
        background: var(--primary);
        color: var(--white);
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 15px;
    }

    .about-profile-info h3 {
        font-size: 1.8rem;
        margin-bottom: 15px;
        color: var(--primary-dark);
    }

    .about-profile-info blockquote {
        font-size: 1.2rem;
        font-style: italic;
        color: var(--gray);
        border-left: 4px solid var(--primary);
        padding-left: 20px;
        margin: 20px 0;
    }

    /* Profile Grid */
    .about-profile-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin: 40px 0;
    }

    .about-profile-item {
        display: flex;
        align-items: flex-start;
        gap: 15px;
        padding: 20px;
        background: var(--primary-light);
        border-radius: var(--border-radius);
        transition: var(--transition);
    }

    .about-profile-item i {
        font-size: 1.8rem;
        color: var(--primary);
        margin-top: 5px;
    }

    .about-profile-item h4 {
        font-size: 1.2rem;
        margin-bottom: 5px;
        color: var(--primary-dark);
    }

    .about-profile-item p {
        font-size: 1rem;
        color: var(--gray);
        word-break: break-word;
    }

    /* Timeline */
    .about-timeline {
        position: relative;
        margin: 40px 0;
    }

    .about-timeline::before {
        content: '';
        position: absolute;
        left: 30px;
        top: 0;
        bottom: 0;
        width: 4px;
        background: var(--primary-light);
    }

    .about-timeline-item {
        position: relative;
        margin-bottom: 40px;
        padding-left: 80px;
    }

    .about-timeline-marker {
        position: absolute;
        left: 0;
        top: 0;
        width: 60px;
        text-align: center;
    }

    .about-marker-dot {
        width: 16px;
        height: 16px;
        background: var(--primary);
        border-radius: 50%;
        border: 3px solid var(--white);
        box-shadow: 0 0 0 3px var(--primary-light);
        margin: 0 auto;
        position: relative;
        z-index: 1;
    }

    .about-marker-line {
        position: absolute;
        top: 16px;
        left: 50%;
        transform: translateX(-50%);
        width: 4px;
        height: calc(100% + 40px);
        background: var(--primary-light);
    }

    .about-timeline-content {
        padding: 30px;
    }

    .about-timeline-date {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
        color: var(--primary);
        font-weight: 600;
    }

    .about-timeline-date i {
        font-size: 1.2rem;
    }

    .about-timeline-content h4 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        color: var(--primary-dark);
    }

    /* Vision & Mission */
    .about-vision-mission-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 40px;
        margin: 40px 0;
    }

    .about-vision-box {
        padding: 40px;
    }

    .about-mission-box {
        margin-top: 20px;
    }

    .about-mission-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
        margin-top: 30px;
    }

    .about-mission-item {
        padding: 30px;
        position: relative;
        overflow: hidden;
    }

    .about-mission-icon {
        font-size: 2.5rem;
        color: var(--primary);
        margin-bottom: 20px;
    }

    .about-mission-item h4 {
        font-size: 1.5rem;
        margin-bottom: 15px;
        color: var(--primary-dark);
    }

    /* Goals & Strategy */
    .about-goals-strategy-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        margin: 40px 0;
    }

    .about-goals-box, .about-strategy-box {
        padding: 40px;
    }

    .about-styled-list {
        list-style: none;
    }

    .about-styled-list li {
        margin-bottom: 15px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .about-styled-list i {
        color: var(--primary);
        font-size: 1.2rem;
        margin-top: 3px;
    }

    /* Founders */
    .about-founders-container {
        margin: 40px 0;
    }

    .about-main-founder {
        display: flex;
        align-items: center;
        gap: 40px;
        padding: 40px;
        margin-bottom: 40px;
    }

    .about-founder-image-container {
        position: relative;
        flex-shrink: 0;
    }

    .about-founder-image {
        width: 200px;
        height: 200px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid var(--white);
        box-shadow: 0 15px 30px rgba(0,0,0,0.15);
    }

    .about-founder-info {
        flex: 1;
    }

    .about-founder-role {
        display: inline-block;
        background: var(--primary);
        color: var(--white);
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 1rem;
        font-weight: 600;
        margin-bottom: 20px;
    }

    .about-founder-info h3 {
        font-size: 1.8rem;
        margin-bottom: 15px;
        color: var(--primary-dark);
    }

    .about-other-founders h3 {
        margin-bottom: 30px;
    }

    .about-founders-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 30px;
    }

    .about-founder-card {
        padding: 25px;
        text-align: center;
    }

    .about-founder-thumbnail {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 20px;
        border: 4px solid var(--white);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .about-founder-thumbnail img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .about-founder-details h4 {
        font-size: 1.3rem;
        margin-bottom: 5px;
    }

    .about-founder-details .about-role {
        color: var(--gray);
        font-size: 0.9rem;
    }

    /* Achievements */
    .about-achievements-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }

    .about-achievement-card {
        display: flex;
        gap: 20px;
        padding: 30px;
        align-items: flex-start;
    }

    .about-achievement-icon {
        font-size: 2.5rem;
        color: var(--primary);
        flex-shrink: 0;
    }

    .about-achievement-content h4 {
        font-size: 1.3rem;
        margin-bottom: 10px;
    }

    .about-achievement-meta {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
    }

    .about-achievement-meta .about-year {
        background: rgba(26, 140, 75, 0.1);
        color: var(--primary);
        padding: 3px 10px;
        border-radius: 30px;
        font-size: 0.8rem;
        font-weight: 600;
    }

    /* Gallery */
    .about-gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 30px;
        margin: 40px 0;
    }

    .about-gallery-item {
        position: relative;
        overflow: hidden;
        border-radius: var(--border-radius);
    }

    .about-gallery-image-container {
        position: relative;
        height: 200px;
        overflow: hidden;
    }

    .about-gallery-image-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: var(--transition);
    }

    .about-image-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(26, 140, 75, 0.7);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: var(--transition);
    }

    .about-image-overlay i {
        color: var(--white);
        font-size: 2rem;
    }

    .about-gallery-item:hover .about-image-overlay {
        opacity: 1;
    }

    .about-gallery-item:hover img {
        transform: scale(1.1);
    }

    .about-gallery-info {
        padding: 20px;
    }

    .about-gallery-info h5 {
        font-size: 1.2rem;
        margin-bottom: 5px;
    }

    .about-gallery-date {
        color: var(--gray);
        font-size: 0.9rem;
        margin-bottom: 10px;
    }

    .about-gallery-desc {
        font-size: 0.95rem;
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 30px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: var(--transition);
        border: none;
        cursor: pointer;
        gap: 10px;
    }

    .about-btn-load-more {
        background: var(--primary);
        color: var(--white);
    }

    .about-btn-load-more:hover {
        background: var(--primary-dark);
        transform: translateY(-3px);
    }

    .about-btn-view-all {
        background: transparent;
        color: var(--primary);
        border: 2px solid var(--primary);
    }

    .about-btn-view-all:hover {
        background: var(--primary);
        color: var(--white);
        transform: translateY(-3px);
    }

    /* Floating Elements */
    .about-floating-element {
        position: absolute;
        border-radius: 50%;
        opacity: 0.1;
        z-index: 1;
        animation: about-float 12s ease-in-out infinite;
    }

    .about-circle-1 {
        width: 400px;
        height: 400px;
        background: var(--gold);
        top: -200px;
        right: -200px;
        animation-delay: 0s;
    }

    .about-circle-2 {
        width: 300px;
        height: 300px;
        background: var(--white);
        bottom: -150px;
        left: -150px;
        animation-delay: 2s;
    }

    .about-circle-3 {
        width: 200px;
        height: 200px;
        background: var(--primary);
        top: 50%;
        left: 10%;
        animation-delay: 4s;
    }

    /* Animations */
    @keyframes about-float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }

    @keyframes about-fadeIn {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .about-animate {
        animation: about-fadeIn 1s ease forwards;
        opacity: 0;
    }

    .about-delay-1 { animation-delay: 0.2s; }
    .about-delay-2 { animation-delay: 0.4s; }
    .about-delay-3 { animation-delay: 0.6s; }
    .about-delay-4 { animation-delay: 0.8s; }

    .about-floating {
        animation: about-float 8s ease-in-out infinite;
    }

    /* Responsive Styles */
    @media (max-width: 1200px) {
        .container {
            max-width: 100%;
            padding: 0 40px;
        }
        
        .about-page-header h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.85);
        }
        
        .about-page-header p {
            font-size: calc({{ $background->font_size_subtitle ?? 24 }}px * 0.85);
        }
        
        .about-section-title {
            font-size: 2rem;
        }
        
        .about-profile-box, .about-main-founder {
            gap: 30px;
        }
        
        .about-profile-image, .about-founder-image {
            width: 180px;
            height: 180px;
        }
    }

    @media (max-width: 992px) {
        .about-page-header {
            padding: 180px 0 120px;
        }
        
        .about-page-card {
            padding: 50px;
        }
        
        .about-goals-strategy-grid {
            grid-template-columns: 1fr;
        }
        
        .about-mission-grid {
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        }
    }

    @media (max-width: 768px) {
        .about-page-header {
            padding: 150px 0 100px;
            clip-path: polygon(0 0, 100% 0, 100% 90%, 0 100%);
        }
        
        .about-page-header h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.65);
        }
        
        .about-page-header p {
            font-size: calc({{ $background->font_size_subtitle ?? 24 }}px * 0.75);
        }
        
        .about-page-card {
            padding: 40px;
        }
        
        .about-profile-box, .about-main-founder {
            flex-direction: column;
            text-align: center;
        }
        
        .about-profile-image-container, .about-founder-image-container {
            margin-bottom: 20px;
        }
        
        .about-section-title {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        
        .about-icon-wrapper {
            width: 70px;
            height: 70px;
            font-size: 1.8rem;
        }
        
        .about-profile-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .about-profile-item {
            padding: 15px;
            align-items: center;
        }
        
        .about-profile-item i {
            font-size: 1.5rem;
            margin-top: 0;
        }
        
        .about-profile-item h4 {
            font-size: 1.1rem;
        }
        
        .about-profile-item p {
            font-size: 0.95rem;
        }
    }

    @media (max-width: 576px) {
        .container {
            padding: 0 20px;
        }
        
        .about-page-header {
            padding: 120px 0 80px;
        }
        
        .about-page-header h1 {
            font-size: calc({{ $background->font_size ?? 56 }}px * 0.5);
        }
        
        .about-page-header p {
            font-size: calc({{ $background->font_size_subtitle ?? 24 }}px * 0.65);
        }
        
        .about-page-card {
            padding: 30px 20px;
        }
        
        .about-section-title {
            font-size: 1.8rem;
        }
        
        .about-profile-image, .about-founder-image {
            width: 150px;
            height: 150px;
        }
        
        .about-profile-grid, .about-mission-grid, .about-founders-grid, .about-achievements-grid, .about-gallery-grid {
            grid-template-columns: 1fr;
        }
        
        .about-timeline-item {
            padding-left: 60px;
        }
        
        .about-timeline-marker {
            left: 15px;
        }
        
        .about-profile-item {
            flex-direction: column;
            text-align: center;
            padding: 20px;
        }
        
        .about-profile-item i {
            margin-bottom: 10px;
        }
        
        .about-profile-item div {
            width: 100%;
        }
    }

    /* Utility Classes */
    .text-center {
        text-align: center;
    }

    .mt-4 {
        margin-top: 1.5rem;
    }

    .mb-4 {
        margin-bottom: 1.5rem;
    }

    /* Prevent content copying */
    .about-content, .about-page-header {
        user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none;
    }

    .about-content img, .about-page-header img {
        pointer-events: none;
        -webkit-user-drag: none;
        user-drag: none;
    }
</style>
@endpush

@push('scripts')
<script>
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
        document.querySelector('.about-scroll-down-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('#about-main-content').scrollIntoView({
                behavior: 'smooth'
            });
        });

        // Intersection Observer for animations
        const animateElements = document.querySelectorAll('.about-animate');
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

        // Load more sejarah with AJAX
        const loadMoreBtn = document.getElementById('about-load-more-sejarah');
        if (loadMoreBtn) {
            let offset = {{ $sejarah->count() }};
            let isLoading = false;
            
            loadMoreBtn.addEventListener('click', function() {
                if (isLoading) return;
                
                isLoading = true;
                loadMoreBtn.disabled = true;
                loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';
                
                fetch(`/api/tentang/sejarah?offset=${offset}&limit=3`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            const timeline = document.querySelector('.about-timeline');
                            data.forEach(item => {
                                const date = new Date(item.tanggal);
                                const formattedDate = date.toLocaleDateString('id-ID', { 
                                    day: 'numeric', 
                                    month: 'long', 
                                    year: 'numeric' 
                                });
                                
                                const timelineItem = document.createElement('div');
                                timelineItem.className = 'about-timeline-item';
                                timelineItem.innerHTML = `
                                    <div class="about-timeline-marker">
                                        <div class="about-marker-dot"></div>
                                        <div class="about-marker-line"></div>
                                    </div>
                                    <div class="about-timeline-content about-glass-card">
                                        <div class="about-timeline-date">
                                            <i class="fas fa-calendar-alt"></i>
                                            <span>${formattedDate}</span>
                                        </div>
                                        <h4>${item.judul}</h4>
                                        <p>${item.deskripsi}</p>
                                    </div>
                                `;
                                timeline.appendChild(timelineItem);
                            });
                            
                            offset += data.length;
                            if (data.length < 3) {
                                loadMoreBtn.style.display = 'none';
                            }
                        } else {
                            loadMoreBtn.style.display = 'none';
                        }
                    })
                    .catch(error => {
                        console.error('Error loading more sejarah:', error);
                    })
                    .finally(() => {
                        isLoading = false;
                        loadMoreBtn.disabled = false;
                        loadMoreBtn.innerHTML = '<span>Muat Lebih Banyak</span><i class="fas fa-chevron-down"></i>';
                    });
            });
        }

        // Initialize lightbox for gallery
        if (document.querySelector('.about-gallery-grid')) {
            baguetteBox.run('.about-gallery-grid', {
                animation: 'fadeIn',
                noScrollbars: true,
                buttons: false,
                captions: function(element) {
                    return element.querySelector('h5').innerHTML;
                }
            });
        }
    });
</script>
@endpush
@endsection