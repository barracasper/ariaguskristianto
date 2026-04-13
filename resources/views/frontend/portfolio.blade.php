@extends('layouts.app')

@section('title', 'Portfolio - IT Projects')

@section('content')
<section class="hero-section" style="min-height: 40vh; padding: 100px 0;">
    <div class="container">
    <div class="row text-center" data-aos="fade-down">
        <div class="col-md-12">
    <h1 class="neon-text">My Portfolio</h1>
    <p class="text-muted">Showcasing my best IT projects</p>
        </div>
    </div>
       
    <div class="row">
        @forelse($portfolios as $portfolio)
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
            <div class="card h-100">
                @if($portfolio->featured_image)
                    <img src="{{ asset('storage/' . $portfolio->featured_image) }}" 
                         class="card-img-top" 
                         alt="{{ $portfolio->title }}"
                         style="height: 220px; object-fit: cover;">
                @else
                    <div style="height: 220px; background: linear-gradient(135deg, var(--neon-blue), var(--neon-orange)); display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-code fa-4x text-white"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $portfolio->title }}</h5>
                    <p class="card-text">{{ Str::limit($portfolio->description, 100) }}</p>
                    <div class="mb-3">
                        <strong>Technologies:</strong>
                        <div class="mt-2">
                            @foreach(explode(',', $portfolio->technologies) as $tech)
                                <span class="skill-badge" style="font-size: 0.7rem; padding: 3px 10px;">{{ trim($tech) }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent">
                    <a href="{{ route('portfolio.show', $portfolio->id) }}" class="btn btn-neon-blue w-100">
                        View Details <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-md-12">
            <div class="alert alert-info text-center">
                <i class="fas fa-folder-open fa-2x mb-3 d-block"></i>
                No portfolio items added yet.
            </div>
        </div>
        @endforelse
    </div>
    
    <div class="row mt-4">
        <div class="col-md-12">
            {{ $portfolios->links() }}
        </div>
    </div>
</div>
@endsection