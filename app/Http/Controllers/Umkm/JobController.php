<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $company = auth()->user()->company;
        
        if (!$company) {
            return redirect()->route('umkm.company.create')
                ->with('error', 'Silakan buat profil perusahaan terlebih dahulu.');
        }

        $query = $company->jobs()->with('applications');

        // Search by job title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $jobs = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('umkm.jobs.index', compact('jobs', 'company'));
    }

    public function create()
    {
        $company = auth()->user()->company;
        
        if (!$company) {
            return redirect()->route('umkm.company.create')
                ->with('error', 'Silakan buat profil perusahaan terlebih dahulu.');
        }

        return view('umkm.jobs.create', compact('company'));
    }

    public function store(Request $request)
    {
        $company = auth()->user()->company;
        
        if (!$company) {
            return redirect()->route('umkm.company.create')
                ->with('error', 'Silakan buat profil perusahaan terlebih dahulu.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'salary' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'status' => 'required|in:aktif,tutup',
        ]);

        // Use raw salary value or clean the formatted input
        $salary = $request->salary_raw ?: preg_replace('/\D/', '', $request->salary);
        
        Job::create([
            'company_id' => $company->id,
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'salary' => $salary,
            'location' => $request->location,
            'status' => $request->status,
        ]);

        return redirect()->route('umkm.jobs.index')
            ->with('success', 'Lowongan berhasil dibuat!');
    }

    public function show(Job $job)
    {
        $company = auth()->user()->company;
        
        if (!$company || $job->company_id !== $company->id) {
            abort(403);
        }

        $applications = $job->applications()->with('user')->orderBy('created_at', 'desc')->get();

        return view('umkm.jobs.show', compact('job', 'applications'));
    }

    public function edit(Job $job)
    {
        $company = auth()->user()->company;
        
        if (!$company || $job->company_id !== $company->id) {
            abort(403);
        }

        return view('umkm.jobs.edit', compact('job', 'company'));
    }

    public function update(Request $request, Job $job)
    {
        $company = auth()->user()->company;
        
        if (!$company || $job->company_id !== $company->id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'salary' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'status' => 'required|in:aktif,tutup',
        ]);

        // Use raw salary value or clean the formatted input
        $salary = $request->salary_raw ?: preg_replace('/\D/', '', $request->salary);
        
        $job->update([
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'salary' => $salary,
            'location' => $request->location,
            'status' => $request->status,
        ]);

        return redirect()->route('umkm.jobs.index')
            ->with('success', 'Lowongan berhasil diperbarui!');
    }

    public function destroy(Job $job)
    {
        $company = auth()->user()->company;
        
        if (!$company || $job->company_id !== $company->id) {
            abort(403);
        }

        $job->delete();

        return redirect()->route('umkm.jobs.index')
            ->with('success', 'Lowongan berhasil dihapus!');
    }
}
