@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1>Job Listings</h1>
            <p class="lead">Find your next career opportunity</p>
        </div>
        <div class="col-md-6 text-end">
            <form action="{{ route('jobs.index') }}" method="GET" class="d-flex">
                <input type="text" name="search" class="form-control me-2" placeholder="Search jobs..." 
                       value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card">
                <div class="card-header">Filters</div>
                <div class="card-body">
                    <form action="{{ route('jobs.index') }}" method="GET">
                        <div class="mb-3">
                            <label class="form-label">Location</label>
                            <input type="text" name="location" class="form-control" 
                                   value="{{ request('location') }}">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" 
                                        {{ request('category') == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Job Type</label>
                            <select name="type" class="form-select">
                                <option value="">All Types</option>
                                <option value="full-time" {{ request('type') == 'full-time' ? 'selected' : '' }}>Full-time</option>
                                <option value="part-time" {{ request('type') == 'part-time' ? 'selected' : '' }}>Part-time</option>
                                <option value="contract" {{ request('type') == 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="freelance" {{ request('type') == 'freelance' ? 'selected' : '' }}>Freelance</option>
                            </select>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Apply Filters</button>
                            <a href="{{ route('jobs.index') }}" class="btn btn-link mt-2">Reset Filters</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-9">
            @if($jobs->isEmpty())
                <div class="alert alert-info">
                    No jobs found matching your criteria.
                </div>
            @else
                <div class="row">
                    @foreach($jobs as $job)
                        <div class="col-md-6 mb-4">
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
                                    
                                    <div class="d-grid gap-2">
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
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $jobs->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection