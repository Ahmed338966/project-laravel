<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index(Request $request)
    {
        // Get distinct categories for filter dropdown
        $categories = JobListing::distinct()->pluck('category');
        
        $query = JobListing::with(['company', 'user'])->active();

        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        if ($request->has('location') && $request->location) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        if ($request->has('experience_level') && $request->experience_level) {
            $query->where('experience_level', $request->experience_level);
        }

        if ($request->has('salary_min') && $request->salary_min) {
            $query->where('salary_min', '>=', $request->salary_min);
        }

        if ($request->has('remote') && $request->remote) {
            $query->where('remote', true);
        }

        $jobs = $query->latest()->paginate(15);

        return view('jobs.index', compact('jobs', 'categories'));
    }

    public function show(JobListing $job)
    {
        $job->load(['company', 'user']);
        $hasApplied = false;
        
        if (Auth::check()) {
            $hasApplied = $job->applications()
                ->where('user_id', Auth::id())
                ->exists();
        }

        return view('jobs.show', compact('job', 'hasApplied'));
    }
}