@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="hero-section bg-light p-5 rounded text-center mb-5">
        <h1 class="display-4 fw-bold">Find Your Dream Job</h1>
        <p class="lead">Browse thousands of job opportunities from top companies</p>
        
        <div class="mt-4">
            <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-lg px-4 me-3">
                Browse Jobs
            </a>
            @guest
                <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg px-4">
                    Post a Job
                </a>
            @endguest
        </div>
    </div>
    
    <div class="row mb-5">
        <div class="col-md-8 mx-auto">
            <form action="{{ route('jobs.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control form-control-lg me-2" 
                       placeholder="Job title, keywords, or company">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-search"></i> Search
                </button>
            </form>
        </div>
    </div>
    
    <h2 class="text-center mb-4">Popular Job Categories</h2>
    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-code-slash display-4 text-primary mb-3"></i>
                    <h5 class="card-title">Technology</h5>
                    <p class="text-muted">Software development, IT, Cybersecurity</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-graph-up display-4 text-primary mb-3"></i>
                    <h5 class="card-title">Business</h5>
                    <p class="text-muted">Management, Consulting, Finance</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-heart-pulse display-4 text-primary mb-3"></i>
                    <h5 class="card-title">Healthcare</h5>
                    <p class="text-muted">Medical, Nursing, Pharmaceuticals</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-mortarboard display-4 text-primary mb-3"></i>
                    <h5 class="card-title">Education</h5>
                    <p class="text-muted">Teaching, Administration, Research</p>
                </div>
            </div>
        </div>
    </div>
    
    <h2 class="text-center mb-4">Recently Added Jobs</h2>
    <div class="row">
        @foreach($recentJobs as $job)
            <div class="col-md-4 mb-4">
                <div class="card h-100 job-card">
                    <div class="card-body">
                        <h5 class="card-title">{{ $job->title }}</h5>
                        <h6 class="card-subtitle mb-2 text-muted">{{ $job->company->name }}</h6>
                        
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-geo-alt"></i> Location</span>
                                <span>{{ $job->location }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-briefcase"></i> Type</span>
                                <span>{{ ucfirst($job->type) }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><i class="bi bi-cash"></i> Salary</span>
                                <span>
                                    @if($job->salary_min && $job->salary_max)
                                        ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}
                                    @else
                                        Negotiable
                                    @endif
                                </span>
                            </li>
                        </ul>
                        
                        <div class="d-grid">
                            <a href="{{ route('jobs.show', $job) }}" class="btn btn-outline-primary">
                                View Details
                            </a>
                        </div>
                    </div>
                    <div class="card-footer text-muted">
                        Posted {{ $job->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-lg">
            View All Jobs <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>
@endsection