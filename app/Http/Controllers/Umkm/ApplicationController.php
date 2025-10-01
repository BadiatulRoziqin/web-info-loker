<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $company = auth()->user()->company;
        
        if (!$company) {
            return redirect()->route('umkm.company.create')
                ->with('error', 'Silakan buat profil perusahaan terlebih dahulu.');
        }

        $query = Application::with(['job', 'user'])
            ->whereHas('job', function($q) use ($company) {
                $q->where('company_id', $company->id);
            });

        // Debug: Log the request parameters
        \Log::info('Filter Request:', $request->all());

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
            \Log::info('Filtering by status:', [$request->status]);
        }

        // Filter by job
        if ($request->filled('job_id')) {
            $query->where('job_id', $request->job_id);
            \Log::info('Filtering by job_id:', [$request->job_id]);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(15);
        $jobs = $company->jobs()->orderBy('title')->get();

        return view('umkm.applications.index', compact('applications', 'jobs', 'company'));
    }

    public function show(Application $application)
    {
        $company = auth()->user()->company;
        
        if (!$company || $application->job->company_id !== $company->id) {
            abort(403);
        }

        return view('umkm.applications.show', compact('application', 'company'));
    }

    public function updateStatus(Request $request, Application $application)
    {
        // Check if the application belongs to a job from current user's company
        if ($application->job->company->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $request->validate([
            'status' => 'required|in:diproses,diterima,ditolak',
        ]);

        $oldStatus = $application->status;
        
        $application->update([
            'status' => $request->status,
        ]);

        // Send email notification to applicant if status changed to accepted or rejected
        if ($oldStatus !== $request->status && in_array($request->status, ['diterima', 'ditolak'])) {
            $application->load(['job.company', 'user']);
            
            try {
                \Mail::to($application->user->email)
                    ->send(new \App\Mail\ApplicationStatusUpdated($application));
            } catch (\Exception $e) {
                \Log::error('Failed to send status update notification email: ' . $e->getMessage());
            }
        }

        return redirect()->back()->with('success', 'Status lamaran berhasil diperbarui.');
    }
}
