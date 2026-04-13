@extends('layouts.app')

@section('title', 'About Me - IT Support Professional')

@section('content')
<!-- Hero Section 
<section class="hero-section" style="min-height: 40vh; padding: 20px 0;">
    <div class="container">
    <div class="row text-center" data-aos="fade-down">

    <h1 class="neon-text" style="font-size: 3rem;">About Me</h1>
    <p class="lead text-muted">Get to know me better</p>
    </div>
    </div>
</section>
-->

<section class="hero-section" style="min-height: 100vh; padding: 100px 0;">
    <div class="container">
    <div class="row text-left" data-aos="fade-down">
            <div class="col-md-12">
    <h1 class="mb-5">About Me</h1>
    </div>
    </div>
<!-- Profile Section -->

<section class="container" style="padding-top: 20px;">
    <div class="row align-items-center">
        <div class="col-lg-5 text-center mb-4 mb-lg-0" data-aos="fade-right">
            <div class="position-relative d-inline-block">
                @if(isset($about) && $about && $about->profile_image)
                    <img src="{{ asset('storage/' . $about->profile_image) }}" 
                         class="img-fluid rounded-circle" 
                         style="width: 300px; height: 300px; object-fit: cover; border: 4px solid var(--neon-blue); box-shadow: 0 0 30px rgba(0,243,255,0.5);"
                         alt="{{ $about->full_name ?? 'Profile' }}">
                @else
                    <div style="width: 300px; height: 300px; background: linear-gradient(135deg, rgba(0,243,255,0.2), rgba(255,107,53,0.2)); border-radius: 50%; display: flex; align-items: center; justify-content: center; border: 4px solid var(--neon-blue); box-shadow: 0 0 30px rgba(0,243,255,0.3);">
                        <i class="fas fa-user-tie fa-6x" style="color: var(--neon-blue); font-size: 120px;"></i>
                    </div>
                @endif
                
                <!-- Status Badge -->
                <div class="position-absolute bottom-0 end-0 bg-success rounded-circle p-2" style="border: 3px solid var(--dark-bg);">
                    <i class="fas fa-check-circle text-white"></i>
                </div>
            </div>
        </div>
        
        <div class="col-lg-7" data-aos="fade-left">
            <h2 class="mb-3">{{ isset($about) && $about ? $about->full_name : 'Ari Agus' }}</h2>
            <h4 style="color: var(--neon-orange);" class="mb-4">{{ isset($about) && $about ? $about->job_title : 'Senior IT Support Specialist' }}</h4>
            <p class="lead mb-4">{{ isset($about) && $about ? $about->description : 'Certified IT professional with 8+ years of hands-on experience delivering enterprise-level technical support, network infrastructure management, and robust cybersecurity solutions.' }}</p>
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="me-3" style="width: 40px;">
                            <i class="fas fa-envelope fa-2x" style="color: var(--neon-blue);"></i>
                        </div>
                        <div>
                            <small class="text-muted">Email</small>
                            <p class="mb-0"><strong>{{ isset($about) && $about ? $about->email : 'ari.agus@itsupport.com' }}</strong></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="me-3" style="width: 40px;">
                            <i class="fas fa-phone fa-2x" style="color: var(--neon-blue);"></i>
                        </div>
                        <div>
                            <small class="text-muted">Phone</small>
                            <p class="mb-0"><strong>{{ isset($about) && $about ? $about->phone : '+62 812 3456 7890' }}</strong></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="me-3" style="width: 40px;">
                            <i class="fas fa-map-marker-alt fa-2x" style="color: var(--neon-blue);"></i>
                        </div>
                        <div>
                            <small class="text-muted">Location</small>
                            <p class="mb-0"><strong>{{ isset($about) && $about ? $about->address : 'Jakarta, Indonesia' }}</strong></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="me-3" style="width: 40px;">
                            <i class="fas fa-calendar-alt fa-2x" style="color: var(--neon-blue);"></i>
                        </div>
                        <div>
                            <small class="text-muted">Experience</small>
                            <p class="mb-0"><strong>{{ isset($stats['years_experience']) ? $stats['years_experience'] : 8 }}+ Years</strong></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex gap-3">
                @if(isset($about) && $about && $about->cv_file)
                    <a href="{{ route('download.cv') }}" class="btn btn-neon-blue">
                        <i class="fas fa-download"></i> Download CV
                    </a>
                @endif
                <a href="{{ route('contact') }}" class="btn btn-outline-neon">
                    <i class="fas fa-paper-plane"></i> Hire Me
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="container py-5">
    <div class="row g-4">
        <div class="col-md-3" data-aos="zoom-in" data-aos-delay="0">
            <div class="card p-4 text-center">
                <i class="fas fa-briefcase fa-3x mb-3" style="color: var(--neon-blue);"></i>
                <h2 class="neon-text" style="font-size: 2.5rem;">{{ isset($stats['years_experience']) ? $stats['years_experience'] : 8 }}+</h2>
                <p class="text-muted mb-0">Years Experience</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
            <div class="card p-4 text-center">
                <i class="fas fa-project-diagram fa-3x mb-3" style="color: var(--neon-orange);"></i>
                <h2 class="neon-text" style="font-size: 2.5rem;">{{ isset($stats['projects_completed']) ? $stats['projects_completed'] : 120 }}+</h2>
                <p class="text-muted mb-0">Projects Completed</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
            <div class="card p-4 text-center">
                <i class="fas fa-smile fa-3x mb-3" style="color: var(--neon-blue);"></i>
                <h2 class="neon-text" style="font-size: 2.5rem;">{{ isset($stats['happy_clients']) ? $stats['happy_clients'] : 95 }}+</h2>
                <p class="text-muted mb-0">Happy Clients</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
            <div class="card p-4 text-center">
                <i class="fas fa-certificate fa-3x mb-3" style="color: var(--neon-orange);"></i>
                <h2 class="neon-text" style="font-size: 2.5rem;">{{ isset($stats['certifications_count']) ? $stats['certifications_count'] : 10 }}+</h2>
                <p class="text-muted mb-0">Certifications</p>
            </div>
        </div>
    </div>
