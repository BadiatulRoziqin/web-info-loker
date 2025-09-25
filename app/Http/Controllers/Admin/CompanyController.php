<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $query = Company::with('user');

        // Search by company name or user name
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhereHas('user', function ($userQuery) use ($request) {
                      $userQuery->where('name', 'like', '%' . $request->search . '%');
                  });
            });
        }

        $companies = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.companies.index', compact('companies'));
    }

    public function show(Company $company)
    {
        $company->load(['user', 'jobs.applications']);
        
        return view('admin.companies.show', compact('company'));
    }

    public function destroy(Company $company)
    {
        // Check if company has jobs with applications
        $hasApplications = $company->jobs()->whereHas('applications')->exists();
        
        if ($hasApplications) {
            return redirect()->route('admin.companies.index')
                ->with('error', 'Tidak dapat menghapus perusahaan yang memiliki lowongan dengan lamaran.');
        }

        $company->delete();

        return redirect()->route('admin.companies.index')
            ->with('success', 'Perusahaan berhasil dihapus.');
    }
}
