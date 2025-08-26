@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h1 class="mb-3">{{ $job->title }}</h1>
                    
                    <div class="d-flex align-items-center mb-4">
                        <div class="flex-shrink-0">
                            @if($job->company->logo)
                                <img src="{{ asset('storage/'.$job->company->logo) }}" alt="{{ $job->company->name }} logo" 
                                     class="rounded" style="width: 80px; height: 80px; object-fit: contain;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                     style="width: 80px; height: 80px;">
                                    <i class="bi bi-building text-muted" style="font-size: 2rem;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h4>{{ $job->company->name }}</h4>
                            <p class="text-muted mb-0">{{ $job->location }}</p>
                            <p class="text-muted">
                                <i class="bi bi-clock"></i> Posted {{ $job->created_at->diffForHumans() }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <div class="text-muted">Job Type</div>
                                    <div class="fw-bold">{{ ucfirst($job->type) }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <div class="text-muted">Experience</div>
                                    <div class="fw-bold">{{ $job->experience_level }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-light">
                                <div class="card-body text-center">
                                    <div class="text-muted">Salary</div>
                                    <div class="fw-bold">
                                        @if($job->salary_min && $job->salary_max)
                                            ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }}
                                        @else
                                            Negotiable
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <h4 class="mt-4">Job Description</h4>
                    <p>{{ $job->description }}</p>
                    
                    <h4 class="mt-4">Responsibilities</h4>
                    <p>{{ $job->responsibilities }}</p>
                    
                    <h4 class="mt-4">Requirements</h4>
                    <p>{{ $job->requirements }}</p>
                    
                    @if($job->benefits)
                        <h4 class="mt-4">Benefits</h4>
                        <p>{{ $job->benefits }}</p>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Apply for this Position</h5>
                </div>
                <div class="card-body">
                    @if(auth()->check())
                        @if($hasApplied)
                            <div class="alert alert-success">
                                <i class="bi bi-check-circle"></i> You have already applied for this job.
                            </div>
                        @else
                            <form action="{{ route('applications.store', $job) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="mb-3">
                                    <label class="form-label">Cover Letter</label>
                                    <textarea name="cover_letter" class="form-control" rows="4" 
                                              placeholder="Why are you a good fit for this role?"></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Resume (PDF, DOC, DOCX)</label>
                                    <input type="file" name="resume" class="form-control">
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Contact Email</label>
                                    <input type="email" name="contact_email" class="form-control" 
                                           value="{{ auth()->user()->email }}" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label class="form-label">Contact Phone</label>
                                    <input type="text" name="contact_phone" class="form-control" 
                                           value="{{ auth()->user()->phone }}">
                                </div>
                                
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Submit Application</button>
                                </div>
                            </form>
                        @endif
                    @else
                        <div class="alert alert-info">
                            <p>Please <a href="{{ route('login') }}">login</a> to apply for this job.</p>
                            <p>Don't have an account? <a href="{{ route('register') }}">Register as a candidate</a>.</p>
                        </div>
                    @endif
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">About {{ $job->company->name }}</h5>
                </div>
                <div class="card-body">
                    @if($job->company->description)
                        <p>{{ Str::limit($job->company->description, 200) }}</p>
                    @endif
                    
                    @if($job->company->website)
                        <p>
                            <i class="bi bi-globe"></i> 
                            <a href="{{ $job->company->website }}" target="_blank">{{ $job->company->website }}</a>
                        </p>
                    @endif
                    
                    <p>
                        <i class="bi bi-geo-alt"></i> {{ $job->company->location }}
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection