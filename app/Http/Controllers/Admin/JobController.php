<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with(['company.user']);

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search by job title or company name
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhereHas('company', function ($companyQuery) use ($request) {
                      $companyQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $jobs = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.jobs.index', compact('jobs'));
    }

    public function show(Job $job)
    {
        $job->load(['company.user', 'applications.user']);
        
        return view('admin.jobs.show', compact('job'));
    }

    public function update(Request $request, Job $job)
    {
        $request->validate([
            'status' => 'required|in:aktif,tutup',
        ]);

        $job->update([
            'status' => $request->status,
        ]);

        return redirect()->back()
            ->with('success', 'Status lowongan berhasil diperbarui.');
    }

    public function destroy(Job $job)
    {
        // Check if job has applications
        if ($job->applications()->exists()) {
            return redirect()->route('admin.jobs.index')
                ->with('error', 'Tidak dapat menghapus lowongan yang sudah memiliki lamaran.');
        }

        $job->delete();

        return redirect()->route('admin.jobs.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }
}
