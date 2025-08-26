<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_jobs' => JobListing::count(),
            'pending_jobs' => JobListing::where('status', 'pending')->count(),
            'active_jobs' => JobListing::where('status', 'active')->count(),
            'total_users' => User::count()
        ];
        
        $pendingJobs = JobListing::where('status', 'pending')
            ->with(['company', 'user'])
            ->latest()
            ->take(5)
            ->get();
            
        return view('admin.dashboard', compact('stats', 'pendingJobs'));
    }

    public function jobs()
    {
        $jobs = JobListing::with(['company', 'user'])
            ->latest()
            ->paginate(10);
            
        return view('admin.jobs.index', compact('jobs'));
    }

    public function approveJob(JobListing $job)
    {
        $job->update(['status' => 'active']);
        return back()->with('success', 'Job approved successfully!');
    }

    public function deleteJob(JobListing $job)
    {
        $job->delete();
        return back()->with('success', 'Job deleted successfully!');
    }
}