@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>My Job Postings</h1>
        <div>
            <a href="{{ route('employer.dashboard') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
            <a href="{{ route('employer.jobs.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Post New Job
            </a>
        </div>
    </div>
    
    @if($jobs->isEmpty())
        <div class="alert alert-info">
            You haven't posted any jobs yet. <a href="{{ route('employer.jobs.create') }}">Create your first job</a>.
        </div>
    @else
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Job Title</th>
                                <th>Status</th>
                                <th>Posted Date</th>
                                <th>Applications</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($jobs as $job)
                                <tr>
                                    <td>{{ $job->title }}</td>
                                    <td>
                                        <span class="badge 
                                            {{ $job->status === 'active' ? 'bg-success' : 
                                               ($job->status === 'pending' ? 'bg-warning text-dark' : 
                                               ($job->status === 'draft' ? 'bg-secondary' : 'bg-danger')) }}">
                                            {{ ucfirst($job->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $job->created_at->format('M d, Y') }}</td>
                                    <td>{{ $job->applications_count }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('employer.jobs.show', $job) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye"></i> View
                                            </a>
                                            <a href="{{ route('employer.jobs.edit', $job) }}" class="btn btn-sm btn-outline-secondary">
                                                <i class="bi bi-pencil"></i> Edit
                                            </a>
                                            <form action="{{ route('employer.jobs.destroy', $job) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="bi bi-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <div class="d-flex justify-content-center mt-4">
                    {{ $jobs->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection