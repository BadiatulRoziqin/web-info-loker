<?php

namespace App\Http\Controllers\Jobseeker;

use App\Helpers\SalaryHelper;
use App\Http\Controllers\Controller;
use App\Mail\ApplicationSubmitted;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function create(Job $job)
    {
        // Check if user already applied
        $existingApplication = Application::where('job_id', $job->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingApplication) {
            return redirect()->route('jobs.show', $job)->with('error', 'Anda sudah melamar untuk lowongan ini.');
        }

        return view('jobseeker.applications.create', compact('job'));
    }

    public function apply(Request $request, Job $job)
    {
        // Check if user already applied
        $existingApplication = Application::where('job_id', $job->id)
            ->where('user_id', auth()->id())
            ->first();

        if ($existingApplication) {
            return redirect()->route('jobs.show', $job)
                ->with('error', 'Anda sudah melamar untuk lowongan ini.');
        }

        if ($request->filled('expected_salary')) {
            $request->merge([
                'expected_salary' => (string) SalaryHelper::toNumeric($request->expected_salary),
            ]);
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'birth_date' => 'required|date',
            'gender' => 'required|in:laki-laki,perempuan',
            'address' => 'required|string',
            'education_level' => 'required|string|max:50',
            'institution' => 'required|string|max:255',
            'major' => 'nullable|string|max:255',
            'graduation_year' => 'required|integer|min:1980|max:' . (date('Y') + 10),
            'experience' => 'nullable|array',
            'experience.*.company' => 'nullable|string|max:255',
            'experience.*.position' => 'nullable|string|max:255',
            'experience.*.start_date' => 'nullable|date',
            'experience.*.end_date' => 'nullable|date|after_or_equal:experience.*.start_date',
            'experience.*.description' => 'nullable|string',
            'skills' => 'nullable|string',
            'expected_salary' => 'nullable|numeric|min:0',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:2048',
        ]);

        // Process experience data
        $workExperience = [];
        if ($request->has('experience')) {
            foreach ($request->experience as $exp) {
                if (!empty($exp['company']) || !empty($exp['position'])) {
                    $workExperience[] = array_filter($exp);
                }
            }
        }

        $data = [
            'job_id' => $job->id,
            'user_id' => auth()->id(),
            'full_name' => $request->full_name,
            'phone' => $request->phone,
            'birth_date' => $request->birth_date,
            'gender' => $request->gender,
            'address' => $request->address,
            'education_level' => $request->education_level,
            'institution' => $request->institution,
            'major' => $request->major,
            'graduation_year' => $request->graduation_year,
            'work_experience' => !empty($workExperience) ? json_encode($workExperience) : null,
            'skills' => $request->skills,
            'expected_salary' => $request->expected_salary ? (string)$request->expected_salary : null,
            'status' => 'diproses',
        ];

        if ($request->hasFile('cv_file')) {
            $data['cv_file'] = $request->file('cv_file')->store('cv_files', 'public');
        }

        $application = Application::create($data);
        $application->load(['job.company.user', 'user']);

        // Send email notification to company owner
        try {
            \Mail::to($application->job->company->user->email)
                ->send(new \App\Mail\ApplicationSubmitted($application));
        } catch (\Exception $e) {
            // Log the error but don't fail the application submission
            \Log::error('Failed to send application notification email: ' . $e->getMessage());
        }

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Lamaran Anda sudah diterima dan sedang diproses oleh tim perekrut. Pantau statusnya melalui Dashboard Pencari Kerja.');
    }

    public function index(Request $request)
    {
        $user = auth()->user();
        
        $query = $user->applications()->with(['job.company']);

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        $applications = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('jobseeker.applications.index', compact('applications'));
    }
}
