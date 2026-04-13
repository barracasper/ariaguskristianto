@extends('layouts.app')

@section('title', 'Welcome Ari Agus Kristianto')

@section('content')
<style>
    :root {
        --neon-blue: #00f3ff;
        --neon-orange: #ff6b35;
        --dark-bg: #0a0e27;
    }
    
    .login-container {
        min-height: calc(100vh - 200px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 120px 20px;
    }
    
    .login-card {
        background: rgba(16, 20, 45, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(0, 243, 255, 0.3);
        border-radius: 20px;
        box-shadow: 0 0 50px rgba(0, 243, 255, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 0 60px rgba(0, 243, 255, 0.2);
    }
    
    .login-header {
        background: linear-gradient(135deg, rgba(0, 243, 255, 0.1), rgba(255, 107, 53, 0.1));
        border-bottom: 1px solid rgba(0, 243, 255, 0.3);
        padding: 50px 30px;
        text-align: center;
    }
    
    .login-header h4 {
        color: var(--neon-blue);
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }
    
    .login-header h4 i {
        margin-right: 10px;
        color: var(--neon-orange);
    }
    
    .login-header p {
        color: #888;
        margin: 10px 0 0;
        font-size: 0.85rem;
    }
    
    .login-body {
        padding: 30px;
    }
    
    .form-label {
        color: var(--neon-blue);
        font-weight: 500;
        margin-bottom: 8px;
    }
    
    .form-label i {
        margin-right: 8px;
        color: var(--neon-orange);
    }
    
    .input-group-custom {
        background: rgba(10, 14, 39, 0.8);
        border: 1px solid rgba(0, 243, 255, 0.3);
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .input-group-custom:focus-within {
        border-color: var(--neon-blue);
        box-shadow: 0 0 15px rgba(0, 243, 255, 0.3);
    }
    
    .input-group-custom .input-group-text {
        background: transparent;
        border: none;
        color: var(--neon-blue);
        padding: 12px 15px;
    }
    
    .input-group-custom .form-control {
        background: transparent;
        border: none;
        color: #fff;
        padding: 12px 15px 12px 0;
        box-shadow: none;
    }
    
    .input-group-custom .form-control:focus {
        background: transparent;
        color: #fff;
        box-shadow: none;
        outline: none;
    }
    
    .input-group-custom .form-control::placeholder {
        color: rgba(255, 255, 255, 0.4);
    }
    
    .form-check-input {
        background-color: rgba(10, 14, 39, 0.8);
        border: 1px solid rgba(0, 243, 255, 0.3);
    }
    
    .form-check-input:checked {
        background-color: var(--neon-blue);
        border-color: var(--neon-blue);
    }
    
    .form-check-label {
        color: #ccc;
        font-size: 0.9rem;
    }
    
    .btn-login {
        background: linear-gradient(135deg, var(--neon-blue), #00b7ff);
        border: none;
        color: #fff;
        padding: 12px 30px;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
        transition: all 0.3s ease;
        box-shadow: 0 0 15px rgba(0, 243, 255, 0.3);
    }
    
    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 0 25px rgba(0, 243, 255, 0.5);
        background: linear-gradient(135deg, #00b7ff, var(--neon-blue));
        color: #fff;
    }
    
    .btn-login:active {
        transform: translateY(0);
    }
    
    .forgot-link {
        color: var(--neon-orange);
        text-decoration: none;
        font-size: 0.85rem;
        transition: all 0.3s ease;
    }
    
    .forgot-link:hover {
        color: var(--neon-blue);
        text-decoration: underline;
    }
    
    .alert-custom {
        background: rgba(220, 53, 69, 0.2);
        border: 1px solid rgba(220, 53, 69, 0.5);
        border-radius: 12px;
        color: #ff6b6b;
        font-size: 0.85rem;
        padding: 12px 15px;
        margin-bottom: 20px;
    }
    
    .alert-custom i {
        margin-right: 8px;
    }
    
    /* Animasi fade in */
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
    
    .login-card {
        animation: fadeInUp 0.6s ease;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .login-body {
            padding: 20px;
        }
        
        .login-header {
            padding: 20px;
        }
        
        .login-header h4 {
            font-size: 1.2rem;
        }
    }
</style>

<div class="login-container">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="login-card">
                    <div class="login-header">
                        <h4>
                            <i class="fas fa-network-wired"></i> 
                            IT Support Pro
                        </h4>
                        <p>Silakan login untuk mengakses admin panel</p>
                    </div>
                    
                    <div class="login-body">
                        @if($errors->any())
                            <div class="alert-custom">
                                <i class="fas fa-exclamation-triangle"></i>
                                {{ $errors->first() }}
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            
                            <div class="mb-4">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope"></i> Email Address
                                </label>
                                <div class="input-group-custom d-flex">
                                    <span class="input-group-text">
                                        <i class="fas fa-envelope"></i>
                                    </span>
                                    <input id="email" type="email" 
                                           class="form-control @error('email') is-invalid @enderror" 
                                           name="email" 
                                           value="{{ old('email') }}" 
                                           placeholder="admin@example.com"
                                           required autocomplete="email" autofocus>
                                </div>
                                @error('email')
                                    <small class="text-danger mt-1 d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </small>
                                @enderror
                            </div>
                            
                            <div class="mb-4">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock"></i> Password
                                </label>
                                <div class="input-group-custom d-flex">
                                    <span class="input-group-text">
                                        <i class="fas fa-key"></i>
                                    </span>
                                    <input id="password" type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           name="password" 
                                           placeholder="••••••••"
                                           required autocomplete="current-password">
                                </div>
                                @error('password')
                                    <small class="text-danger mt-1 d-block">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </small>
                                @enderror
                            </div>
                            
                            <div class="mb-4 d-flex justify-content-between align-items-center">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        <i class="fas fa-save"></i> Remember Me
                                    </label>
                                </div>
                                
                                @if (Route::has('password.request'))
                                    <a class="forgot-link" href="{{ route('password.request') }}">
                                        <i class="fas fa-question-circle"></i> Forgot Password?
                                    </a>
                                @endif
                            </div>
                            
                            <button type="submit" class="btn btn-login">
                                <i class="fas fa-sign-in-alt me-2"></i> Login
                            </button>
                        </form>
                        
                        <div class="text-center mt-4 pt-3 border-top" style="border-color: rgba(0, 243, 255, 0.2) !important;">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt"></i> Secure Admin Access Only
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection