<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $recentJobs = JobListing::with(['company', 'user'])
            ->active()
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('recentJobs'));
    }
}