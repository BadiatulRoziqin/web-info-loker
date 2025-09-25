<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Company;
use App\Models\User;
use App\Models\Application;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get latest active jobs with company info
        $latestJobs = Job::with('company')
            ->where('status', 'aktif')
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        // Get statistics
        $stats = [
            'total_companies' => Company::count(),
            'total_jobs' => Job::where('status', 'aktif')->count(),
            'total_jobseekers' => User::where('role', 'jobseeker')->count(),
            'total_applications' => Application::count(),
        ];

        return view('home', compact('latestJobs', 'stats'));
    }
}
