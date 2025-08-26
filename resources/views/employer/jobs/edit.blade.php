@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Job: {{ $job->title }}</h1>
        <a href="{{ route('employer.jobs.show', $job) }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Job
        </a>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form action="{{ route('employer.jobs.update', $job) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="title" class="form-label">Job Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                   id="title" name="title" value="{{ old('title', $job->title) }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <select class="form-select @error('category') is-invalid @enderror" 
                                    id="category" name="category" required>
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ old('category', $job->category) == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="type" class="form-label">Job Type *</label>
                            <select class="form-select @error('type') is-invalid @enderror" 
                                    id="type" name="type" required>
                                <option value="">Select Type</option>
                                <option value="full-time" {{ old('type', $job->type) == 'full-time' ? 'selected' : '' }}>Full-time</option>
                                <option value="part-time" {{ old('type', $job->type) == 'part-time' ? 'selected' : '' }}>Part-time</option>
                                <option value="contract" {{ old('type', $job->type) == 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="freelance" {{ old('type', $job->type) == 'freelance' ? 'selected' : '' }}>Freelance</option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="experience_level" class="form-label">Experience Level *</label>
                            <select class="form-select @error('experience_level') is-invalid @enderror" 
                                    id="experience_level" name="experience_level" required>
                                <option value="">Select Level</option>
                                <option value="entry" {{ old('experience_level', $job->experience_level) == 'entry' ? 'selected' : '' }}>Entry Level</option>
                                <option value="mid" {{ old('experience_level', $job->experience_level) == 'mid' ? 'selected' : '' }}>Mid Level</option>
                                <option value="senior" {{ old('experience_level', $job->experience_level) == 'senior' ? 'selected' : '' }}>Senior Level</option>
                                <option value="executive" {{ old('experience_level', $job->experience_level) == 'executive' ? 'selected' : '' }}>Executive</option>
                            </select>
                            @error('experience_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="location" class="form-label">Location *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                   id="location" name="location" value="{{ old('location', $job->location) }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3 form-check form-switch pt-4">
                            <input type="checkbox" class="form-check-input" 
                                   id="remote" name="remote" value="1" 
                                   {{ old('remote', $job->remote) ? 'checked' : '' }}>
                            <label class="form-check-label" for="remote">Remote Position</label>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="salary_min" class="form-label">Minimum Salary ($)</label>
                            <input type="number" class="form-control @error('salary_min') is-invalid @enderror" 
                                   id="salary_min" name="salary_min" 
                                   value="{{ old('salary_min', $job->salary_min) }}" min="0" step="1000">
                            @error('salary_min')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="salary_max" class="form-label">Maximum Salary ($)</label>
                            <input type="number" class="form-control @error('salary_max') is-invalid @enderror" 
                                   id="salary_max" name="salary_max" 
                                   value="{{ old('salary_max', $job->salary_max) }}" min="0" step="1000">
                            @error('salary_max')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label for="application_deadline" class="form-label">Application Deadline *</label>
                    <input type="date" class="form-control @error('application_deadline') is-invalid @enderror" 
                           id="application_deadline" name="application_deadline" 
                           value="{{ old('application_deadline', $job->application_deadline->format('Y-m-d')) }}" required>
                    @error('application_deadline')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Job Description *</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" 
                              id="description" name="description" rows="4" required>{{ old('description', $job->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="responsibilities" class="form-label">Responsibilities *</label>
                    <textarea class="form-control @error('responsibilities') is-invalid @enderror" 
                              id="responsibilities" name="responsibilities" rows="4" required>{{ old('responsibilities', $job->responsibilities) }}</textarea>
                    @error('responsibilities')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="requirements" class="form-label">Requirements *</label>
                    <textarea class="form-control @error('requirements') is-invalid @enderror" 
                              id="requirements" name="requirements" rows="4" required>{{ old('requirements', $job->requirements) }}</textarea>
                    @error('requirements')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="benefits" class="form-label">Benefits (Optional)</label>
                    <textarea class="form-control" id="benefits" name="benefits" rows="3">{{ old('benefits', $job->benefits) }}</textarea>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg">Update Job</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection