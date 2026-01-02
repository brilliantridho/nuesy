<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Nuesy') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts - Poppins for futuristic look -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #6C63FF;
            --secondary-color: #4A00E0;
            --accent-color: #00F5A0;
            --dark-color: #1A1A2E;
            --light-color: #F8F9FA;
            --gradient-primary: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            --gradient-accent: linear-gradient(135deg, var(--accent-color), #00C9FF);
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: 1px solid rgba(255, 255, 255, 0.3);
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.15);
            --card-shadow: 0 10px 20px rgba(0,0,0,0.1);
            --transition: all 0.3s ease;
            --border-radius: 16px;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(45deg, #f3f4f6, #eef2f3);
            background-attachment: fixed;
            color: var(--dark-color);
            min-height: 100vh;
        }

        /* Glassmorphism Card */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: var(--border-radius);
            border: var(--glass-border);
            box-shadow: var(--glass-shadow);
            transition: var(--transition);
        }

        .glass-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        /* Navbar Modernization */
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .nav-link {
            font-weight: 500;
            color: var(--dark-color) !important;
            transition: var(--transition);
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background: var(--gradient-primary);
            transition: var(--transition);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Buttons */
        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            border-radius: 50px;
            padding: 10px 25px;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(108, 99, 255, 0.3);
            transition: var(--transition);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(108, 99, 255, 0.4);
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
        }

        /* Form Elements */
        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid rgba(0,0,0,0.1);
            padding: 12px 15px;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.9);
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(108, 99, 255, 0.2);
            border-color: var(--primary-color);
        }

        /* Badges */
        .badge {
            padding: 8px 12px;
            border-radius: 50px;
            font-weight: 500;
        }

        .badge-primary {
            background: var(--gradient-primary);
            color: white;
        }
        
        /* Section Title Styles */
        .section-title {
            position: relative;
            font-weight: 700;
            margin-bottom: 1.5rem;
            color: var(--primary-color);
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 50px;
            height: 4px;
            background: var(--gradient-accent);
            border-radius: 2px;
        }
        
        /* Food Card Styles */
        .food-card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            overflow: hidden;
            height: 100%;
            border: none;
        }
        
        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--glow-effect), var(--card-shadow);
        }
        
        /* Nutrient Card Styles */
        .nutrient-card {
            background: var(--card-bg);
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            z-index: 1;
            height: 100%;
        }
        
        .nutrient-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--glow-effect), var(--card-shadow);
        }
        
        .nutrient-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-accent);
            z-index: 2;
        }
        
        .icon-circle {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-bottom: 1rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }
        
        .nutrient-unit {
            display: inline-block;
            background: var(--gradient-primary);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-bottom: 1rem;
        }
        
        .nutrient-desc {
            color: var(--text-secondary);
            margin-bottom: 1rem;
            font-size: 0.9rem;
            line-height: 1.6;
        }
        
        .nutrient-benefits .badge {
            background: var(--gradient-accent);
            color: var(--dark-color);
            margin-right: 0.5rem;
            padding: 0.5rem 1rem;
            font-weight: 500;
            border-radius: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        
        .navbar {
            background: var(--gradient-primary) !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            background: var(--gradient-accent);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: 1px;
        }
        
        .nav-link {
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 1px;
            padding: 0.5rem 1rem;
            margin: 0 0.2rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }
        
        .food-card {
            background: var(--card-bg);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            margin-bottom: 1.5rem;
        }
        
        .food-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }
        
        .food-card img {
            height: 200px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .food-card:hover img {
            transform: scale(1.05);
        }
        
        .nutrient-badge {
            margin-right: 5px;
            margin-bottom: 5px;
            background: var(--gradient-primary);
            border: none;
            padding: 0.4rem 0.8rem;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nutrient-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(74, 0, 224, 0.3);
        }
        
        .hero-section {
            background: var(--gradient-primary);
            color: white;
            padding: 4rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 50px 50px;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            pointer-events: none;
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            border: none;
            border-radius: 50px;
            padding: 0.6rem 1.5rem;
            font-weight: 500;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(74, 0, 224, 0.3);
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(74, 0, 224, 0.4);
        }
        
        .section-title {
            position: relative;
            margin-bottom: 2rem;
            font-weight: 700;
            display: inline-block;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -10px;
            width: 50px;
            height: 4px;
            background: var(--gradient-accent);
            border-radius: 2px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-leaf me-2"></i>Nuesy
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('foods.*') ? 'active' : '' }}" href="{{ route('foods.index') }}">
                            <i class="fas fa-apple-alt me-1"></i> Makanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('nutrients.*') ? 'active' : '' }}" href="{{ route('nutrients.index') }}">
                            <i class="fas fa-flask me-1"></i> Nutrisi
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="mt-5">
        <div class="footer-top" style="background: var(--gradient-primary); border-radius: 50px 50px 0 0; padding: 3rem 0;">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <h4 class="text-white fw-bold mb-4">
                            <i class="fas fa-leaf me-2"></i>Nuesy
                        </h4>
                        <p class="text-white opacity-75">Temukan makanan berdasarkan nutrisi yang Anda butuhkan untuk hidup lebih sehat dan berenergi.</p>
                        <div class="d-flex mt-4">
                            <a href="#" class="me-3 text-white"><i class="fab fa-facebook-f fa-lg"></i></a>
                            <a href="#" class="me-3 text-white"><i class="fab fa-twitter fa-lg"></i></a>
                            <a href="#" class="me-3 text-white"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                        <h5 class="text-white fw-bold mb-4">Navigasi</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="{{ route('home') }}" class="text-white text-decoration-none opacity-75 hover-opacity-100">Beranda</a></li>
                            <li class="mb-2"><a href="{{ route('foods.index') }}" class="text-white text-decoration-none opacity-75 hover-opacity-100">Makanan</a></li>
                            <li class="mb-2"><a href="{{ route('nutrients.index') }}" class="text-white text-decoration-none opacity-75 hover-opacity-100">Nutrisi</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                        <h5 class="text-white fw-bold mb-4">Kategori Makanan</h5>
                        <ul class="list-unstyled">
                            <li class="mb-2"><a href="#" class="text-white text-decoration-none opacity-75 hover-opacity-100">Buah-buahan</a></li>
                            <li class="mb-2"><a href="#" class="text-white text-decoration-none opacity-75 hover-opacity-100">Sayuran</a></li>
                            <li class="mb-2"><a href="#" class="text-white text-decoration-none opacity-75 hover-opacity-100">Protein Hewani</a></li>
                            <li class="mb-2"><a href="#" class="text-white text-decoration-none opacity-75 hover-opacity-100">Kacang-kacangan</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <h5 class="text-white fw-bold mb-4">Berlangganan</h5>
                        <p class="text-white opacity-75">Dapatkan info terbaru tentang nutrisi dan makanan sehat.</p>
                        <div class="input-group mt-3">
                            <input type="email" class="form-control" placeholder="Email Anda" style="border-radius: 50px 0 0 50px;">
                            <button class="btn btn-light px-3" type="button" style="border-radius: 0 50px 50px 0;"><i class="fas fa-paper-plane"></i></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom py-3" style="background-color: var(--dark-color);">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6 text-center text-md-start">
                        <p class="text-white mb-0">&copy; {{ date('Y') }} Nuesy. All rights reserved.</p>
                    </div>
                    <div class="col-md-6 text-center text-md-end mt-3 mt-md-0">
                        <a href="#" class="text-white text-decoration-none me-3">Kebijakan Privasi</a>
                        <a href="#" class="text-white text-decoration-none">Syarat & Ketentuan</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS (Animate On Scroll) Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS animation library
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true
            });
            
            // Add hover effect class for footer links
            document.querySelectorAll('.hover-opacity-100').forEach(function(element) {
                element.addEventListener('mouseenter', function() {
                    this.style.opacity = '1';
                    this.style.transform = 'translateX(5px)';
                });
                element.addEventListener('mouseleave', function() {
                    this.style.opacity = '0.75';
                    this.style.transform = 'translateX(0)';
                });
            });
        });
    </script>
    
    <style>
        /* Additional animations and transitions */
        .hover-opacity-100 {
            transition: all 0.3s ease;
        }
        
        /* Pulse animation for the brand logo */
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
        
        .navbar-brand i {
            animation: pulse 2s infinite;
        }
        
        /* Smooth page transitions */
        body {
            animation: fadeIn 0.5s ease-in-out;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        /* Floating animation for cards */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        .floating {
            animation: float 6s ease-in-out infinite;
        }
    </style>
</body>
</html>