</section>

<!-- Work Experience Section - TAMPILKAN SEMUA -->
<section class="container py-5">
    <div class="row text-center mb-5" data-aos="fade-up">
        <div class="col-md-12">
            <h2 class="neon-text">Work Experience</h2>
            <p class="text-muted">My professional journey in IT industry</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-12">
            @if(isset($experiences) && $experiences->count() > 0)
                @foreach($experiences as $exp)
                <div class="timeline-item" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                    <div class="timeline-dot"></div>
                    <div class="card p-4 mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="text-center">
                                    @if($exp->logo)
                                        <img src="{{ asset('storage/' . $exp->logo) }}" class="img-fluid mb-2" style="max-height: 60px;" alt="{{ $exp->company }}">
                                    @else
                                        <i class="fas fa-building fa-3x" style="color: var(--neon-blue);"></i>
                                    @endif
                                    <h6 class="mt-2">{{ $exp->company }}</h6>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <h4>{{ $exp->position }}</h4>
                                <p class="text-muted small mb-2">
                                    <i class="far fa-calendar-alt"></i> 
                                    {{ date('M Y', strtotime($exp->start_date)) }} - 
                                    {{ $exp->end_date ? date('M Y', strtotime($exp->end_date)) : 'Present' }}
                                </p>
                                <p>{{ $exp->description }}</p>
                                
                                @if($exp->end_date == null)
                                    <span class="badge" style="background: var(--neon-blue); color: #000;">
                                        <i class="fas fa-star"></i> Current Position
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                
                <!-- Total Experience Counter -->
                <div class="text-center mt-4">
                    <span class="badge" style="background: linear-gradient(135deg, var(--neon-blue), var(--neon-orange)); padding: 8px 20px;">
                        <i class="fas fa-briefcase"></i> Total {{ $experiences->count() }} Years of Professional Experience
                    </span>
                </div>
            @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> No work experience added yet.
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Education Section -->
<section class="container py-5">
    <div class="row text-center mb-5" data-aos="fade-up">
        <div class="col-md-12">
            <h2 class="neon-text">Education</h2>
            <p class="text-muted">My academic background</p>
        </div>
    </div>
    
    <div class="row">
        @if(isset($educations) && $educations->count() > 0)
            @foreach($educations as $edu)
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card p-4 h-100">
                    <div class="d-flex align-items-start">
                        <div class="me-3">
                            <i class="fas fa-graduation-cap fa-3x" style="color: var(--neon-orange);"></i>
                        </div>
                        <div>
                            <h4>{{ $edu->degree }}</h4>
                            <h6 style="color: var(--neon-blue);">{{ $edu->institution }}</h6>
                            <p class="text-muted small">{{ $edu->start_year }} - {{ $edu->end_year ?? 'Present' }}</p>
                            @if($edu->description)
                                <p class="mb-0">{{ $edu->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-md-12">
                <div class="alert alert-info text-center">No education data added yet.</div>
            </div>
        @endif
    </div>
</section>

<!-- Technical Skills Section -->
<section class="container py-5">
    <div class="row text-center mb-5" data-aos="fade-up">
        <div class="col-md-12">
            <h2 class="neon-text">Technical Skills</h2>
            <p class="text-muted">Technologies and tools I master</p>
        </div>
    </div>
    
    <div class="row">
        @if(isset($skills) && $skills->count() > 0)
            @foreach($skills as $skill)
            <div class="col-md-6 mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->iteration * 50 }}">
                <div class="card p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            @if($skill->icon)
                                <i class="{{ $skill->icon }} me-2" style="color: var(--neon-blue);"></i>
                            @endif
                            <strong>{{ $skill->name }}</strong>
                        </div>
                        <span style="color: var(--neon-blue); font-weight: bold;">{{ $skill->percentage }}%</span>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: {{ $skill->percentage }}%"></div>
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <div class="col-md-12">
                <div class="alert alert-info text-center">No skills added yet.</div>
            </div>
        @endif
    </div>
</section>

<!-- Certifications Section -->
<section class="container py-5">
    <div class="row text-center mb-5" data-aos="fade-up">
        <div class="col-md-12">
            <h2 class="neon-text">Professional Certifications</h2>
            <p class="text-muted">Recognized credentials and achievements</p>
        </div>
    </div>
    
    <div class="row">
        @if(isset($certifications) && $certifications->count() > 0)
            @foreach($certifications as $cert)
            <div class="col-md-3 mb-4" data-aos="flip-left" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card p-4 text-center h-100">
                    <div class="mb-3">
                        <i class="fas fa-certificate fa-3x" style="color: var(--neon-orange);"></i>
                    </div>
                    <h5>{{ $cert->title }}</h5>
                    <p class="text-muted small mb-2">{{ $cert->issuer }}</p>
                    <small class="text-muted">
                        <i class="far fa-calendar-alt"></i> {{ date('M Y', strtotime($cert->issued_date)) }}
                    </small>
                    @if($cert->credential_id)
                        <small class="mt-2 text-muted">ID: {{ $cert->credential_id }}</small>
                    @endif
                </div>
            </div>
            @endforeach
        @else
            <div class="col-md-12">
                <div class="alert alert-info text-center">No certifications added yet.</div>
            </div>
        @endif
    </div>
</section>

<!-- What I Do Section -->
<section class="container py-5">
    <div class="row text-center mb-5" data-aos="fade-up">
        <div class="col-md-12">
            <h2 class="neon-text">What I Do</h2>
            <p class="text-muted">Services I provide to my clients</p>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="0">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-network-wired fa-3x mb-3" style="color: var(--neon-blue);"></i>
                <h5>Network Administration</h5>
                <p class="text-muted">Design, configure, and maintain network infrastructure for optimal performance and security.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="100">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-shield-alt fa-3x mb-3" style="color: var(--neon-orange);"></i>
                <h5>Cybersecurity</h5>
                <p class="text-muted">Implement security measures, conduct audits, and protect systems from cyber threats.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="200">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-cloud-upload-alt fa-3x mb-3" style="color: var(--neon-blue);"></i>
                <h5>Cloud Solutions</h5>
                <p class="text-muted">Migrate and manage cloud infrastructure on AWS, Azure, and Google Cloud platforms.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="300">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-headset fa-3x mb-3" style="color: var(--neon-orange);"></i>
                <h5>Technical Support</h5>
                <p class="text-muted">24/7 technical assistance for hardware, software, and network issues.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="400">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-database fa-3x mb-3" style="color: var(--neon-blue);"></i>
                <h5>Database Management</h5>
                <p class="text-muted">Design, optimize, and maintain database systems for business applications.</p>
            </div>
        </div>
        <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="500">
            <div class="card p-4 text-center h-100">
                <i class="fas fa-chart-line fa-3x mb-3" style="color: var(--neon-orange);"></i>
                <h5>IT Consulting</h5>
                <p class="text-muted">Provide strategic IT advice and solutions for business growth and efficiency.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Section -->
<section class="container py-5 mb-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card p-5 text-center" style="background: linear-gradient(135deg, rgba(0,243,255,0.1), rgba(255,107,53,0.1)); border: 1px solid var(--neon-blue);">
                <h3 class="mb-3">Ready to work together?</h3>
                <p class="lead mb-4">Let's discuss your project and find the best solution for your needs.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="{{ route('contact') }}" class="btn btn-neon-blue btn-lg">
                        <i class="fas fa-paper-plane"></i> Contact Me
                    </a>
                    @if(isset($about) && $about && $about->cv_file)
                        <a href="{{ route('download.cv') }}" class="btn btn-outline-neon btn-lg">
                            <i class="fas fa-download"></i> Download CV
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Social Media Links -->
@if(isset($socialMedia) && $socialMedia->count() > 0)
<section class="container py-5">
    <div class="row text-center">
        <div class="col-md-12">
            <div class="social-links">
                @foreach($socialMedia as $social)
                    <a href="{{ $social->url }}" target="_blank" class="social-icon" style="margin: 0 10px;">
                        <i class="{{ $social->icon_class ?? 'fab fa-link' }} fa-2x"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif
@endsection