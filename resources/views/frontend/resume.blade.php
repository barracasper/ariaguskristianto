@extends('layouts.app')

@section('title', 'Resume')

@section('content')

<section class="hero-section" style="min-height: 40vh; padding: 100px 0;">
    <div class="container">
    <div class="row text-center" data-aos="fade-down">
            <div class="col-md-12">
    <h1 class="mb-5">My Resume</h1>
    </div>
    </div>
    
    <!-- Experiences -->
    <div class="row mb-5">
        <div class="col-md-12">
            <h2 class="mb-4">Work Experience</h2>
            @forelse($experiences as $exp)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            @if($exp->logo)
                                <div class="col-md-2">
                                    <img src="{{ asset('storage/' . $exp->logo) }}" class="img-fluid" alt="{{ $exp->company }}">
                                </div>
                                <div class="col-md-10">
                            @else
                                <div class="col-md-12">
                            @endif
                                <h3>{{ $exp->position }}</h3>
                                <h5 class="text-muted">{{ $exp->company }}</h5>
                                <p class="text-muted">
                                    {{ date('M Y', strtotime($exp->start_date)) }} - 
                                    {{ $exp->end_date ? date('M Y', strtotime($exp->end_date)) : 'Present' }}
                                </p>
                                <p>{{ $exp->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">No work experience added yet.</div>
            @endforelse
        </div>
    </div>
    
    <!-- Educations -->
    <div class="row mb-5">
        <div class="col-md-12">
            <h2 class="mb-4">Education</h2>
            @forelse($educations as $edu)
                <div class="card mb-3">
                    <div class="card-body">
                        <h3>{{ $edu->degree }}</h3>
                        <h5 class="text-muted">{{ $edu->institution }}</h5>
                        <p class="text-muted">{{ $edu->start_year }} - {{ $edu->end_year ?? 'Present' }}</p>
                        @if($edu->description)
                            <p>{{ $edu->description }}</p>
                        @endif
                    </div>
                </div>
            @empty
                <div class="alert alert-info">No education data added yet.</div>
            @endforelse
        </div>
    </div>
    
    <!-- Skills -->
    <div class="row mb-5">
        <div class="col-md-12">
            <h2 class="mb-4">Technical Skills</h2>
            <div class="row">
                @forelse($skills as $skill)
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h5>
                                        @if($skill->icon)
                                            <i class="{{ $skill->icon }}"></i>
                                        @endif
                                        {{ $skill->name }}
                                    </h5>
                                    @if($skill->percentage)
                                        <span>{{ $skill->percentage }}%</span>
                                    @endif
                                </div>
                                @if($skill->percentage)
                                    <div class="progress mt-2">
                                        <div class="progress-bar" style="width: {{ $skill->percentage }}%"></div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <div class="alert alert-info">No skills added yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    
    <!-- Certifications -->
    <div class="row">
        <div class="col-md-12">
            <h2 class="mb-4">Certifications</h2>
            <div class="row">
                @forelse($certifications as $cert)
                    <div class="col-md-6 mb-3">
                        <div class="card">
                            <div class="card-body">
                                <h5>{{ $cert->title }}</h5>
                                <p class="text-muted">{{ $cert->issuer }}</p>
                                <p class="small">Issued: {{ date('M Y', strtotime($cert->issued_date)) }}</p>
                                @if($cert->credential_id)
                                    <p class="small">Credential ID: {{ $cert->credential_id }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <div class="alert alert-info">No certifications added yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection