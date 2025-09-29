<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Filter by role
        if ($request->filled('role') && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // Search by name or email
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    public function show(Request $request, User $user)
    {
        $user->load(['company', 'applications.job.company']);

        if ($request->expectsJson()) {
            $baseData = [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'formatted_role' => ucfirst(str_replace('_', ' ', $user->role)),
                'joined_at' => $user->created_at?->format('d M Y'),
                'last_updated_at' => $user->updated_at?->format('d M Y H:i'),
            ];

            $additional = [];

            if ($user->isUmkm()) {
                $additional['company'] = $user->company ? [
                    'name' => $user->company->name,
                    'industry' => $user->company->industry,
                    'address' => $user->company->address,
                    'created_at' => $user->company->created_at?->format('d M Y'),
                ] : null;
                $additional['statistics'] = [
                    'jobs_count' => $user->company?->jobs()->count() ?? 0,
                    'applications_count' => $user->company?->jobs()->withCount('applications')->get()->sum('applications_count') ?? 0,
                ];
            }

            if ($user->isJobseeker()) {
                $additional['statistics'] = [
                    'applications_total' => $user->applications()->count(),
                    'applications_processed' => $user->applications()->where('status', 'diproses')->count(),
                    'applications_success' => $user->applications()->where('status', 'diterima')->count(),
                ];

                $additional['recent_applications'] = $user->applications()
                    ->with('job.company')
                    ->latest()
                    ->take(3)
                    ->get()
                    ->map(function ($application) {
                        return [
                            'job_title' => $application->job->title ?? '-',
                            'company_name' => $application->job->company->name ?? '-',
                            'status' => $application->status,
                            'submitted_at' => $application->created_at?->format('d M Y'),
                        ];
                    });
            }

            if ($user->isSuperAdmin()) {
                $additional['statistics'] = [
                    'managed_since' => $user->created_at?->diffForHumans(),
                ];
            }

            return response()->json([
                'data' => array_merge($baseData, $additional),
            ]);
        }

        return redirect()->route('admin.users.index');
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:super_admin,umkm,jobseeker',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dibuat.');
    }

    public function edit(Request $request, User $user)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ]);
        }

        return redirect()->route('admin.users.index');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:super_admin,umkm,jobseeker',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'User berhasil diperbarui.',
                'data' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'formatted_role' => ucfirst(str_replace('_', ' ', $user->role)),
                    'updated_at' => $user->updated_at?->format('d M Y H:i'),
                ],
            ]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        // Prevent deletion of super admin users
        if ($user->role === 'super_admin') {
            return redirect()->route('admin.users.index')
                ->with('error', 'Tidak dapat menghapus user Super Admin.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User berhasil dihapus.');
    }
}
