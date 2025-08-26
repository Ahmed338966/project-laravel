@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>{{ $job->title }}</h1>
            <div class="d-flex align-items-center">
                <span class="badge 
                    {{ $job->status === 'active' ? 'bg-success' : 
                       ($job->status === 'draft' ? 'bg-secondary' : 'bg-danger') }}">
                    {{ ucfirst($job->status) }}
                </span>
                <span class="ms-2 text-muted">
                    <i class="bi bi-clock"></i> Posted {{ $job->created_at->diffForHumans() }}
                </span>
            </div>
        </div>
        <div>
            <a href="{{ route('employer.jobs.edit', $job) }}" class="btn btn-outline-secondary">
                <i class="bi bi-pencil"></i> Edit
            </a>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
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
                    
                    <div class="alert alert-info mt-4">
                        <i class="bi bi-calendar-check"></i> Application deadline: 
                        {{ $job->application_deadline->format('F j, Y') }}
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Applications ({{ $job->applications->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($job->applications->isEmpty())
                        <div class="alert alert-info">
                            No applications received yet for this job.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Applicant</th>
                                        <th>Applied Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($job->applications as $application)
                                        <tr>
                                            <td>{{ $application->user->name }}</td>
                                            <td>{{ $application->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <span class="badge 
                                                    {{ $application->status === 'pending' ? 'bg-warning text-dark' : 
                                                       ($application->status === 'accepted' ? 'bg-success' : 'bg-danger') }}">
                                                    {{ ucfirst($application->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="#" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Job Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @if($job->status === 'draft')
                            <form action="{{ route('employer.jobs.update', $job) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="active">
                                <button type="submit" class="btn btn-success w-100 mb-2">
                                    <i class="bi bi-check-circle"></i> Publish Job
                                </button>
                            </form>
                        @elseif($job->status === 'active')
                            <form action="{{ route('employer.jobs.update', $job) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="closed">
                                <button type="submit" class="btn btn-warning w-100 mb-2">
                                    <i class="bi bi-x-circle"></i> Close Job
                                </button>
                            </form>
                        @else
                            <form action="{{ route('employer.jobs.update', $job) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="active">
                                <button type="submit" class="btn btn-success w-100 mb-2">
                                    <i class="bi bi-check-circle"></i> Reopen Job
                                </button>
                            </form>
                        @endif
                        
                        <a href="{{ route('employer.jobs.edit', $job) }}" class="btn btn-outline-secondary w-100 mb-2">
                            <i class="bi bi-pencil"></i> Edit Job
                        </a>
                        
                        <form action="{{ route('employer.jobs.destroy', $job) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="bi bi-trash"></i> Delete Job
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Job Statistics</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Views
                            <span class="badge bg-primary rounded-pill">1,254</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Applications
                            <span class="badge bg-primary rounded-pill">{{ $job->applications->count() }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Pending Applications
                            <span class="badge bg-warning text-dark rounded-pill">
                                {{ $job->applications->where('status', 'pending')->count() }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Accepted Applications
                            <span class="badge bg-success rounded-pill">
                                {{ $job->applications->where('status', 'accepted')->count() }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Rejected Applications
                            <span class="badge bg-danger rounded-pill">
                                {{ $job->applications->where('status', 'rejected')->count() }}
                            </span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection