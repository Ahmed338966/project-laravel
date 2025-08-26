@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Employer Dashboard</h1>
        <div>
            <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Post New Job
            </a>
        </div>
    </div>
    
    @isset($stats)
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Jobs</h5>
                    <p class="card-text display-4">{{ $stats['total_jobs'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Active Jobs</h5>
                    <p class="card-text display-4">{{ $stats['active_jobs'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Total Applications</h5>
                    <p class="card-text display-4">{{ $stats['total_applications'] }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <h5 class="card-title">Pending Applications</h5>
                    <p class="card-text display-4">{{ $stats['pending_applications'] }}</p>
                </div>
            </div>
        </div>
    </div>
    @endisset
    
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0">Recent Job Postings</h5>
        </div>
        <div class="card-body">
            @if($recentJobs->isEmpty())
                <div class="alert alert-info">
                    You haven't posted any jobs yet. <a href="{{ route('employer.jobs.create') }}">Create your first job</a>.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Job Title</th>
                                <th>Applications</th>
                                <th>Status</th>
                                <th>Posted Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentJobs as $job)
                                <tr>
                                    <td>{{ $job->title }}</td>
                                    <td>{{ $job->applications_count }}</td>
                                    <td>
                                        <span class="badge 
                                            {{ $job->status === 'active' ? 'bg-success' : 
                                               ($job->status === 'draft' ? 'bg-secondary' : 'bg-danger') }}">
                                            {{ ucfirst($job->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $job->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('employer.jobs.show', $job) }}" class="btn btn-sm btn-outline-primary">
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
    
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Recent Applications</h5>
        <a href="{{ route('employer.applications') }}" class="btn btn-sm btn-link">View All</a>
    </div>
    
    @if(isset($recentApplications) && $recentApplications->isEmpty())
        <div class="alert alert-info">
            No applications received yet.
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Applicant</th>
                                <th>Job Title</th>
                                <th>Applied Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recentApplications as $application)
                                <tr>
                                    <td>{{ $application->user->name }}</td>
                                    <td>{{ $application->jobListing->title }}</td>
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
            </div>
        </div>
    @endif
</div>
@endsection