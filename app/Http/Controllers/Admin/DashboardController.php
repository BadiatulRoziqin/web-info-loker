<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Get platform statistics
        $stats = [
            'total_users' => User::count(),
            'total_umkm' => User::where('role', 'umkm')->count(),
            'total_jobseekers' => User::where('role', 'jobseeker')->count(),
            'total_companies' => Company::count(),
            'total_jobs' => Job::count(),
            'active_jobs' => Job::where('status', 'aktif')->count(),
            'total_applications' => Application::count(),
            'pending_applications' => Application::where('status', 'diproses')->count(),
        ];

        // Get recent activities
        $recent_users = User::whereIn('role', ['umkm', 'jobseeker'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recent_companies = Company::with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recent_jobs = Job::with(['company.user'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recent_applications = Application::with(['user', 'job.company'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recent_users',
            'recent_companies',
            'recent_jobs',
            'recent_applications'
        ));
    }
}
