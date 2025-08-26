@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Job Applications</h1>
        <div>
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary">
                <i class="bi bi-search"></i> Browse Jobs
            </a>
        </div>
    </div>
    
    @if($applications->isEmpty())
        <div class="alert alert-info">
            You haven't applied to any jobs yet. <a href="{{ route('jobs.index') }}">Browse available jobs</a>.
        </div>
    @else
        <div class="card">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Job Title</th>
                            <th>Company</th>
                            <th>Applied Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($applications as $application)
                            <tr>
                                <td>
                                    <a href="{{ route('jobs.show', $application->jobListing) }}">
                                        {{ $application->jobListing->title }}
                                    </a>
                                </td>
                                <td>{{ $application->jobListing->company->name }}</td>
                                <td>{{ $application->created_at->format('M d, Y') }}</td>
                                <td>
                                    <span class="badge 
                                        {{ $application->status === 'pending' ? 'bg-warning text-dark' : 
                                           ($application->status === 'accepted' ? 'bg-success' : 'bg-danger') }}">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            {{ $applications->links() }}
        </div>
    @endif
</div>
@endsection