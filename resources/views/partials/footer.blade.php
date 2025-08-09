<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Footer Styles */
        .footer {
            background: linear-gradient(135deg, #2c3e50 0%, #1a2530 100%);
            color: white;
            padding: 50px 0 20px;
            position: relative;
            overflow: hidden;
        }
        
        .footer::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, #4CAF50 0%, #2c3e50 100%);
        }
        
        .footer-brand-container {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .footer-logo {
            height: 70px;
            margin-right: 15px;
        }
        
        .footer-brand-text {
            display: flex;
            flex-direction: column;
        }
        
        .footer-brand-title {
            font-weight: 600;
            color: white;
            font-size: 1.3rem;
            line-height: 1.2;
        }
        
        .footer-brand-subtitle {
            font-size: 0.85rem;
            color: #4CAF50;
            font-weight: 500;
            margin-top: 5px;
        }
        
        .footer-brand-divider {
            width: 100%;
            height: 2px;
            background-color: #4CAF50;
            margin: 8px 0;
        }
        
        .footer-about p {
            color: #b3b3b3;
            line-height: 1.8;
            margin-bottom: 20px;
        }
        
        .footer-title {
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .footer-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 2px;
            background-color: #4CAF50;
        }
        
        .footer-links {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 12px;
        }
        
        .footer-links a {
            color: #b3b3b3;
            text-decoration: none;
            transition: all 0.3s;
            display: block;
        }
        
        .footer-links a:hover {
            color: #4CAF50;
            padding-left: 5px;
        }
        
        .footer-contact-info {
            list-style: none;
            padding: 0;
            color: #b3b3b3;
        }
        
        .footer-contact-info li {
            margin-bottom: 15px;
            position: relative;
            padding-left: 30px;
            line-height: 1.6;
        }
        
        .footer-contact-info i {
            color: #4CAF50;
            position: absolute;
            left: 0;
            top: 3px;
            font-size: 1.1rem;
        }
        
        .social-links {
            display: flex;
            margin-top: 20px;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .social-links a:hover {
            background-color: #4CAF50;
            transform: translateY(-3px);
        }
        
        .footer-bottom {
            background-color: rgba(0, 0, 0, 0.2);
            padding: 15px 0;
            margin-top: 40px;
        }
        
        .copyright {
            color: #b3b3b3;
            text-align: center;
            margin: 0;
        }
        
        .back-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 50px;
            height: 50px;
            background-color: #4CAF50;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
        }
        
        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }
        
        .back-to-top:hover {
            background-color: #3e8e41;
            transform: translateY(-3px);
        }
        
        /* Responsive Styles */
        @media (max-width: 1199.98px) {
            .footer {
                padding: 40px 0 15px;
            }
            
            .footer-logo {
                height: 65px;
            }
            
            .footer-brand-title {
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 991.98px) {
            .footer-col {
                margin-bottom: 30px;
            }
            
            .footer-title {
                margin-bottom: 20px;
            }
            
            .footer-logo {
                height: 60px;
            }
            
            .footer-brand-container {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .footer-logo {
                margin-right: 0;
                margin-bottom: 10px;
            }
        }
        
        @media (max-width: 767.98px) {
            .footer {
                padding: 30px 0 10px;
            }
            
            .footer-title {
                font-size: 1.1rem;
                margin-bottom: 15px;
            }
            
            .footer-logo {
                height: 55px;
            }
            
            .footer-links li,
            .footer-contact-info li {
                margin-bottom: 10px;
            }
            
            .social-links {
                margin-top: 15px;
            }
            
            .social-links a {
                width: 36px;
                height: 36px;
                font-size: 0.9rem;
            }
        }
        
        @media (max-width: 575.98px) {
            .footer {
                text-align: center;
            }
            
            .footer-brand-container {
                align-items: center;
            }
            
            .footer-brand-text {
                align-items: center;
            }
            
            .footer-title::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .footer-contact-info li {
                padding-left: 0;
                text-align: center;
            }
            
            .footer-contact-info i {
                position: relative;
                display: block;
                margin-bottom: 5px;
                left: auto;
                top: auto;
            }
            
            .social-links {
                justify-content: center;
            }
            
            .footer-bottom {
                margin-top: 30px;
            }
        }
        
        @media (max-width: 400px) {
            .footer-logo {
                height: 50px;
            }
            
            .footer-brand-title {
                font-size: 1.1rem;
            }
            
            .footer-brand-subtitle {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Footer Section -->
    <footer class="footer">
    <div class="container">
        <div class="row">
            <!-- Brand/About Section -->
            <div class="col-lg-4 col-md-6 footer-col">
                <div class="footer-brand-container">
                    <img src="{{ asset(\DB::table('navbar')->first()->brand_logo) }}" alt="Logo Yayasan" class="footer-logo">
                    <div class="footer-brand-text">
                        <span class="footer-brand-title">{{ \DB::table('navbar')->first()->brand_title }}</span>
                        <div class="footer-brand-divider"></div>
                        <span class="footer-brand-subtitle">{{ \DB::table('navbar')->first()->brand_subtitle }}</span>
                    </div>
                </div>
                <div class="footer-about">
                    <p>{{ \DB::table('yayasan_profil')->first()->deskripsi }}</p>
                </div>
                <div class="social-links">
                    @foreach(\DB::table('social_links')->orderBy('order')->get() as $social)
                        <a href="{{ $social->url }}"><i class="{{ $social->icon }}"></i></a>
                    @endforeach
                </div>
            </div>
            
            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 footer-col">
                <h4 class="footer-title">Tautan Cepat</h4>
                <ul class="footer-links">
                    @foreach(\DB::table('navbar_items')->whereIn('id', [1, 3, 5, 10, 11, 12])->orderBy('order')->get() as $item)
                        <li><a href="{{ $item->link }}">{{ $item->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            
            <!-- Programs -->
            <div class="col-lg-3 col-md-6 footer-col">
                <h4 class="footer-title">Program Kami</h4>
                <ul class="footer-links">
                    @foreach(\DB::table('navbar_items')->where('parent_id', 6)->orderBy('order')->get() as $item)
                        <li><a href="{{ $item->link }}">{{ $item->title }}</a></li>
                    @endforeach
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6 footer-col">
                <h4 class="footer-title">Kontak Kami</h4>
                <ul class="footer-contact-info">
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        <span>{{ \DB::table('yayasan_profil')->first()->alamat ?? 'Jl. Kalimulya No. 123, Depok, Jawa Barat, Indonesia' }}</span>
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        <span>{{ \DB::table('yayasan_profil')->first()->telepon ?? '+62 123 4567 8910' }}</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>{{ \DB::table('yayasan_profil')->first()->email }}</span>
                    </li>
                    <li>
                        <i class="fas fa-clock"></i>
                        <span>Senin - Jumat: 07:00 - 16:00</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p class="copyright">&copy; 2023 Yayasan Ar Royyan Kalimulya. All Rights Reserved.</p>
        </div>
    </div>
    
    <!-- Back to Top Button -->
    <div class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </div>
</footer>

    <script>
        // Back to Top Button
        const backToTopButton = document.querySelector('.back-to-top');
        
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('active');
            } else {
                backToTopButton.classList.remove('active');
            }
        });
        
        backToTopButton.addEventListener('click', function() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>
</body>
</html>