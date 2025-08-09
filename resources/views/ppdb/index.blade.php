@extends('layppdb.app')

@section('content')
<style>
    :root {
        --primary: #25634B;
        --primary-light: #2D7D5F;
        --primary-dark: #1C4B38;
        --secondary: #FFB74D;
        --accent: #FF7043;
        --light: #F8F9FA;
        --dark: #212529;
        --gray: #6C757D;
        --light-gray: #E9ECEF;
        --white: #FFFFFF;
        --section-padding: 6rem 0;
        --box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        --box-shadow-hover: 0 15px 40px rgba(0, 0, 0, 0.15);
    }

    body {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
        background-color: var(--white);
        color: var(--dark);
        line-height: 1.6;
        overflow-x: hidden;
        scroll-behavior: smooth;
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: var(--primary-dark);
        letter-spacing: -0.5px;
    }

    .text-serif {
        font-family: 'Playfair Display', serif;
    }

    /* Hero Section */
    .hero-section {
        background: linear-gradient(135deg, rgba(37, 99, 75, 0.95) 0%, rgba(45, 125, 95, 0.95) 100%), 
                    url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80') center/cover no-repeat;
        color: var(--white);
        padding: 8rem 0 6rem;
        position: relative;
        overflow: hidden;
    }

    .hero-section::before {
        content: '';
        position: absolute;
        bottom: -50px;
        left: 0;
        width: 100%;
        height: 100px;
        background: var(--white);
        clip-path: polygon(0 70%, 100% 0, 100% 100%, 0% 100%);
        z-index: 1;
    }

    .logo-container {
        width: 140px;
        height: 140px;
        background: var(--white);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        box-shadow: var(--box-shadow);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 3px solid rgba(255, 255, 255, 0.2);
    }

    .logo-container:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: var(--box-shadow-hover);
    }

    .logo-container img {
        width: 70%;
        height: auto;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
    }

    .hero-title {
        font-size: 3.2rem;
        line-height: 1.2;
        margin-bottom: 1.5rem;
        text-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .hero-subtitle {
        font-size: 1.35rem;
        opacity: 0.9;
        margin-bottom: 2.5rem;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Section Styling */
    .section {
        padding: var(--section-padding);
        position: relative;
    }

    .section-title {
        position: relative;
        display: inline-block;
        margin-bottom: 3rem;
        font-size: 2.5rem;
    }

    .section-title::after {
        content: '';
        position: absolute;
        bottom: -15px;
        left: 50%;
        transform: translateX(-50%);
        width: 80px;
        height: 5px;
        background: var(--secondary);
        border-radius: 3px;
    }

    .section-description {
        color: var(--gray);
        font-size: 1.15rem;
        max-width: 700px;
        margin: 0 auto 3.5rem;
    }

    /* Pricing Tabs */
    .pricing-tabs-container {
        background: var(--white);
        border-radius: 20px;
        box-shadow: var(--box-shadow);
        padding: 3rem;
        margin-bottom: 4rem;
        border: 1px solid rgba(0, 0, 0, 0.03);
        overflow: hidden;
        position: relative;
    }

    .pricing-tabs-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(to bottom, var(--primary), var(--secondary));
    }

    .main-tabs {
        margin-bottom: 2.5rem;
        border-bottom: none;
        justify-content: center;
    }

    .main-tabs .nav-link {
        color: var(--gray);
        font-weight: 600;
        padding: 0.75rem 2rem;
        border-radius: 50px;
        margin: 0 0.5rem;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        background: transparent;
        position: relative;
        font-size: 1.05rem;
    }

    .main-tabs .nav-link.active {
        color: var(--primary);
        background: rgba(37, 99, 75, 0.1);
        border-color: var(--primary);
    }

    .main-tabs .nav-link:not(.active):hover {
        color: var(--primary);
        background: rgba(37, 99, 75, 0.05);
    }

    /* Wave Tabs */
    .wave-tabs {
        background: var(--light);
        border-radius: 50px;
        padding: 0.5rem;
        display: inline-flex;
        margin-bottom: 2.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .wave-tabs .nav-link {
        color: var(--gray);
        font-weight: 600;
        padding: 0.6rem 1.75rem;
        border-radius: 50px;
        margin: 0 0.25rem;
        transition: all 0.3s ease;
        font-size: 0.95rem;
    }

    .wave-tabs .nav-link.active {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        box-shadow: 0 5px 15px rgba(37, 99, 75, 0.3);
    }

    /* Pricing Table */
    .pricing-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    }

    .pricing-table thead th {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        padding: 1.5rem;
        font-weight: 600;
        text-align: left;
        font-size: 1.1rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .pricing-table tbody td {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--light-gray);
        vertical-align: middle;
        transition: all 0.2s ease;
    }

    .pricing-table tbody tr:last-child td {
        border-bottom: none;
    }

    .pricing-table tbody tr:nth-child(even) {
        background-color: rgba(233, 236, 239, 0.3);
    }

    .pricing-table tbody tr:hover td {
        background-color: rgba(37, 99, 75, 0.05);
        transform: translateX(5px);
    }

    .price-total {
        font-weight: 700;
        color: var(--primary-dark);
        background-color: rgba(37, 99, 75, 0.1) !important;
        font-size: 1.1rem;
    }

    /* Empty State */
    .empty-state {
        padding: 4rem;
        text-align: center;
        background: var(--white);
        border-radius: 16px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
        border: 2px dashed var(--light-gray);
        transition: all 0.3s ease;
    }

    .empty-state:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    }

    .empty-state i {
        font-size: 4rem;
        color: var(--light-gray);
        margin-bottom: 1.5rem;
        opacity: 0.7;
    }

    .empty-state h4 {
        color: var(--gray);
        margin-bottom: 0.75rem;
        font-size: 1.5rem;
    }

    /* Registration Cards */
    .registration-card {
        background: var(--white);
        border-radius: 20px;
        box-shadow: var(--box-shadow);
        padding: 3rem 2rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        border: 1px solid rgba(0, 0, 0, 0.03);
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .registration-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
    }

    .registration-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: var(--box-shadow-hover);
    }

    .registration-icon {
        width: 90px;
        height: 90px;
        background: linear-gradient(135deg, rgba(37, 99, 75, 0.1) 0%, rgba(45, 125, 95, 0.1) 100%);
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 2rem;
        color: var(--primary);
        font-size: 2.5rem;
        transition: all 0.3s ease;
    }

    .registration-card:hover .registration-icon {
        transform: rotate(10deg) scale(1.1);
        background: linear-gradient(135deg, rgba(37, 99, 75, 0.2) 0%, rgba(45, 125, 95, 0.2) 100%);
    }

    /* Registration Info Section */
    .registration-info-section {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        color: var(--white);
        padding: 6rem 0;
        position: relative;
        overflow: hidden;
    }

    .registration-info-section::before {
        content: '';
        position: absolute;
        top: -50px;
        left: 0;
        width: 100%;
        height: 100px;
        background: var(--white);
        clip-path: polygon(0 0, 100% 30%, 100% 100%, 0% 100%);
    }

    .registration-info-card {
        background: var(--white);
        border-radius: 20px;
        padding: 4rem;
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        text-align: center;
        position: relative;
        z-index: 1;
        transition: all 0.4s ease;
        color: var(--dark);
    }

    .registration-info-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.2);
    }

    .registration-info-icon {
        font-size: 3.5rem;
        color: var(--primary);
        margin-bottom: 2rem;
        transition: all 0.3s ease;
    }

    .registration-info-card:hover .registration-info-icon {
        transform: scale(1.1);
        color: var(--secondary);
    }

    .process-steps {
        text-align: left;
        margin-top: 2rem;
    }

    .process-step {
        display: flex;
        margin-bottom: 1.5rem;
        align-items: flex-start;
    }

    .step-number {
        background: var(--primary);
        color: var(--white);
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 1rem;
        flex-shrink: 0;
        font-weight: bold;
    }

    .step-content {
        flex-grow: 1;
    }

    .step-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
        color: var(--primary-dark);
    }

    .step-description {
        color: var(--gray);
        font-size: 0.95rem;
    }

    .registration-method {
        background: rgba(37, 99, 75, 0.1);
        padding: 1.5rem;
        border-radius: 12px;
        margin-top: 2rem;
        text-align: left;
    }

    .registration-method-title {
        font-weight: 600;
        color: var(--primary-dark);
        margin-bottom: 0.5rem;
        display: flex;
        align-items: center;
    }

    .registration-method-title i {
        margin-right: 0.75rem;
        color: var(--primary);
    }

    /* Buttons */
    .btn {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
        border: none;
        padding: 0.85rem 2.5rem;
        border-radius: 50px;
        font-weight: 600;
        letter-spacing: 0.5px;
        box-shadow: 0 5px 15px rgba(37, 99, 75, 0.3);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn-primary::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: -1;
        border-radius: 50px;
    }

    .btn-primary:hover::before {
        opacity: 1;
    }

    .btn-primary:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 10px 25px rgba(37, 99, 75, 0.4);
    }

    .btn-outline-light {
        border: 2px solid var(--white);
        color: var(--white);
        font-weight: 600;
        padding: 0.85rem 2.5rem;
        border-radius: 50px;
        letter-spacing: 0.5px;
        background: transparent;
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn-outline-light::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: var(--white);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: -1;
        border-radius: 50px;
    }

    .btn-outline-light:hover::before {
        opacity: 1;
    }

    .btn-outline-light:hover {
        color: var(--primary);
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 10px 25px rgba(255, 255, 255, 0.2);
    }

    /* Special Register Now Button */
    .btn-register-now {
        background: linear-gradient(135deg, var(--secondary) 0%, var(--accent) 100%);
        border: none;
        padding: 1rem 2.75rem;
        border-radius: 50px;
        font-weight: 700;
        letter-spacing: 0.5px;
        box-shadow: 0 8px 20px rgba(255, 183, 77, 0.3);
        color: var(--white);
        text-transform: uppercase;
        font-size: 1.05rem;
        position: relative;
        overflow: hidden;
        z-index: 1;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .btn-register-now::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--accent) 0%, var(--secondary) 100%);
        opacity: 0;
        transition: opacity 0.3s ease;
        z-index: -1;
        border-radius: 50px;
    }

    .btn-register-now:hover::before {
        opacity: 1;
    }

    .btn-register-now:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 12px 30px rgba(255, 112, 67, 0.4);
    }

    .btn-register-now i {
        margin-right: 0.75rem;
        font-size: 1.1rem;
    }

    /* Floating Elements */
    .floating-element {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 183, 77, 0.1);
        z-index: -1;
        filter: blur(40px);
        animation: float 15s infinite ease-in-out;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }

    /* Responsive Adjustments */
    @media (max-width: 1199px) {
        .hero-title {
            font-size: 2.8rem;
        }
        
        .section {
            padding: 5rem 0;
        }
    }

    @media (max-width: 991px) {
        .hero-section {
            padding: 7rem 0 5rem;
        }
        
        .hero-title {
            font-size: 2.5rem;
        }
        
        .section-title {
            font-size: 2.2rem;
        }
        
        .pricing-tabs-container {
            padding: 2.5rem;
        }
        
        .registration-card {
            padding: 2.5rem 1.5rem;
        }
        
        .registration-info-card {
            padding: 3rem;
        }
    }

    @media (max-width: 767px) {
        .hero-section {
            padding: 6rem 0 4rem;
        }
        
        .hero-title {
            font-size: 2.2rem;
        }
        
        .hero-subtitle {
            font-size: 1.15rem;
        }
        
        .section {
            padding: 4rem 0;
        }
        
        .section-title {
            font-size: 2rem;
            margin-bottom: 2.5rem;
        }
        
        .section-title::after {
            bottom: -12px;
            width: 60px;
            height: 4px;
        }
        
        .main-tabs .nav-link {
            padding: 0.6rem 1.25rem;
            margin: 0 0.25rem;
            font-size: 0.95rem;
        }
        
        .pricing-tabs-container {
            padding: 2rem 1.5rem;
        }
        
        .empty-state {
            padding: 3rem;
        }
        
        .registration-info-card {
            padding: 2.5rem;
        }
        
        .registration-icon {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }
        
        .btn-register-now {
            padding: 0.9rem 2rem;
            font-size: 0.95rem;
        }
    }

    @media (max-width: 575px) {
        .hero-section {
            padding: 5rem 0 3.5rem;
        }
        
        .hero-title {
            font-size: 1.9rem;
        }
        
        .logo-container {
            width: 120px;
            height: 120px;
        }
        
        .section {
            padding: 3.5rem 0;
        }
        
        .section-title {
            font-size: 1.8rem;
        }
        
        .wave-tabs .nav-link {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }
        
        .pricing-table thead th {
            padding: 1rem;
            font-size: 1rem;
        }
        
        .pricing-table tbody td {
            padding: 1rem;
        }
        
        .registration-info-card {
            padding: 2rem 1.5rem;
        }
        
        .btn, .btn-primary, .btn-outline-light {
            padding: 0.75rem 1.75rem;
            font-size: 0.9rem;
        }
        
        .btn-register-now {
            padding: 0.8rem 1.5rem;
            font-size: 0.9rem;
        }
        
        .process-step {
            flex-direction: column;
        }
        
        .step-number {
            margin-bottom: 0.5rem;
        }
    }

    @media (max-width: 400px) {
        .main-tabs .nav-link {
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            margin: 0 0.1rem;
        }
        
        .wave-tabs {
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .wave-tabs .nav-link {
            margin: 0.25rem;
            padding: 0.5rem 1rem;
        }
    }
</style>

<!-- Hero Section -->
<section class="hero-section text-center">
    <div class="container position-relative">
        <!-- Floating Elements -->
        <div class="floating-element" style="width: 300px; height: 300px; top: -100px; left: -100px; background: rgba(255, 112, 67, 0.1); animation-delay: 0s;"></div>
        <div class="floating-element" style="width: 200px; height: 200px; bottom: -50px; right: -50px; background: rgba(255, 183, 77, 0.1); animation-delay: 2.5s;"></div>
        <div class="floating-element" style="width: 150px; height: 150px; top: 20%; right: 10%; background: rgba(37, 99, 75, 0.1); animation-delay: 5s;"></div>
        
        <div class="logo-container" data-aos="fade-up" data-aos-delay="100">
            <img src="{{ asset('images/LOGO_YAYASAN.png') }}" alt="Logo Ar Royyan">
        </div>
        <h1 class="hero-title text-serif mb-3" data-aos="fade-up" data-aos-delay="150">Penerimaan Peserta Didik Baru</h1>
        <p class="hero-subtitle mb-4" data-aos="fade-up" data-aos-delay="200">Tahun Ajaran 2025/2026 | Yayasan Ar Royyan</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap" data-aos="fade-up" data-aos-delay="250">
            <a href="#pricing" class="btn btn-outline-light btn-lg px-4">Lihat Biaya</a>
            <a href="#register" class="btn btn-register-now btn-lg px-4">
                <i class="fas fa-user-plus"></i> Daftar Sekarang
            </a>
        </div>
    </div>
</section>

<!-- Pricing Section -->
<section id="pricing" class="section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Biaya Pendidikan</h2>
            <p class="section-description">Pilih jenjang pendidikan dan gelombang pendaftaran untuk melihat rincian biaya</p>
        </div>

        <div class="pricing-tabs-container" data-aos="fade-up" data-aos-delay="100">
            <!-- Main Tabs (Education Level) -->
            <ul class="nav nav-tabs main-tabs justify-content-center" id="education-tab" role="tablist">
                @foreach($programs as $program)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $loop->first ? 'active' : '' }}" 
                            id="{{ strtolower($program->nama_program) }}-tab" 
                            data-bs-toggle="pill" 
                            data-bs-target="#{{ strtolower($program->nama_program) }}" 
                            type="button" role="tab">
                        {{ $program->nama_program }}
                    </button>
                </li>
                @endforeach
            </ul>

            <!-- Tab Content -->
            <div class="tab-content mt-4" id="education-tabContent">
                @foreach($programs as $program)
                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="{{ strtolower($program->nama_program) }}" role="tabpanel">
                    <!-- Wave Tabs -->
                    <div class="text-center">
                        <ul class="nav nav-pills wave-tabs d-inline-flex" 
                            id="{{ strtolower($program->nama_program) }}-wave-tab" role="tablist">
                            @foreach($gelombang->where('id_program', $program->id_program)->sortBy('gelombang') as $wave)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" 
                                        id="{{ strtolower($program->nama_program) }}-wave{{ $wave->id_gelombang }}-tab" 
                                        data-bs-toggle="pill" 
                                        data-bs-target="#{{ strtolower($program->nama_program) }}-wave{{ $wave->id_gelombang }}" 
                                        type="button" role="tab">
                                    {{ $wave->gelombang }}
                                </button>
                            </li>
                            @endforeach
                        </ul>
                    </div>

                    <!-- Wave Content -->
                    <div class="tab-content mt-4" id="{{ strtolower($program->nama_program) }}-wave-tabContent">
                        @foreach($gelombang->where('id_program', $program->id_program)->sortBy('gelombang') as $wave)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" 
                            id="{{ strtolower($program->nama_program) }}-wave{{ $wave->id_gelombang }}" 
                            role="tabpanel" data-aos="fade-up">
                            @if($pricingData->where('id_gelombang', $wave->id_gelombang)->count() > 0)
                            <div class="table-responsive">
                                <table class="pricing-table">
                                    <thead>
                                        <tr>
                                            <th>Komponen Biaya</th>
                                            <th>Jumlah</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $total = 0;
                                        @endphp
                                        @foreach($pricingData->where('id_gelombang', $wave->id_gelombang) as $item)
                                        <tr>
                                            <td>{{ $item->nama_biaya }}</td>
                                            <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                                        </tr>
                                        @php
                                            $total += $item->nominal;
                                        @endphp
                                        @endforeach
                                        <tr class="price-total">
                                            <td><strong>Total Biaya</strong></td>
                                            <td><strong>Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="empty-state">
                                <i class="far fa-calendar-times"></i>
                                <h4 class="mb-2">Data Belum Tersedia</h4>
                                <p class="text-muted">Informasi biaya untuk gelombang ini akan diumumkan segera</p>
                                <p class="text-muted small mt-2">
                                    Periode: {{ $wave->tanggal_mulai }} s/d {{ $wave->tanggal_selesai }}
                                </p>
                            </div>
                            @endif
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- Registration Section -->
<section id="register" class="section bg-light">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Daftar Sekarang</h2>
            <p class="section-description">Pilih jenjang pendidikan untuk memulai proses pendaftaran</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($programs as $program)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="registration-card">
                    <div class="registration-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3 class="mb-3">{{ $program->nama_program }}</h3>
                    @if($program->nama_program == 'SDIT')
                    <p class="text-muted mb-4">Jenjang Sekolah Dasar Islam Terpadu untuk usia 6-12 tahun</p>
                    @elseif($program->nama_program == 'TKIT')
                    <p class="text-muted mb-4">Jenjang Taman Kanak-Kanak Islam Terpadu untuk usia 4-6 tahun</p>
                    @else
                    <p class="text-muted mb-4">Jenjang Kelompok Bermain Islam Terpadu untuk usia 2-4 tahun</p>
                    @endif
                    <a href="{{ url('/ppdb/' . strtolower($program->nama_program)) }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-user-plus me-2"></i> Daftar {{ $program->nama_program }}
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Registration Info Section -->
<section class="registration-info-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10" data-aos="zoom-in">
                <div class="registration-info-card">
                    <i class="registration-info-icon fas fa-info-circle"></i>
                    <h2 class="text-serif mb-4">Informasi Pendaftaran</h2>
                    
                    <div class="process-steps">
                        <h4 class="mb-3">Bagaimana Teknik Pendaftaran?</h4>
                        
                        <div class="process-step">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <div class="step-title">Pembelian Formulir</div>
                                <div class="step-description">Biaya Formulir KBIT-TKIT Rp150.000 dan SDIT Rp250.000</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <div class="step-title">Pengembalian Formulir</div>
                                <div class="step-description">Minimal 1 minggu setelah pembelian formulir</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <div class="step-title">Pembayaran Dana Pangkal Awal</div>
                                <div class="step-description">Biaya 50% dari total keseluruhan</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">4</div>
                            <div class="step-content">
                                <div class="step-title">Psikotes</div>
                                <div class="step-description">Hanya untuk jenjang SDIT</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">5</div>
                            <div class="step-content">
                                <div class="step-title">Observasi</div>
                                <div class="step-description">Proses observasi calon peserta didik</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">6</div>
                            <div class="step-content">
                                <div class="step-title">Pelunasan</div>
                                <div class="step-description">Sebelum Tahun Ajaran dimulai</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">7</div>
                            <div class="step-content">
                                <div class="step-title">Pengukuran Seragam</div>
                                <div class="step-description">Pengukuran untuk pembuatan seragam</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">8</div>
                            <div class="step-content">
                                <div class="step-title">Pengambilan Seragam dan Buku</div>
                                <div class="step-description">Pengambilan perlengkapan sekolah</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">9</div>
                            <div class="step-content">
                                <div class="step-title">Pengumuman</div>
                                <div class="step-description">Pengumuman hasil seleksi</div>
                            </div>
                        </div>
                        
                        <div class="process-step">
                            <div class="step-number">10</div>
                            <div class="step-content">
                                <div class="step-title">Penempatan Kelas</div>
                                <div class="step-description">Penentuan kelas untuk peserta didik baru</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="registration-method">
                        <h4 class="registration-method-title">
                            <i class="fas fa-question-circle"></i> Bagaimana tata cara mendaftar di Ar-Royyan?
                        </h4>
                        <p class="step-description">Pendaftaran bisa dilakukan secara offline (Melalui Panitia PPDB di Kantor PPDB Ar-Royyan Kalimulya)</p>
                    </div>
                    
                    <a href="tel:+6282120760853" class="btn btn-primary btn-lg mt-4 px-4">
                        <i class="fas fa-phone me-2"></i> Hubungi Kami +62 821-2076-0853
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    // Initialize AOS animation with more options
    AOS.init({
        duration: 800,
        once: true,
        easing: 'ease-out-back',
        offset: 100,
        delay: 100
    });

    // Activate the first wave tab when education level changes
    document.querySelectorAll('#education-tab .nav-link').forEach(tab => {
        tab.addEventListener('shown.bs.tab', function (event) {
            const target = event.target.getAttribute('data-bs-target');
            const waveTab = document.querySelector(`${target} .wave-tabs .nav-link:first-child`);
            if (waveTab) {
                new bootstrap.Tab(waveTab).show();
            }
        });
    });

    // Enhanced smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetElement = document.querySelector(targetId);
            
            if (targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 90,
                    behavior: 'smooth'
                });
                
                // Add focus for accessibility
                if (targetId === '#register') {
                    setTimeout(() => {
                        document.querySelector('#register .registration-card:first-child').focus();
                    }, 1000);
                }
            }
        });
    });

    // Add animation to table rows on hover
    document.querySelectorAll('.pricing-table tbody tr').forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.01)';
            this.style.boxShadow = '0 5px 15px rgba(0, 0, 0, 0.1)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.transform = '';
            this.style.boxShadow = '';
        });
    });
</script>
@endpush
@endsection