<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        :root {
            --primary: #2e7d32;
            --primary-light: #4caf50;
            --primary-dark: #1b5e20;
            --accent: #8bc34a;
            --white: #ffffff;
            --light: #f1f8e9;
            --gray: #6c757d;
            --dark: #212529;
            --error: #dc3545;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light);
            color: var(--dark);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, rgba(76,175,80,0.1) 0%, rgba(241,248,233,1) 100%);
        }
        
        .login-container {
            display: flex;
            width: 900px;
            height: 500px;
            background-color: var(--white);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        /* Left Side - Branding */
        .login-brand {
            flex: 1;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 2rem;
            color: var(--white);
            position: relative;
            overflow: hidden;
        }
        
        .login-brand::before {
            content: '';
            position: absolute;
            bottom: -50px;
            left: -50px;
            width: 150px;
            height: 150px;
            background-color: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .login-brand::after {
            content: '';
            position: absolute;
            top: -30px;
            right: -30px;
            width: 100px;
            height: 100px;
            background-color: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        
        .brand-logo {
            width: 150px;
            height: 150px;
            margin-bottom: 1.5rem;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1;
        }
        
        .brand-logo img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        
        .brand-text {
            z-index: 1;
            text-align: center;
        }
        
        .brand-text h1 {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
        }
        
        .brand-text p {
            opacity: 0.9;
            font-weight: 300;
        }
        
        /* Right Side - Login Form */
        .login-form {
            flex: 1;
            padding: 3rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .form-header {
            margin-bottom: 2rem;
        }
        
        .form-header h2 {
            font-size: 1.8rem;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }
        
        .form-header p {
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .input-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .input-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .input-field-container {
            position: relative;
        }
        
        .input-field {
            width: 100%;
            padding: 0.8rem 2.5rem 0.8rem 2.5rem;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .input-field:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(46,125,50,0.1);
        }
        
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 0.9rem;
        }
        
        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            cursor: pointer;
            font-size: 0.9rem;
        }
        
        .login-btn {
            width: 100%;
            padding: 0.8rem;
            background: linear-gradient(to right, var(--primary), var(--primary-dark));
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
            position: relative;
        }
        
        .login-btn:hover {
            background: linear-gradient(to right, var(--primary-dark), var(--primary));
            box-shadow: 0 5px 15px rgba(46,125,50,0.3);
        }
        
        /* Error message style */
        .error-message {
            color: var(--error);
            font-size: 0.8rem;
            margin-top: 0.25rem;
            display: none;
        }
        
        .show-error {
            display: block;
        }
        
        .input-field.error {
            border-color: var(--error);
        }
        
        .input-field.error:focus {
            box-shadow: 0 0 0 3px rgba(220,53,69,0.1);
        }
        
        /* Alert message */
        .alert {
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border-radius: 0.25rem;
            font-size: 0.9rem;
        }
        
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
        
        .alert ul {
            margin-bottom: 0;
            padding-left: 1rem;
        }
        
        .alert li {
            margin-bottom: 0.25rem;
        }
        
        .alert li:last-child {
            margin-bottom: 0;
        }
        
        /* Remember me checkbox */
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .remember-me input {
            margin-right: 0.5rem;
            accent-color: var(--primary);
        }
        
        .remember-me label {
            font-size: 0.9rem;
            color: var(--gray);
            cursor: pointer;
        }
        
        /* Loading spinner */
        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: var(--white);
            animation: spin 1s ease-in-out infinite;
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }
        
        @keyframes spin {
            to { transform: translateY(-50%) rotate(360deg); }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                width: 90%;
                height: auto;
            }
            
            .login-brand {
                padding: 2rem 1rem;
            }
            
            .login-form {
                padding: 2rem;
            }
            
            .brand-logo {
                width: 100px;
                height: 100px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Branding -->
        <div class="login-brand">
            <div class="brand-logo">
                <img src="{{ asset('images/LOGO_YAYASAN.png') }}" alt="Logo Yayasan">
            </div>
            <div class="brand-text">
                <h1>Yayasan Ar-Royyan</h1>
                <p>Sistem Administrasi</p>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="login-form">
            <div class="form-header">
                <h2>Login Admin</h2>
                <p>Masukan akun Admin</p>
            </div>
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form method="POST" action="{{ route('admin.login.submit') }}" id="loginForm">
                @csrf
                <div class="input-group">
                    <label for="username">Username</label>
                    <div class="input-field-container">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="username" name="username" 
                               class="input-field @error('username') error @enderror" 
                               placeholder="Masukkan username admin" 
                               value="{{ old('username') }}" 
                               required autofocus>
                    </div>
                    @error('username')
                        <span class="error-message show-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="input-field-container">
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" 
                               class="input-field @error('password') error @enderror" 
                               placeholder="Masukkan password" 
                               required>
                        <i class="fas fa-eye toggle-password" id="togglePassword"></i>
                    </div>
                    @error('password')
                        <span class="error-message show-error">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember">Ingat Saya</label>
                </div>
                
                <button type="submit" class="login-btn" id="loginButton">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                    <div class="spinner" id="spinner"></div>
                </button>
            </form>
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Remove error class when user starts typing
        document.getElementById('username').addEventListener('input', function() {
            this.classList.remove('error');
            const errorElement = this.parentElement.parentElement.querySelector('.error-message');
            if (errorElement) {
                errorElement.classList.remove('show-error');
            }
        });
        
        document.getElementById('password').addEventListener('input', function() {
            this.classList.remove('error');
            const errorElement = this.parentElement.parentElement.querySelector('.error-message');
            if (errorElement) {
                errorElement.classList.remove('show-error');
            }
        });

        // Form submission with loading indicator
        document.getElementById('loginForm').addEventListener('submit', function() {
            const loginButton = document.getElementById('loginButton');
            const spinner = document.getElementById('spinner');
            
            loginButton.disabled = true;
            loginButton.querySelector('i').style.opacity = '0.5';
            spinner.style.display = 'block';
        });

        // Show any existing errors on page load
        document.addEventListener('DOMContentLoaded', function() {
            const errorFields = document.querySelectorAll('.input-field.error');
            errorFields.forEach(field => {
                const errorElement = field.parentElement.parentElement.querySelector('.error-message');
                if (errorElement) {
                    errorElement.classList.add('show-error');
                }
            });
        });
    </script>
</body>
</html>