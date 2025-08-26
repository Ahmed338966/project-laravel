<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request, JobListing $job): RedirectResponse
    {
        $request->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string',
        ]);

        // Check if user already applied
        if ($job->applications()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'You have already applied for this job.');
        }

        $data = [
            'job_listing_id' => $job->id,
            'user_id' => Auth::id(),
            'cover_letter' => $request->cover_letter,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
        ];

        if ($request->hasFile('resume')) {
            $data['resume'] = $request->file('resume')->store('resumes', 'public');
        }

        Application::create($data);

        return back()->with('success', 'Application submitted successfully!');
    }

    public function index(): View
    {
        $applications = Application::where('user_id', Auth::id())
            ->with(['jobListing.company'])
            ->latest()
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }
}