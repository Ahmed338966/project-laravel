<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\Application;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EmployerController extends Controller
{
    public function dashboard(): View
    {
        $user = Auth::user();
        
        // Ensure company exists
        if (!$user->company) {
            Company::create([
                'user_id' => $user->id,
                'name' => $user->name . "'s Company",
            ]);
            $user->refresh();
        }

        $stats = [
            'total_jobs' => $user->jobListings()->count(),
            'active_jobs' => $user->jobListings()->where('status', 'active')->count(),
            'total_applications' => Application::whereIn('job_listing_id', $user->jobListings()->pluck('id'))->count(),
            'pending_applications' => Application::whereIn('job_listing_id', $user->jobListings()->pluck('id'))->where('status', 'pending')->count(),
        ];
        
        $recentJobs = $user->jobListings()->latest()->withCount('applications')->take(5)->get();
        $recentApplications = Application::whereIn('job_listing_id', $user->jobListings()->pluck('id'))
            ->with(['jobListing', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('employer.dashboard', compact('stats', 'recentJobs', 'recentApplications'));
    }

    public function index(): View
    {
        $user = Auth::user();
        $jobs = $user->jobListings()->withCount('applications')->latest()->paginate(10);
        return view('employer.jobs.index', compact('jobs'));
    }

    public function create(): View
    {
        $categories = JobListing::distinct()->pluck('category');
        return view('employer.jobs.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'responsibilities' => 'required|string',
            'requirements' => 'required|string',
            'category' => 'required|string',
            'type' => 'required|string',
            'location' => 'required|string',
            'remote' => 'boolean',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'benefits' => 'nullable|string',
            'experience_level' => 'required|string',
            'application_deadline' => 'required|date',
        ]);

        $user = Auth::user();
        
        if (!$user->company) {
            Company::create([
                'user_id' => $user->id,
                'name' => $user->name . "'s Company",
            ]);
            $user->refresh();
        }

        $data = $request->all();
        $data['user_id'] = $user->id;
        $data['company_id'] = $user->company->id;
        $data['status'] = 'pending'; // Set to pending for admin approval

        JobListing::create($data);

        return redirect()->route('employer.jobs.index')->with('success', 'Job created successfully.');
    }

    public function show(JobListing $job): View
    {
        $this->authorize('view', $job);
        $job->load('applications.user');
        return view('employer.jobs.show', compact('job'));
    }

    public function edit(JobListing $job): View
    {
        $this->authorize('update', $job);
        $categories = JobListing::distinct()->pluck('category');
        return view('employer.jobs.edit', compact('job', 'categories'));
    }

    public function update(Request $request, JobListing $job): RedirectResponse
    {
        $this->authorize('update', $job);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'responsibilities' => 'required|string',
            'requirements' => 'required|string',
            'category' => 'required|string',
            'type' => 'required|string',
            'location' => 'required|string',
            'remote' => 'boolean',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'benefits' => 'nullable|string',
            'experience_level' => 'required|string',
            'application_deadline' => 'required|date',
        ]);

        $job->update($request->all());

        return redirect()->route('employer.jobs.index')->with('success', 'Job updated successfully.');
    }

    public function destroy(JobListing $job): RedirectResponse
    {
        $this->authorize('delete', $job);
        $job->delete();
        return redirect()->route('employer.jobs.index')->with('success', 'Job deleted successfully.');
    }

    public function applications(): View
    {
        $user = Auth::user();
        $applications = Application::whereIn('job_listing_id', $user->jobListings()->pluck('id'))
            ->with(['jobListing', 'user'])
            ->latest()
            ->paginate(10);

        return view('employer.applications.index', compact('applications'));
    }

    public function updateApplication(Request $request, Application $application): RedirectResponse
    {
        // Manual authorization check
        if (auth()->id() !== $application->jobListing->user_id) {
            abort(403, 'You are not authorized to update this application.');
        }

        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'Application status updated.');
    }
}