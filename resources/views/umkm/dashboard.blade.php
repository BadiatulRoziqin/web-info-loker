@extends('layouts.app')

@section('title', 'Dashboard UMKM')

@section('content')
<div class="min-h-screen bg-gray-50 font-['Inter','DM_Sans',sans-serif]">
    <!-- Header Section -->
    <div class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <!-- Breadcrumb -->
            <nav class="flex mb-6" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L9 5.414V17a1 1 0 102 0V5.414l5.293 5.293a1 1 0 001.414-1.414l-7-7z"/>
                            </svg>
                            <a href="{{ route('home') }}" class="ml-2 text-sm font-medium text-gray-500 hover:text-gray-700">Beranda</a>
                        </div>
                    </li>
                    <li>
                        <div class="flex items-center">
                            <svg class="h-5 w-5 text-gray-300" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <span class="ml-2 text-sm font-medium text-gray-900">Dashboard UMKM</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Page Title -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Dashboard UMKM</h1>
                    <p class="mt-1 text-sm text-gray-600">Kelola lowongan kerja dan aplikasi dengan mudah</p>
                </div>
                <div class="mt-4 lg:mt-0 flex flex-col sm:flex-row gap-3">
                    @if($company)
                        <a href="{{ route('umkm.jobs.create') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-2 rounded-lg text-sm font-semibold inline-flex items-center transition-colors shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                            </svg>
                            Posting Lowongan
                        </a>
                        <a href="{{ route('umkm.company.edit') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-2 rounded-lg text-sm font-semibold inline-flex items-center transition-colors border border-gray-300 hover:border-gray-400">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                            Edit Profil
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if($company)
            <!-- Company Profile Card -->
            <div class="mt-6">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <!-- Header with Gradient Background -->
                    <div class="bg-gradient-to-r from-blue-900 via-blue-700 to-gray-600 px-6 py-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-white/20 rounded-lg mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-white">Profil Perusahaan</h2>
                                <p class="text-blue-100 text-sm">Informasi lengkap perusahaan Anda</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Company Details -->
                    <div class="p-6">
                        <div class="flex flex-col lg:flex-row items-start lg:items-center">
                            <div class="flex-shrink-0 mb-6 lg:mb-0">
                                @if($company && $company->logo)
                                    <div class="relative">
                                        <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" class="h-20 w-20 rounded-lg object-cover shadow-md">
                                        <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                @else
                                    <div class="relative">
                                        <div class="h-20 w-20 bg-blue-600 rounded-lg flex items-center justify-center shadow-md">
                                            <span class="text-white text-xl font-bold">{{ $company ? substr($company->name, 0, 1) : 'U' }}</span>
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            <div class="lg:ml-6 flex-1">
                                <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between">
                                    <div class="mb-4 lg:mb-0">
                                        <h3 class="text-2xl font-bold text-gray-900 mb-3">{{ $company->name }}</h3>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div class="flex items-center">
                                                <span class="bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full">{{ $company->industry }}</span>
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                </svg>
                                                <span class="text-gray-600 text-sm">{{ $company->address }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        <span class="bg-green-100 text-green-800 text-sm font-semibold px-3 py-1 rounded-full flex items-center">
                                            <div class="w-2 h-2 bg-green-500 rounded-full mr-2"></div>
                                            Terverifikasi
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistics Grid -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Jobs Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl hover:scale-105 transition-all duration-200 cursor-pointer">
                    <div class="flex items-start justify-between">
                        <div class="p-3 bg-blue-100 rounded-full">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-3xl font-extrabold text-gray-900">{{ $stats['total_jobs'] }}</h3>
                        <p class="text-sm font-medium text-gray-600 mt-1">Total Lowongan</p>
                    </div>
                </div>

                <!-- Active Jobs Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl hover:scale-105 transition-all duration-200 cursor-pointer">
                    <div class="flex items-start justify-between">
                        <div class="p-3 bg-green-100 rounded-full">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-3xl font-extrabold text-gray-900">{{ $stats['active_jobs'] }}</h3>
                        <p class="text-sm font-medium text-gray-600 mt-1">Lowongan Aktif</p>
                    </div>
                </div>

                <!-- Total Applications Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl hover:scale-105 transition-all duration-200 cursor-pointer">
                    <div class="flex items-start justify-between">
                        <div class="p-3 bg-purple-100 rounded-full">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-3xl font-extrabold text-gray-900">{{ $stats['total_applications'] }}</h3>
                        <p class="text-sm font-medium text-gray-600 mt-1">Total Pelamar</p>
                    </div>
                </div>

                <!-- Pending Applications Card -->
                <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl hover:scale-105 transition-all duration-200 cursor-pointer">
                    <div class="flex items-start justify-between">
                        <div class="p-3 bg-yellow-100 rounded-full">
                            <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4">
                        <h3 class="text-3xl font-extrabold text-gray-900">{{ $stats['pending_applications'] }}</h3>
                        <p class="text-sm font-medium text-gray-600 mt-1">Menunggu Review</p>
                    </div>
                </div>
            </div>

            <!-- Recent Sections -->
            <div class="mt-8 bg-gray-100 rounded-xl p-8 shadow-inner">
                <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
                    <!-- Recent Applications Section -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="px-6 py-5 border-b bg-gradient-to-r from-blue-50 to-indigo-50">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">Lamaran Terbaru</h3>
                                <a href="{{ route('umkm.applications.index') }}" class="bg-blue-900 hover:bg-blue-800 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm hover:shadow-md">
                                    Kelola Semua
                                </a>
                            </div>
                        </div>
                        <div class="p-8">
                            @if($recentApplications->count() > 0)
                                <div class="space-y-4">
                                    @foreach($recentApplications as $application)
                                        <div class="flex items-center p-5 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100 hover:border-blue-200 transition-all duration-200 hover:shadow-sm">
                                            <div class="h-12 w-12 bg-blue-900 rounded-xl flex items-center justify-center shadow-sm">
                                                <span class="text-white text-sm font-bold">{{ substr($application->user->name, 0, 1) }}</span>
                                            </div>
                                            <div class="ml-4 flex-1">
                                                <p class="text-sm font-semibold text-gray-900">{{ $application->user->name }}</p>
                                                <p class="text-xs text-gray-600">{{ $application->job->title }}</p>
                                            </div>
                                            <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-3 py-1.5 rounded-full border border-yellow-200">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-16">
                                    <div class="w-20 h-20 bg-blue-100 rounded-xl flex items-center justify-center mx-auto shadow-sm mb-6">
                                        <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-3">Belum Ada Lamaran Masuk</h3>
                                    <p class="text-gray-600 mb-8 max-w-sm mx-auto">Publikasikan lowongan kerja untuk mulai menerima lamaran dari kandidat terbaik.</p>
                                    <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                        <a href="{{ route('umkm.jobs.create') }}" class="inline-flex items-center bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all duration-200">
                                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                                            </svg>
                                            Buat Lowongan Baru
                                        </a>
                                        <a href="{{ route('umkm.jobs.index') }}" class="inline-flex items-center bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold border border-gray-300 hover:border-gray-400 transition-all duration-200">
                                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                            </svg>
                                            Kelola Lowongan
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Recent Jobs Section -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="px-6 py-5 border-b bg-gradient-to-r from-emerald-50 to-green-50">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">Lowongan Terbaru</h3>
                                <a href="{{ route('umkm.jobs.index') }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm hover:shadow-md">
                                    Kelola Semua
                                </a>
                            </div>
                        </div>
                        <div class="p-8">
                            @if($recentJobs->count() > 0)
                                <div class="space-y-4">
                                    @foreach($recentJobs as $job)
                                        <div class="flex items-center p-5 bg-gradient-to-r from-emerald-50 to-green-50 rounded-xl border border-emerald-100 hover:border-emerald-200 transition-all duration-200 hover:shadow-sm">
                                            <div class="h-12 w-12 bg-green-600 rounded-xl flex items-center justify-center shadow-sm">
                                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 00-2 2H10a2 2 0 00-2-2V6m8 0h2a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h2"/>
                                                </svg>
                                            </div>
                                            <div class="ml-4 flex-1">
                                                <p class="text-sm font-semibold text-gray-900">{{ $job->title }}</p>
                                                <p class="text-xs text-gray-600">{{ $job->location }}</p>
                                            </div>
                                            <div class="text-right">
                                                <span class="text-green-600 text-sm font-bold">{{ App\Helpers\SalaryHelper::format($job->salary) }}</span>
                                                <div class="text-xs text-gray-500 mt-1">{{ $job->created_at->diffForHumans() }}</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-16">
                                    <div class="w-20 h-20 bg-emerald-100 rounded-xl flex items-center justify-center mx-auto shadow-sm mb-6">
                                        <svg class="w-12 h-12 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 00-2 2H10a2 2 0 00-2-2V6m8 0h2a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2h2"/>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900 mb-3">Mulai Posting Lowongan</h3>
                                    <p class="text-gray-600 mb-8 max-w-sm mx-auto">Buat lowongan kerja pertama Anda dan mulai mencari kandidat terbaik untuk perusahaan.</p>
                                    <a href="{{ route('umkm.jobs.create') }}" class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold shadow-md hover:shadow-lg transition-all duration-200">
                                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                                        </svg>
                                        Buat Lowongan Baru
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- No Company State -->
            <div class="mt-6">
                <div class="bg-white rounded-xl shadow-lg p-8 text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <h3 class="mt-4 text-xl font-semibold text-gray-900">Profil Perusahaan Belum Lengkap</h3>
                    <p class="mt-2 text-gray-600">Lengkapi profil perusahaan Anda terlebih dahulu untuk mengakses dashboard.</p>
                    <a href="{{ route('umkm.company.create') }}" class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold inline-flex items-center transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                        </svg>
                        Lengkapi Profil
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
