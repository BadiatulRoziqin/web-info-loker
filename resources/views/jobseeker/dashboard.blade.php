@extends('layouts.app')

@section('title', 'Dashboard Pencari Kerja')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Page Header with Breadcrumb -->
    <div class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <div class="py-4">
                <nav class="flex" aria-label="Breadcrumb">
                    <ol class="flex items-center space-x-4">
                        <li>
                            <div class="flex items-center">
                                <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L9 5.414V17a1 1 0 102 0V5.414l5.293 5.293a1 1 0 001.414-1.414l-7-7z"/>
                                </svg>
                                <a href="{{ route('home') }}" class="ml-2 text-sm font-medium text-gray-500 hover:text-blue-600">Beranda</a>
                            </div>
                        </li>
                        <li>
                            <div class="flex items-center">
                                <svg class="h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                                </svg>
                                <span class="ml-2 text-sm font-medium text-blue-600">Dashboard Pencari Kerja</span>
                            </div>
                        </li>
                    </ol>
                </nav>
            </div>
            
            <!-- Header Content -->
            <div class="py-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                    <div class="mb-4 sm:mb-0">
                        <h1 class="text-3xl font-bold text-gray-900">Dashboard Pencari Kerja</h1>
                        <p class="mt-2 text-lg text-gray-600">Selamat datang kembali, <span class="font-semibold text-blue-600">{{ auth()->user()->name }}</span></p>
                        <p class="text-sm text-gray-500">Kelola lamaran dan temukan peluang karir terbaik untuk Anda</p>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <a href="{{ route('jobs.index') }}" class="inline-flex items-center justify-center bg-yellow-400 hover:bg-yellow-500 text-blue-900 px-6 py-3 rounded-lg text-sm font-bold transition-all duration-300 shadow-lg hover:shadow-xl">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                            </svg>
                            Cari Lowongan Kerja
                        </a>
                        <a href="{{ route('jobseeker.profile') }}" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg text-sm font-semibold transition-all duration-300 shadow-md hover:shadow-lg">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/>
                            </svg>
                            Edit Profil Saya
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Analytics Dashboard Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="group bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300 hover:border-blue-200">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center">
                            <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl">
                                <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['total_applications'] }}</p>
                            <p class="text-sm font-medium text-gray-600 mt-1">Total Lamaran</p>
                            <p class="text-xs text-gray-500 mt-1">Keseluruhan posisi yang dilamar</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300 hover:border-yellow-200">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center">
                            <div class="p-3 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl">
                                <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_applications'] }}</p>
                            <p class="text-sm font-medium text-gray-600 mt-1">Menunggu Review</p>
                            <p class="text-xs text-gray-500 mt-1">Dalam proses seleksi</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300 hover:border-green-200">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center">
                            <div class="p-3 bg-gradient-to-br from-green-500 to-green-600 rounded-xl">
                                <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['accepted_applications'] }}</p>
                            <p class="text-sm font-medium text-gray-600 mt-1">Diterima</p>
                            <p class="text-xs text-gray-500 mt-1">Berhasil lolos seleksi</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="group bg-white rounded-xl shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300 hover:border-red-200">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center">
                            <div class="p-3 bg-gradient-to-br from-red-500 to-red-600 rounded-xl">
                                <svg class="h-6 w-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-3xl font-bold text-gray-900">{{ $stats['rejected_applications'] }}</p>
                            <p class="text-sm font-medium text-gray-600 mt-1">Ditolak</p>
                            <p class="text-xs text-gray-500 mt-1">Belum berhasil kali ini</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Dashboard Panels -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            <!-- Recent Applications Panel -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                <svg class="h-5 w-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Lamaran Terbaru</h3>
                        </div>
                        <a href="{{ route('jobseeker.applications.index') }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors duration-300">
                            Kelola Semua
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recentApplications->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentApplications as $application)
                                <div class="group p-4 bg-gray-50 hover:bg-blue-50 rounded-xl border border-gray-200 hover:border-blue-200 transition-all duration-300">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center flex-1">
                                            @if($application->job->company->logo)
                                                <img src="{{ Storage::url($application->job->company->logo) }}" alt="{{ $application->job->company->name }}" class="h-12 w-12 rounded-xl object-cover border-2 border-gray-200 flex-shrink-0">
                                            @else
                                                <div class="h-12 w-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                                    <span class="text-white text-sm font-bold">{{ substr($application->job->company->name, 0, 1) }}</span>
                                                </div>
                                            @endif
                                            <div class="ml-4 flex-1 min-w-0">
                                                <p class="text-sm font-semibold text-gray-900 truncate">{{ $application->job->title }}</p>
                                                <p class="text-sm text-gray-600 truncate">{{ $application->job->company->name }}</p>
                                                <p class="text-xs text-gray-500 mt-1">{{ $application->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                                @if($application->status === 'diproses') bg-yellow-100 text-yellow-800 border border-yellow-200
                                                @elseif($application->status === 'diterima') bg-green-100 text-green-800 border border-green-200
                                                @else bg-red-100 text-red-800 border border-red-200 @endif">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Mulai Mencari Peluang</h3>
                            <p class="text-gray-600 mb-6 max-w-xs mx-auto">Jelajahi lowongan kerja yang tersedia dan lamar posisi yang sesuai dengan minat Anda.</p>
                            <a href="{{ route('jobs.index') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors duration-300">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                                </svg>
                                Cari Lowongan
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recommended Jobs Panel -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                <div class="p-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg mr-3">
                                <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-gray-900">Rekomendasi untuk Anda</h3>
                        </div>
                        <a href="{{ route('jobs.index') }}" class="inline-flex items-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition-colors duration-300">
                            Lihat Semua
                            <svg class="w-4 h-4 ml-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @if($recommendedJobs->count() > 0)
                        <div class="space-y-4">
                            @foreach($recommendedJobs as $job)
                                <div class="group p-4 bg-gray-50 hover:bg-green-50 rounded-xl border border-gray-200 hover:border-green-200 transition-all duration-300">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center flex-1">
                                            @if($job->company->logo)
                                                <img src="{{ Storage::url($job->company->logo) }}" alt="{{ $job->company->name }}" class="h-12 w-12 rounded-xl object-cover border-2 border-gray-200 flex-shrink-0">
                                            @else
                                                <div class="h-12 w-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0">
                                                    <span class="text-white text-sm font-bold">{{ substr($job->company->name, 0, 1) }}</span>
                                                </div>
                                            @endif
                                            <div class="ml-4 flex-1 min-w-0">
                                                <h4 class="text-sm font-semibold text-gray-900 truncate mb-1">{{ $job->title }}</h4>
                                                <p class="text-sm text-gray-600 truncate">{{ $job->company->name }}</p>
                                                <p class="text-sm text-green-600 font-semibold">{{ App\Helpers\SalaryHelper::format($job->salary) }}</p>
                                            </div>
                                        </div>
                                        <div class="ml-4">
                                            <a href="{{ route('jobs.show', $job) }}" class="group-hover:bg-blue-600 group-hover:text-white bg-blue-100 text-blue-700 px-4 py-2 rounded-lg text-xs font-semibold transition-all duration-300 hover:shadow-md">
                                                Lamar Sekarang
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <div class="bg-gray-100 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">Semua Lowongan Sudah Dilamar</h3>
                            <p class="text-gray-600 mb-6 max-w-xs mx-auto">Anda telah melamar semua posisi yang tersedia. Periksa kembali nanti untuk lowongan baru.</p>
                            <a href="{{ route('jobs.index') }}" class="inline-flex items-center bg-yellow-400 hover:bg-yellow-500 text-blue-900 px-6 py-3 rounded-lg font-bold transition-colors duration-300">
                                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z" clip-rule="evenodd"/>
                                </svg>
                                Periksa Lowongan Terbaru
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
