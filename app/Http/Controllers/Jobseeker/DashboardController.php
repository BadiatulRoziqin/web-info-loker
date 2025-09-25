<?php

namespace App\Http\Controllers\Jobseeker;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        // Get statistics
        $stats = [
            'total_applications' => $user->applications()->count(),
            'pending_applications' => $user->applications()->where('status', 'diproses')->count(),
            'accepted_applications' => $user->applications()->where('status', 'diterima')->count(),
            'rejected_applications' => $user->applications()->where('status', 'ditolak')->count(),
        ];

        // Get recent applications
        $recentApplications = $user->applications()
            ->with(['job.company'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Get recommended jobs (active jobs not applied to)
        $appliedJobIds = $user->applications()->pluck('job_id');
        $recommendedJobs = Job::with('company')
            ->where('status', 'aktif')
            ->whereNotIn('id', $appliedJobIds)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get();

        return view('jobseeker.dashboard', compact('stats', 'recentApplications', 'recommendedJobs'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('jobseeker.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'bio' => 'nullable|string|max:1000',
            'experience' => 'nullable|string',
            'skills' => 'nullable|string',
            'cv_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
        ]);

        $data = $request->only(['name', 'email']);
        
        // Handle additional profile fields (you might want to create a separate profile table)
        $profileData = [
            'phone' => $request->phone,
            'address' => $request->address,
            'bio' => $request->bio,
            'experience' => $request->experience,
            'skills' => $request->skills,
        ];

        // For now, we'll store these in a JSON column or separate table
        // This is a simplified version - in production you'd want a separate profiles table
        
        $user->update($data);

        return redirect()->route('jobseeker.profile')
            ->with('success', 'Profil berhasil diperbarui!');
    }
}
