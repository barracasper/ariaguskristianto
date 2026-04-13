@extends('layouts.app')

@section('title', 'Contact - IT Support')

@section('content')

<section class="hero-section" style="min-height: 40vh; padding: 100px 0;">
<div class="container">
<div class="container py-5">
    <div class="row text-center mb-5" data-aos="fade-down">
        <div class="col-md-12">
            <h1 class="neon-text">Get In Touch</h1>
            <p class="text-muted">Have a project? Let's discuss!</p>
        </div>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <div class="row">
        <div class="col-lg-5 mb-4" data-aos="fade-right">
            <div class="card p-4">
                <h4 style="color: var(--neon-orange);">Contact Information</h4>
                <hr style="border-color: var(--neon-blue);">
                
                <div class="mb-4">
                    <i class="fas fa-map-marker-alt fa-2x mb-2" style="color: var(--neon-blue);"></i>
                    <h6>Location</h6>
                    <p class="text-muted">Jakarta, Indonesia</p>
                </div>
                
                <div class="mb-4">
                    <i class="fas fa-phone fa-2x mb-2" style="color: var(--neon-blue);"></i>
                    <h6>Phone</h6>
                    <p class="text-muted">+62 811 8850 565</p>
                </div>
                
                <div class="mb-4">
                    <i class="fas fa-envelope fa-2x mb-2" style="color: var(--neon-blue);"></i>
                    <h6>Email</h6>
                    <p class="text-muted">ariaguskristianto@gmail.com</p>
                </div>
                
                <div>
                    <i class="fas fa-clock fa-2x mb-2" style="color: var(--neon-blue);"></i>
                    <h6>Support Hours</h6>
                    <p class="text-muted">Monday - Friday: 24/7<br>Weekend: Emergency Only</p>
                </div>
            </div>
        </div>
        
        <div class="col-lg-7" data-aos="fade-left">
            <div class="card p-4">
                <h4 style="color: var(--neon-orange);">Send a Message</h4>
                <hr style="border-color: var(--neon-blue);">
                
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">
                            <i class="fas fa-user"></i> Your Name *
                        </label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">
                            <i class="fas fa-envelope"></i> Email Address *
                        </label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" 
                               id="email" name="email" value="{{ old('email') }}" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="subject" class="form-label">
                            <i class="fas fa-tag"></i> Subject *
                        </label>
                        <select class="form-select @error('subject') is-invalid @enderror" id="subject" name="subject" required>
                            <option value="">Select subject</option>
                            <option value="Technical Support">Technical Support</option>
                            <option value="Project Collaboration">Project Collaboration</option>
                            <option value="Consultation">Consultation</option>
                            <option value="Other">Other</option>
                        </select>
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">
                            <i class="fas fa-comment"></i> Message *
                        </label>
                        <textarea class="form-control @error('message') is-invalid @enderror" 
                                  id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <button type="submit" class="btn btn-neon-blue w-100">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection