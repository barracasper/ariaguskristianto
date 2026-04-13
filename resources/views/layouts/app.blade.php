<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IT Support Professional')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --neon-blue: #00f3ff;
            --neon-orange: #ff6b35;
            --dark-bg: #0a0e27;
            --card-bg: rgba(16, 20, 45, 0.95);
            --blue-glow: 0 0 10px rgba(0, 243, 255, 0.5);
            --orange-glow: 0 0 10px rgba(255, 107, 53, 0.5);
            
            /* ===== PENGATURAN JARAK GLOBAL ===== */
            --spacing-xs: 0.25rem;   /* 4px */
            --spacing-sm: 0.5rem;    /* 8px */
            --spacing-md: 1rem;      /* 16px */
            --spacing-lg: 1.5rem;    /* 24px */
            --spacing-xl: 2rem;      /* 32px */
            --spacing-2xl: 3rem;     /* 48px */
            --spacing-3xl: 4rem;     /* 64px */
            
            /* Jarak section */
            --section-padding-top: 40px;
            --section-padding-bottom: 60px;
            --hero-min-height: 20vh;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Space Grotesk', monospace;
            background: linear-gradient(135deg, #0a0e27 0%, #0f1235 50%, #0a0e27 100%);
            color: #fff;
            overflow-x: hidden;
            position: relative;
        }
        
        /* Animated Background */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(0, 243, 255, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(255, 107, 53, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }
        
        /* Grid Pattern */
        body::after {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: 
                linear-gradient(rgba(0, 243, 255, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 243, 255, 0.1) 1px, transparent 1px);
            background-size: 50px 50px;
            pointer-events: none;
            z-index: -1;
        }
        
        /* Navigation */
        .navbar {
            background: rgba(10, 14, 39, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 243, 255, 0.3);
            box-shadow: 0 0 20px rgba(0, 243, 255, 0.1);
            padding: var(--spacing-md) 0;
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-orange));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
            text-shadow: var(--blue-glow);
        }
        
        .nav-link {
            color: #fff !important;
            margin: 0 var(--spacing-sm);
            transition: all 0.3s ease;
            position: relative;
        }
        
        .nav-link::before {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-orange));
            transition: width 0.3s ease;
        }
        
        .nav-link:hover::before,
        .nav-link.active::before {
            width: 100%;
        }
        
        .nav-link:hover,
        .nav-link.active {
            color: var(--neon-blue) !important;
            text-shadow: var(--blue-glow);
        }
        
        /* Hero Section */
        .hero-section {
            min-height: var(--hero-min-height);
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding-top: var(--section-padding-top);
            padding-bottom: var(--section-padding-bottom);
        }
        
        /* ===== PENGATURAN JARAK SECTION ===== */
        .section {
            padding-top: var(--section-padding-top);
            padding-bottom: var(--section-padding-bottom);
        }
        
        .section-sm {
            padding-top: calc(var(--section-padding-top) / 2);
            padding-bottom: calc(var(--section-padding-bottom) / 2);
        }
        
        .section-lg {
            padding-top: calc(var(--section-padding-top) * 1.5);
            padding-bottom: calc(var(--section-padding-bottom) * 1.5);
        }
        
        /* ===== PENGATURAN JARAK TYPOGRAFI ===== */
        h1, .h1 {
            margin-bottom: var(--spacing-lg);
        }
        
        h2, .h2 {
            margin-bottom: var(--spacing-md);
        }
        
        h3, .h3 {
            margin-bottom: var(--spacing-md);
        }
        
        h4, .h4 {
            margin-bottom: var(--spacing-sm);
        }
        
        p, .paragraph {
            margin-bottom: var(--spacing-md);
        }
        
        /* ===== PENGATURAN JARAK CARD ===== */
        .card {
            background: var(--card-bg);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0, 243, 255, 0.2);
            border-radius: 15px;
            transition: all 0.3s ease;
            margin-bottom: var(--spacing-lg);
        }
        
        .card-body {
            padding: var(--spacing-lg);
        }
        
        .card:hover {
            transform: translateY(-5px);
            border-color: var(--neon-blue);
            box-shadow: 0 0 30px rgba(0, 243, 255, 0.2);
        }
        
        .card-title {
            color: var(--neon-blue);
            font-weight: 600;
            margin-bottom: var(--spacing-sm);
        }
        
        /* Progress bar */
        .progress {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            height: 8px;
        }
        
        .progress-bar {
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-orange));
            border-radius: 10px;
        }
        
        /* Buttons */
        .btn-neon-blue {
            background: linear-gradient(135deg, var(--neon-blue), #00b7ff);
            border: none;
            color: #fff;
            padding: var(--spacing-sm) var(--spacing-lg);
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 243, 255, 0.3);
            margin-right: var(--spacing-sm);
        }
        
        .btn-neon-blue:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(0, 243, 255, 0.5);
            color: #fff;
        }
        
        .btn-neon-orange {
            background: linear-gradient(135deg, var(--neon-orange), #ff4500);
            border: none;
            color: #fff;
            padding: var(--spacing-sm) var(--spacing-lg);
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(255, 107, 53, 0.3);
        }
        
        .btn-neon-orange:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(255, 107, 53, 0.5);
            color: #fff;
        }
        
        .btn-outline-neon {
            background: transparent;
            border: 2px solid var(--neon-blue);
            color: var(--neon-blue);
            padding: var(--spacing-sm) var(--spacing-lg);
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-outline-neon:hover {
            background: var(--neon-blue);
            color: #fff;
            box-shadow: var(--blue-glow);
        }
        
        /* Skill Badges */
        .skill-badge {
            background: rgba(0, 243, 255, 0.1);
            border: 1px solid var(--neon-blue);
            border-radius: 20px;
            padding: var(--spacing-sm) var(--spacing-lg);
            margin: var(--spacing-xs);
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .skill-badge:hover {
            background: var(--neon-blue);
            color: var(--dark-bg);
            transform: scale(1.05);
            box-shadow: var(--blue-glow);
        }
        
        /* Timeline Styling */
        .timeline-item {
            position: relative;
            padding-left: 30px;
            margin-bottom: var(--spacing-xl);
        }
        
        .timeline-item::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 2px;
            height: 100%;
            background: linear-gradient(180deg, var(--neon-blue), var(--neon-orange));
        }
        
        .timeline-dot {
            position: absolute;
            left: -5px;
            top: 20px;
            width: 12px;
            height: 12px;
            background: var(--neon-blue);
            border-radius: 50%;
            box-shadow: var(--blue-glow);
        }
        
        .timeline-item:last-child::before {
            height: 20px;
        }
        
        /* Form Controls */
        .form-control, .form-select {
            background: rgba(10, 14, 39, 0.8);
            border: 1px solid rgba(0, 243, 255, 0.3);
            color: #fff;
            border-radius: 10px;
            padding: var(--spacing-sm);
        }
        
        .form-control:focus, .form-select:focus {
            background: rgba(10, 14, 39, 0.9);
            border-color: var(--neon-blue);
            box-shadow: 0 0 15px rgba(0, 243, 255, 0.3);
            color: #fff;
        }
        
        .form-label {
            color: var(--neon-blue);
            font-weight: 500;
            margin-bottom: var(--spacing-xs);
        }
        
        /* Footer */
        footer {
            background: rgba(10, 14, 39, 0.95);
            border-top: 1px solid rgba(0, 243, 255, 0.3);
            padding: var(--spacing-xl) 0;
            margin-top: var(--spacing-2xl);
        }
        
        .social-icon {
            width: 45px;
            height: 45px;
            background: rgba(0, 243, 255, 0.1);
            border: 1px solid var(--neon-blue);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 var(--spacing-xs);
            transition: all 0.3s ease;
            color: var(--neon-blue);
            font-size: 1.2rem;
        }
        
        .social-icon:hover {
            background: var(--neon-blue);
            color: var(--dark-bg);
            transform: translateY(-5px);
            box-shadow: var(--blue-glow);
        }
        
        /* Hero Content */
        .hero-content h1 {
            font-size: 4rem;
            font-weight: 700;
            margin-bottom: var(--spacing-lg);
            animation: fadeInUp 1s ease;
        }
        
        .hero-content .neon-text {
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-orange));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            text-shadow: 0 0 20px rgba(0, 243, 255, 0.3);
        }
        
        .typing-text {
            font-size: 1.5rem;
            border-right: 3px solid var(--neon-blue);
            white-space: nowrap;
            overflow: hidden;
            display: inline-block;
            animation: blink 0.75s step-end infinite;
        }
        
        @keyframes blink {
            from, to { border-color: transparent; }
            50% { border-color: var(--neon-blue); }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        
        .float-animation {
            animation: float 3s ease-in-out infinite;
        }
        
        /* Particles */
        .particle {
            position: absolute;
            width: 2px;
            height: 2px;
            background: var(--neon-blue);
            border-radius: 50%;
            opacity: 0;
            animation: particleFloat 10s linear infinite;
        }
        
        @keyframes particleFloat {
            0% {
                opacity: 0;
                transform: translateY(0) translateX(0);
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                opacity: 0;
                transform: translateY(-100vh) translateX(50px);
            }
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: var(--dark-bg);
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--neon-blue);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--neon-orange);
        }
        
        /* ===== UTILITY CLASS UNTUK MENGATUR JARAK ===== */
        /* Margin */
        .m-0 { margin: 0 !important; }
        .m-xs { margin: var(--spacing-xs) !important; }
        .m-sm { margin: var(--spacing-sm) !important; }
        .m-md { margin: var(--spacing-md) !important; }
        .m-lg { margin: var(--spacing-lg) !important; }
        .m-xl { margin: var(--spacing-xl) !important; }
        
        /* Margin Top */
        .mt-0 { margin-top: 0 !important; }
        .mt-xs { margin-top: var(--spacing-xs) !important; }
        .mt-sm { margin-top: var(--spacing-sm) !important; }
        .mt-md { margin-top: var(--spacing-md) !important; }
        .mt-lg { margin-top: var(--spacing-lg) !important; }
        .mt-xl { margin-top: var(--spacing-xl) !important; }
        .mt-2xl { margin-top: var(--spacing-2xl) !important; }
        
        /* Margin Bottom */
        .mb-0 { margin-bottom: 0 !important; }
        .mb-xs { margin-bottom: var(--spacing-xs) !important; }
        .mb-sm { margin-bottom: var(--spacing-sm) !important; }
        .mb-md { margin-bottom: var(--spacing-md) !important; }
        .mb-lg { margin-bottom: var(--spacing-lg) !important; }
        .mb-xl { margin-bottom: var(--spacing-xl) !important; }
        .mb-2xl { margin-bottom: var(--spacing-2xl) !important; }
        
        /* Padding */
        .p-0 { padding: 0 !important; }
        .p-xs { padding: var(--spacing-xs) !important; }
        .p-sm { padding: var(--spacing-sm) !important; }
        .p-md { padding: var(--spacing-md) !important; }
        .p-lg { padding: var(--spacing-lg) !important; }
        .p-xl { padding: var(--spacing-xl) !important; }
        
        /* Padding Top */
        .pt-0 { padding-top: 0 !important; }
        .pt-xs { padding-top: var(--spacing-xs) !important; }
        .pt-sm { padding-top: var(--spacing-sm) !important; }
        .pt-md { padding-top: var(--spacing-md) !important; }
        .pt-lg { padding-top: var(--spacing-lg) !important; }
        .pt-xl { padding-top: var(--spacing-xl) !important; }
        
        /* Padding Bottom */
        .pb-0 { padding-bottom: 0 !important; }
        .pb-xs { padding-bottom: var(--spacing-xs) !important; }
        .pb-sm { padding-bottom: var(--spacing-sm) !important; }
        .pb-md { padding-bottom: var(--spacing-md) !important; }
        .pb-lg { padding-bottom: var(--spacing-lg) !important; }
        .pb-xl { padding-bottom: var(--spacing-xl) !important; }
        
        /* Gap untuk Flex/Grid */
        .gap-xs { gap: var(--spacing-xs) !important; }
        .gap-sm { gap: var(--spacing-sm) !important; }
        .gap-md { gap: var(--spacing-md) !important; }
        .gap-lg { gap: var(--spacing-lg) !important; }
        .gap-xl { gap: var(--spacing-xl) !important; }
        
        /* Responsive */
        @media (max-width: 768px) {
            :root {
                --section-padding-top: 40px;
                --section-padding-bottom: 40px;
                --hero-min-height: 50vh;
            }
            
            .hero-content h1 {
                font-size: 2rem;
            }
            
            .typing-text {
                font-size: 1rem;
                white-space: normal;
            }
            
            .card-body {
                padding: var(--spacing-md);
            }
        }
        
        @media (max-width: 576px) {
            :root {
                --spacing-lg: 1rem;
                --spacing-xl: 1.5rem;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Particles -->
    <div id="particles"></div>
    
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="fas fa-network-wired me-2"></i>IT Support Pro
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="fas fa-home"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">
                            <i class="fas fa-user"></i> About
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('resume') ? 'active' : '' }}" href="{{ route('resume') }}">
                            <i class="fas fa-file-alt"></i> Resume
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('portfolio*') ? 'active' : '' }}" href="{{ route('portfolio') }}">
                            <i class="fas fa-folder-open"></i> Portfolio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                            <i class="fas fa-envelope"></i> Contact
                        </a>
                    </li>
                    @auth
                        @if(Auth::user()->role == 'admin')
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="fas fa-tachometer-alt"></i> Admin
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="fas fa-lock"></i> Login
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0">&copy; {{ date('Y') }} IT Support Professional. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="social-links">
                        <a href="#" class="social-icon"><i class="fab fa-github"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });
        
        // Create particles
        function createParticles() {
            const particlesContainer = document.getElementById('particles');
            for (let i = 0; i < 50; i++) {
                const particle = document.createElement('div');
                particle.classList.add('particle');
                particle.style.left = Math.random() * 100 + '%';
                particle.style.animationDelay = Math.random() * 10 + 's';
                particle.style.animationDuration = 8 + Math.random() * 5 + 's';
                particle.style.background = Math.random() > 0.5 ? '#00f3ff' : '#ff6b35';
                particlesContainer.appendChild(particle);
            }
        }
        
        createParticles();
        
        // Typing animation
        const texts = ['IT Support Specialist', 'Network Engineer', 'System Administrator', 'Cybersecurity Expert'];
        let index = 0;
        let charIndex = 0;
        let isDeleting = false;
        
        function typeEffect() {
            const currentText = texts[index];
            const typingElement = document.querySelector('.typing-text');
            
            if (!typingElement) return;
            
            if (isDeleting) {
                typingElement.textContent = currentText.substring(0, charIndex - 1);
                charIndex--;
            } else {
                typingElement.textContent = currentText.substring(0, charIndex + 1);
                charIndex++;
            }
            
            if (!isDeleting && charIndex === currentText.length) {
                isDeleting = true;
                setTimeout(typeEffect, 2000);
                return;
            }
            
            if (isDeleting && charIndex === 0) {
                isDeleting = false;
                index = (index + 1) % texts.length;
                setTimeout(typeEffect, 500);
                return;
            }
            
            setTimeout(typeEffect, isDeleting ? 50 : 100);
        }
        
        setTimeout(typeEffect, 1000);
    </script>
    
    @stack('scripts')
</body>
</html>