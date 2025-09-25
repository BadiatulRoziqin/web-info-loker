<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $company = $user->company;
        
        // Redirect to company creation if no company exists
        if (!$company) {
            return redirect()->route('umkm.company.create')
                ->with('info', 'Silakan lengkapi profil perusahaan Anda terlebih dahulu.');
        }

        // Get statistics
        $stats = [
            'total_jobs' => $company->jobs()->count(),
            'active_jobs' => $company->jobs()->where('status', 'aktif')->count(),
            'total_applications' => Application::whereHas('job', function($query) use ($company) {
                $query->where('company_id', $company->id);
            })->count(),
            'pending_applications' => Application::whereHas('job', function($query) use ($company) {
                $query->where('company_id', $company->id);
            })->where('status', 'diproses')->count(),
        ];

        // Get recent applications
        $recentApplications = Application::with(['job', 'user'])
            ->whereHas('job', function($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get recent jobs
        $recentJobs = $company->jobs()
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('umkm.dashboard', compact('company', 'stats', 'recentApplications', 'recentJobs'));
    }
}
