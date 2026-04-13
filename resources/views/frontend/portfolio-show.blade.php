@extends('layouts.app')

@section('title', $portfolio->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12 mb-4" data-aos="fade-up">
            <a href="{{ route('portfolio') }}" class="btn btn-outline-neon">
                <i class="fas fa-arrow-left"></i> Back to Portfolio
            </a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8" data-aos="fade-right">
            @if($portfolio->featured_image)
                <img src="{{ asset('storage/' . $portfolio->featured_image) }}" 
                     class="img-fluid rounded mb-4" 
                     style="border: 2px solid var(--neon-blue);"
                     alt="{{ $portfolio->title }}">
            @endif
            
            <h1 class="neon-text mb-4">{{ $portfolio->title }}</h1>
            
            <div class="card p-4 mb-4">
                <h4 style="color: var(--neon-orange);">Project Description</h4>
                <p>{{ $portfolio->description }}</p>
            </div>
            
            <div class="card p-4 mb-4">
                <h4 style="color: var(--neon-orange);">Technologies Used</h4>
                <div class="mt-3">
                    @foreach(explode(',', $portfolio->technologies) as $tech)
                        <span class="skill-badge">{{ trim($tech) }}</span>
                    @endforeach
                </div>
            </div>
            
            @if($portfolio->images->count() > 0)
            <div class="card p-4">
                <h4 style="color: var(--neon-orange);">Project Gallery</h4>
                <div class="row mt-3">
                    @foreach($portfolio->images as $image)
                    <div class="col-md-4 mb-3">
                        <img src="{{ asset('storage/' . $image->image_path) }}" 
                             class="img-fluid rounded" 
                             style="border: 1px solid var(--neon-blue); cursor: pointer;"
                             alt="Gallery image">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        
        <div class="col-md-4" data-aos="fade-left">
            <div class="card p-4">
                <h4 style="color: var(--neon-orange);">Project Links</h4>
                @if($portfolio->project_url)
                    <a href="{{ $portfolio->project_url }}" target="_blank" class="btn btn-neon-blue w-100 mb-3">
                        <i class="fas fa-external-link-alt"></i> Live Demo
                    </a>
                @endif
                @if($portfolio->github_url)
                    <a href="{{ $portfolio->github_url }}" target="_blank" class="btn btn-outline-neon w-100">
                        <i class="fab fa-github"></i> GitHub Repository
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection