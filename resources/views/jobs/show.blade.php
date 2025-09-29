@extends('layouts.app')

@section('title', $job->title)

@section('content')
<!-- Job Detail Page -->
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="{{ route('home') }}" class="text-gray-500 hover:text-gov-blue transition-colors duration-200">Beranda</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('jobs.index') }}" class="text-gray-500 hover:text-gov-blue transition-colors duration-200">Lowongan Pekerjaan</a>
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-900 font-medium">{{ $job->title }}</span>
            </nav>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Job Header -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex-1">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $job->title }}</h1>
                            <p class="text-xl text-gov-blue font-semibold mb-4">{{ $job->company->name }}</p>
                            
                            <div class="flex flex-wrap items-center gap-4 text-gray-600">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $job->location }}
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                    <span class="font-semibold text-green-600">{{ App\Helpers\SalaryHelper::format($job->salary) }}</span>
                                </div>
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    {{ $job->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        <div class="ml-6">
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <div class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></div>
                                Aktif
                            </span>
                        </div>
                    </div>

                    @auth
                        @if(auth()->user()->role === 'jobseeker')
                            <div class="border-t border-gray-200 pt-6">
                                <a href="{{ route('jobseeker.jobs.apply.form', $job) }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-[#2563eb] via-[#1d4ed8] to-[#0b3bc1] text-white font-bold text-lg rounded-2xl shadow-md transition-all duration-200 hover:shadow-lg hover:from-[#1d4ed8] hover:via-[#1b44b8] hover:to-[#0a329f]">
                                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                    </svg>
                                    Lamar Sekarang
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="border-t border-gray-200 pt-6">
                            <a href="{{ route('login') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-4 bg-gradient-to-r from-[#2563eb] via-[#1d4ed8] to-[#0b3bc1] text-white font-bold text-lg rounded-2xl shadow-md transition-all duration-200 hover:shadow-lg hover:from-[#1d4ed8] hover:via-[#1b44b8] hover:to-[#0a329f]">
                                <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                                </svg>
                                Login untuk Melamar
                            </a>
                        </div>
                    @endauth
                </div>

                <!-- Job Description -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-1 h-8 bg-gov-blue rounded-full mr-4"></div>
                        Deskripsi Pekerjaan
                    </h2>
                    <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                        {!! nl2br(e($job->description)) !!}
                    </div>
                </div>

                <!-- Job Requirements -->
                @if($job->requirements)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                            <div class="w-1 h-8 bg-emerald-500 rounded-full mr-4"></div>
                            Persyaratan
                        </h2>
                        <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                            {!! nl2br(e($job->requirements)) !!}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Company Info -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sticky top-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Tentang Perusahaan</h3>
                    <div class="space-y-4">
                        <div>
                            <h4 class="font-semibold text-gov-blue text-lg">{{ $job->company->name }}</h4>
                            @if($job->company->description)
                                <p class="text-gray-600 text-sm mt-2 leading-relaxed">
                                    {{ Str::limit($job->company->description, 150) }}
                                </p>
                            @endif
                        </div>
                        
                        @if($job->company->address)
                            <div class="flex items-start">
                                <svg class="w-5 h-5 text-gray-400 mr-3 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="text-gray-600 text-sm">{{ $job->company->address }}</span>
                            </div>
                        @endif

                        @if($job->company->phone)
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                <span class="text-gray-600 text-sm">{{ $job->company->phone }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Similar Jobs -->
                @if($similarJobs->count() > 0)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-4">Pekerjaan Serupa</h3>
                        <div class="space-y-4">
                            @foreach($similarJobs as $similarJob)
                                <div class="border border-gray-100 rounded-xl p-4 hover:border-gov-blue hover:shadow-md transition-all duration-200">
                                    <h4 class="font-semibold text-gray-900 mb-2">
                                        <a href="{{ route('jobs.show', $similarJob) }}" class="hover:text-gov-blue transition-colors duration-200">
                                            {{ $similarJob->title }}
                                        </a>
                                    </h4>
                                    <p class="text-sm text-gov-blue font-medium mb-2">{{ $similarJob->company->name }}</p>
                                    <div class="flex items-center justify-between">
                                        <span class="text-xs text-gray-500">{{ $similarJob->location }}</span>
                                        <span class="text-xs font-semibold text-green-600">Rp {{ number_format((float)$similarJob->salary, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
