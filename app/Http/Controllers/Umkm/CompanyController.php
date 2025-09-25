<?php

namespace App\Http\Controllers\Umkm;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{
    public function create()
    {
        $user = auth()->user();
        
        // Check if company already exists
        if ($user->company) {
            return redirect()->route('umkm.company.edit');
        }

        return view('umkm.company.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'address' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('company-logos', 'public');
        }

        Company::create([
            'user_id' => auth()->id(),
            'name' => $request->name,
            'industry' => $request->industry,
            'address' => $request->address,
            'logo' => $logoPath,
        ]);

        return redirect()->route('umkm.dashboard')
            ->with('success', 'Profil perusahaan berhasil dibuat!');
    }

    public function edit()
    {
        $company = auth()->user()->company;
        
        if (!$company) {
            return redirect()->route('umkm.company.create');
        }

        return view('umkm.company.edit', compact('company'));
    }

    public function update(Request $request)
    {
        $company = auth()->user()->company;
        
        if (!$company) {
            return redirect()->route('umkm.company.create');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'industry' => 'required|string|max:255',
            'address' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $logoPath = $company->logo;
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($logoPath) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('company-logos', 'public');
        }

        $company->update([
            'name' => $request->name,
            'industry' => $request->industry,
            'address' => $request->address,
            'logo' => $logoPath,
        ]);

        return redirect()->route('umkm.dashboard')
            ->with('success', 'Profil perusahaan berhasil diperbarui!');
    }
}
