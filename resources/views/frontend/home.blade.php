@extends('layouts.app')

@section('title', 'IT Support Professional')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 hero-content" data-aos="fade-right">
                <div class="mb-4">
                    <span class="skill-badge" style="background: rgba(255,107,53,0.2); border-color: var(--neon-orange);">
                        <i class="fas fa-shield-alt"></i> 24/7 IT Support
                    </span>
                </div>
                <h1>
                    <span class="neon-text">IT Support</span><br>
                    Professional
                </h1>
                <div class="mb-4">
                    <span class="typing-text"></span>
                </div>
                <p class="lead mb-4" style="color: #ccc;">
                    Providing enterprise-level IT solutions with cutting-edge technology and 24/7 support.
                </p>
                <div class="d-flex gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-neon-blue">
                        <i class="fas fa-headset"></i> Get Support
                    </a>
                    <a href="{{ route('portfolio') }}" class="btn btn-outline-neon">
                        <i class="fas fa-eye"></i> View Projects
                    </a>
                </div>
            </div>
            <div class="col-lg-5 text-center" data-aos="fade-left">
                <div class="float-animation">
                    <i class="fas fa-network-wired" style="font-size: 200px; color: rgba(0,243,255,0.2);"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="container py-5">
    <div class="row text-center mb-5">
        <div class="col-md-12" data-aos="fade-up">
            <h2 class="neon-text">Our Services</h2>
            <p class="text-muted">Comprehensive IT solutions tailored to your needs</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-laptop-code fa-3x mb-3" style="color: var(--neon-blue);"></i>
                <h5 class="card-title">Technical Support</h5>
                <p>24/7 technical assistance for hardware, software, and network issues.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-shield-alt fa-3x mb-3" style="color: var(--neon-orange);"></i>
                <h5 class="card-title">Cybersecurity</h5>
                <p>Protect your business from threats with advanced security solutions.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-cloud-upload-alt fa-3x mb-3" style="color: var(--neon-blue);"></i>
                <h5 class="card-title">Cloud Solutions</h5>
                <p>Migrate and manage your infrastructure on the cloud efficiently.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="container py-5">
    <div class="row text-center">
        <div class="col-md-3 mb-4" data-aos="zoom-in">
            <div class="card p-4">
                <h2 class="neon-text" style="font-size: 3rem;">500+</h2>
                <p>Projects Completed</p>
            </div>
        </div>
        <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="100">
            <div class="card p-4">
                <h2 class="neon-text" style="font-size: 3rem;">100+</h2>
                <p>Happy Clients</p>
            </div>
        </div>
        <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="200">
            <div class="card p-4">
                <h2 class="neon-text" style="font-size: 3rem;">24/7</h2>
                <p>Support Available</p>
            </div>
        </div>
        <div class="col-md-3 mb-4" data-aos="zoom-in" data-aos-delay="300">
            <div class="card p-4">
                <h2 class="neon-text" style="font-size: 3rem;">99.9%</h2>
                <p>Uptime Guarantee</p>
            </div>
        </div>
    </div>
</section>

<!-- Latest Projects -->
@if(isset($portfolios) && $portfolios->count() > 0)
<section class="container py-5">
    <div class="row text-center mb-5">
        <div class="col-md-12" data-aos="fade-up">
            <h2 class="neon-text">Latest Projects</h2>
            <p class="text-muted">Check out our recent work</p>
        </div>
    </div>
    <div class="row">
        @foreach($portfolios as $portfolio)
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="card h-100">
                @if($portfolio->featured_image)
                    <img src="{{ asset('storage/' . $portfolio->featured_image) }}" 
                         class="card-img-top" 
                         alt="{{ $portfolio->title }}"
                         style="height: 200px; object-fit: cover;">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $portfolio->title }}</h5>
                    <p class="card-text">{{ Str::limit($portfolio->description, 100) }}</p>
                    <div class="mb-3">
                        @foreach(explode(',', $portfolio->technologies) as $tech)
                            <span class="skill-badge" style="font-size: 0.75rem; padding: 4px 12px;">{{ trim($tech) }}</span>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('portfolio.show', $portfolio->id) }}" class="btn btn-outline-neon w-100">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endif
@endsection