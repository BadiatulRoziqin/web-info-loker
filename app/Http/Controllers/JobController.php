<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Company;

class JobController extends Controller
{
    /**
     * Display a listing of all public jobs.
     */
    public function index(Request $request)
    {
        $query = Job::with(['company', 'applications'])
            ->where('status', 'aktif')
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%");
            });
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->get('location')}%");
        }

        // Salary range filter
        if ($request->filled('min_salary')) {
            $query->where('salary', '>=', $request->get('min_salary'));
        }

        if ($request->filled('max_salary')) {
            $query->where('salary', '<=', $request->get('max_salary'));
        }

        $jobs = $query->paginate(12);
        
        // Get unique locations for filter dropdown
        $locations = Job::where('status', 'aktif')
            ->distinct()
            ->pluck('location')
            ->filter()
            ->sort()
            ->values();

        return view('jobs.index', compact('jobs', 'locations'));
    }

    /**
     * Display the specified job.
     */
    public function show(Job $job)
    {
        // Only show active jobs to public
        if ($job->status !== 'aktif') {
            abort(404);
        }

        $job->load(['company', 'applications']);
        
        // Get related jobs from the same company
        $relatedJobs = Job::where('company_id', $job->company_id)
            ->where('id', '!=', $job->id)
            ->where('status', 'aktif')
            ->latest()
            ->take(3)
            ->get();

        // Get similar jobs based on title keywords
        $titleWords = explode(' ', $job->title);
        $similarJobs = Job::where('id', '!=', $job->id)
            ->where('status', 'aktif')
            ->where(function ($query) use ($titleWords) {
                foreach ($titleWords as $word) {
                    if (strlen($word) > 3) { // Only use words longer than 3 characters
                        $query->orWhere('title', 'like', "%{$word}%");
                    }
                }
            })
            ->latest()
            ->take(4)
            ->get();

        return view('jobs.show', compact('job', 'relatedJobs', 'similarJobs'));
    }
}
