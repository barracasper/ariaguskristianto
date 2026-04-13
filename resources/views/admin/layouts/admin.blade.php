<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - IT Support | @yield('title')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --neon-blue: #00f3ff;
            --neon-orange: #ff6b35;
            --dark-bg: #0a0e27;
            --card-bg: #1a1f3e;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0a0e27 0%, #0f1235 100%);
            color: #fff;
        }
        
        /* Sidebar */
        .sidebar {
            background: rgba(10, 14, 39, 0.95);
            backdrop-filter: blur(10px);
            min-height: 100vh;
            border-right: 1px solid rgba(0, 243, 255, 0.3);
        }
        
        .sidebar .nav-link {
            color: #fff;
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(0, 243, 255, 0.1);
            color: var(--neon-blue);
            border-left: 3px solid var(--neon-blue);
        }
        
        .sidebar .nav-link.active {
            background: rgba(0, 243, 255, 0.15);
            color: var(--neon-blue);
            border-left: 3px solid var(--neon-blue);
        }
        
        .sidebar .nav-link i {
            width: 25px;
            margin-right: 10px;
        }
        
        /* Cards */
        .card {
            background: var(--card-bg);
            border: 1px solid rgba(0, 243, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.3);
        }
        
        .card-header {
            background: rgba(0, 243, 255, 0.05);
            border-bottom: 1px solid rgba(0, 243, 255, 0.2);
            padding: 15px 20px;
        }
        
        .card-header h6 {
            color: var(--neon-blue);
            font-weight: 600;
        }
        
        /* Tables */
        .table {
            color: #fff;
        }
        
        .table-bordered {
            border-color: rgba(0, 243, 255, 0.2);
        }
        
        .table thead th {
            background: rgba(0, 243, 255, 0.1);
            border-color: rgba(0, 243, 255, 0.2);
            color: var(--neon-blue);
        }
        
        .table tbody td {
            border-color: rgba(0, 243, 255, 0.1);
        }
        
        .table-hover tbody tr:hover {
            background: rgba(0, 243, 255, 0.05);
        }
        
        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--neon-blue), #00b7ff);
            border: none;
            color: #fff;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #00b7ff, var(--neon-blue));
            transform: translateY(-2px);
        }
        
        .btn-warning {
            background: linear-gradient(135deg, #ffc107, #ff9800);
            border: none;
            color: #000;
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #dc3545, #c82333);
            border: none;
        }
        
        .btn-info {
            background: linear-gradient(135deg, #17a2b8, #138496);
            border: none;
        }
        
        /* Forms */
        .form-control, .form-select {
            background: rgba(10, 14, 39, 0.8);
            border: 1px solid rgba(0, 243, 255, 0.3);
            color: #fff;
            border-radius: 10px;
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
        }
        
        /* Badges */
        .badge.bg-success {
            background: linear-gradient(135deg, #28a745, #20c997);
        }
        
        .badge.bg-warning {
            background: linear-gradient(135deg, #ffc107, #ff9800);
            color: #000;
        }
        
        /* Progress */
        .progress {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }
        
        .progress-bar {
            background: linear-gradient(90deg, var(--neon-blue), var(--neon-orange));
            border-radius: 10px;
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
        
        /* Navbar */
        .navbar-dark.bg-dark {
            background: rgba(10, 14, 39, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 243, 255, 0.3);
        }
        
        /* Border Left Colors */
        .border-left-primary { border-left: 4px solid var(--neon-blue) !important; }
        .border-left-success { border-left: 4px solid #28a745 !important; }
        .border-left-info { border-left: 4px solid #17a2b8 !important; }
        .border-left-warning { border-left: 4px solid #ffc107 !important; }
        .border-left-danger { border-left: 4px solid #dc3545 !important; }
        .border-left-dark { border-left: 4px solid #343a40 !important; }
        
        /* Text Colors */
        .text-primary { color: var(--neon-blue) !important; }
        .text-gray-800 { color: #e0e0e0 !important; }
        .text-gray-300 { color: #a0a0a0 !important; }
        .text-xs { font-size: 0.75rem; }
        
        .font-weight-bold { font-weight: 700; }
        .h5, .h6 { font-weight: 600; }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar px-0">
                <div class="position-sticky pt-3">
                    <!-- Logo -->
                    <div class="text-center mb-4 pb-3 border-bottom border-primary">
                        <h4 style="color: var(--neon-blue);">
                            <i class="fas fa-network-wired me-2"></i>IT Support
                        </h4>
                        <p class="small text-muted mb-0">Admin Panel</p>
                    </div>
                    
                    <!-- Navigation Menu -->
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
                               href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.educations.*') ? 'active' : '' }}" 
                               href="{{ route('admin.educations.index') }}">
                                <i class="fas fa-graduation-cap"></i> Pendidikan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.experiences.*') ? 'active' : '' }}" 
                               href="{{ route('admin.experiences.index') }}">
                                <i class="fas fa-briefcase"></i> Pengalaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.skills.*') ? 'active' : '' }}" 
                               href="{{ route('admin.skills.index') }}">
                                <i class="fas fa-code"></i> Skills
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.certifications.*') ? 'active' : '' }}" 
                               href="{{ route('admin.certifications.index') }}">
                                <i class="fas fa-certificate"></i> Sertifikasi
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.portfolios.*') ? 'active' : '' }}" 
                               href="{{ route('admin.portfolios.index') }}">
                                <i class="fas fa-folder-open"></i> Portofolio
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.about.*') ? 'active' : '' }}" 
                               href="{{ route('admin.about.edit') }}">
                                <i class="fas fa-user"></i> About Me
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" 
                               href="{{ route('admin.messages.index') }}">
                                <i class="fas fa-envelope"></i> Messages
                                @php
                                    $unreadCount = App\Models\Contact::where('is_read', false)->count();
                                @endphp
                                @if($unreadCount > 0)
                                    <span class="badge bg-danger rounded-pill ms-2">{{ $unreadCount }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('home') }}" target="_blank">
                                <i class="fas fa-globe"></i> View Website
                            </a>
                        </li>
                        <li class="nav-item mt-3">
                            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                @csrf
                                <button type="submit" class="nav-link text-danger" style="background: none; border: none; width: 100%; text-align: left;">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
                <!-- Top Navbar -->
                <nav class="navbar navbar-dark bg-dark mb-4 mt-2 rounded">
                    <div class="container-fluid">
                        <span class="navbar-text">
                            <i class="fas fa-user-shield me-2"></i> Welcome, {{ Auth::user()->name }}
                        </span>
                        <div class="d-flex">
                            <span class="badge bg-primary me-2">
                                <i class="fas fa-clock"></i> {{ now()->format('d/m/Y H:i') }}
                            </span>
                        </div>
                    </div>
                </nav>
                
                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
        
        // Confirm delete
        $('form').on('submit', function(e) {
            if ($(this).find('button[type="submit"]').hasClass('btn-danger')) {
                if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    e.preventDefault();
                }
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>