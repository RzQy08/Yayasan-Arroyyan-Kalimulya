<div class="navbar-container">
    <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/LOGO_YAYASAN.png') }}" alt="Logo Yayasan" class="navbar-logo me-2">
                    <span class="navbar-brand-text">PPDB <span class="navbar-brand-accent">Aroyyan</span> <span class="navbar-brand-sub">Kalimulya</span></span>
                </div>
            </a>
            
            <div class="d-flex align-items-center">
                <a href="/login" class="btn navbar-login-btn px-4 py-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
            </div>
        </div>
    </nav>

    <style>
        .navbar-container {
            margin-bottom: 80px;
            font-family: 'Poppins', sans-serif;
        }
        
        .navbar-logo {
            height: 50px;
            transition: all 0.3s ease;
        }
        
        .navbar-brand-text {
            font-weight: 700;
            color: #000;
            font-size: 1.3rem;
            transition: all 0.3s ease;
            letter-spacing: 0.5px;
        }
        
        .navbar-brand-accent {
            color: #000;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .navbar-brand-sub {
            color: #000;
            transition: all 0.3s ease;
        }
        
        .navbar-brand:hover .navbar-brand-text,
        .navbar-brand:hover .navbar-brand-accent,
        .navbar-brand:hover .navbar-brand-sub {
            color: #4CAF50;
        }
        
        .navbar-login-btn {
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
            border: none;
            border-radius: 30px;
            font-weight: 600;
            color: white !important;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            transition: all 0.4s;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .navbar-login-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #FFD700 0%, #FFC600 100%);
            opacity: 0;
            transition: all 0.4s;
            z-index: -1;
        }
        
        .navbar-login-btn:hover {
            color: white !important;
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
        }
        
        .navbar-login-btn:hover::before {
            opacity: 1;
        }
        
        .navbar-login-btn i {
            transition: all 0.3s;
            color: white;
        }
        
        .navbar-login-btn:hover i {
            transform: translateX(3px);
            color: white;
        }
        
        @media (max-width: 992px) {
            .navbar-brand-text {
                font-size: 1.2rem;
            }
            
            .navbar-login-btn {
                padding: 0.5rem 1.2rem;
            }
        }
        
        @media (max-width: 768px) {
            .navbar-logo {
                height: 40px;
            }
            
            .navbar-brand-text {
                font-size: 1.1rem;
            }
            
            .navbar-login-btn {
                font-size: 0.9rem;
                padding: 0.4rem 1rem;
            }
        }
        
        @media (max-width: 576px) {
            .navbar-logo {
                height: 35px;
            }
            
            .navbar-brand-text {
                font-size: 1rem;
            }
            
            .navbar-login-btn {
                padding: 0.3rem 0.8rem;
                font-size: 0.8rem;
            }
        }
        
        @media (max-width: 400px) {
            .navbar-brand-text {
                display: none;
            }
            
            .navbar-login-btn {
                padding: 0.3rem 0.7rem;
            }
            
            .navbar-login-btn i {
                margin-right: 0;
            }
            
            .navbar-login-btn span {
                display: none;
            }
        }
    </style>
</div>