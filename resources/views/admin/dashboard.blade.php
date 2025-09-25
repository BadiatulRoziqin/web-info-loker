@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gov-blue-50 to-gov-gold-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gov-blue-600 hover:text-gov-blue-800 transition-colors duration-200">
                        <svg class="w-3 h-3 me-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                            <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-gray-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                        </svg>
                        <span class="ms-1 text-sm font-medium text-gray-500 md:ms-2">Admin Dashboard</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gov-blue-900 mb-2">Admin Dashboard</h1>
                    <p class="text-gov-blue-600">Selamat datang di panel administrasi platform UMKM Job Hiring</p>
                </div>
                <div class="flex items-center space-x-3 mt-4 sm:mt-0">
                    <span class="inline-flex items-center px-3 py-1.5 bg-gov-gold-100 text-gov-gold-800 text-sm font-medium rounded-full">
                        <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" clip-rule="evenodd"/>
                            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2h8a2 2 0 012 2v6h-1.5l-.25-1.25A2 2 0 0012.31 8H7.69a2 2 0 00-1.94 1.75L5.5 11H4V5z" clip-rule="evenodd"/>
                        </svg>
                        Administrator
                    </span>
                </div>
            </div>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Users -->
            <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 p-6 hover:shadow-md hover:border-gov-blue-200 transition-all duration-200">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-gradient-to-r from-gov-blue-100 to-gov-blue-200">
                        <svg class="h-6 w-6 text-gov-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Pengguna</p>
                        <p class="text-2xl font-bold text-gov-blue-900">{{ number_format($stats['total_users']) }}</p>
                    </div>
                </div>
            </div>

            <!-- Total UMKM -->
            <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 p-6 hover:shadow-md hover:border-gov-blue-200 transition-all duration-200">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-gradient-to-r from-green-100 to-green-200">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">UMKM Terdaftar</p>
                        <p class="text-2xl font-bold text-gov-blue-900">{{ number_format($stats['total_umkm']) }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Jobs -->
            <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 p-6 hover:shadow-md hover:border-gov-blue-200 transition-all duration-200">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-gradient-to-r from-gov-gold-100 to-gov-gold-200">
                        <svg class="h-6 w-6 text-gov-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Lowongan</p>
                        <p class="text-2xl font-bold text-gov-blue-900">{{ number_format($stats['total_jobs']) }}</p>
                    </div>
                </div>
            </div>

            <!-- Total Applications -->
            <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 p-6 hover:shadow-md hover:border-gov-blue-200 transition-all duration-200">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-gradient-to-r from-purple-100 to-purple-200">
                        <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div class="ml-4">
                        <p class="text-sm font-medium text-gray-600">Total Lamaran</p>
                        <p class="text-2xl font-bold text-gov-blue-900">{{ number_format($stats['total_applications']) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Users -->
            <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 hover:shadow-md transition-all duration-200">
                <div class="px-6 py-5 border-b border-gov-blue-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-gradient-to-r from-gov-blue-100 to-gov-blue-200 rounded-lg mr-3">
                                <svg class="h-5 w-5 text-gov-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gov-blue-900">Pengguna Terbaru</h2>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center text-sm text-gov-blue-600 hover:text-gov-blue-800 font-medium transition-colors duration-200">
                            Lihat semua
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @forelse($recent_users as $user)
                        <div class="flex items-center justify-between py-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                            <div class="flex items-center">
                                <div class="h-10 w-10 bg-gradient-to-r from-gov-blue-100 to-gov-blue-200 rounded-full flex items-center justify-center mr-4">
                                    <span class="text-gov-blue-600 font-semibold text-sm">{{ substr($user->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gov-blue-900">{{ $user->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $user->email }}</p>
                                    <p class="text-xs text-gray-500">{{ $user->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $user->role === 'umkm' ? 'bg-green-100 text-green-800 border border-green-200' : 'bg-gov-blue-100 text-gov-blue-800 border border-gov-blue-200' }}">
                                {{ $user->role === 'umkm' ? 'UMKM' : ($user->role === 'jobseeker' ? 'Pencari Kerja' : ucfirst($user->role)) }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M34 40h10v-4a6 6 0 00-10.712-3.714M34 40H14m20 0v-4a9.971 9.971 0 00-.712-3.714M14 40H4v-4a6 6 0 0110.713-3.714M14 40v-4c0-1.313.253-2.566.713-3.714m0 0A9.971 9.971 0 0124 24c4.418 0 8.274 2.867 9.287 6.286"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">Belum ada pengguna terbaru</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Companies -->
            <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 hover:shadow-md transition-all duration-200">
                <div class="px-6 py-5 border-b border-gov-blue-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-gradient-to-r from-green-100 to-green-200 rounded-lg mr-3">
                                <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gov-blue-900">Perusahaan Terbaru</h2>
                        </div>
                        <a href="{{ route('admin.companies.index') }}" class="inline-flex items-center text-sm text-gov-blue-600 hover:text-gov-blue-800 font-medium transition-colors duration-200">
                            Lihat semua
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @forelse($recent_companies as $company)
                        <div class="flex items-center py-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                            <div class="flex items-center flex-1">
                                @if($company->logo)
                                    <img src="{{ asset('storage/' . $company->logo) }}" alt="{{ $company->name }}" class="h-12 w-12 rounded-full object-cover mr-4 border-2 border-gray-100">
                                @else
                                    <div class="h-12 w-12 rounded-full bg-gradient-to-r from-gov-gold-100 to-gov-gold-200 flex items-center justify-center mr-4 border-2 border-gov-gold-200">
                                        <span class="text-gov-gold-700 font-bold text-lg">{{ substr($company->name, 0, 1) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <p class="text-sm font-semibold text-gov-blue-900">{{ $company->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $company->user->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">{{ $company->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">Belum ada perusahaan baru</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Jobs -->
            <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 hover:shadow-md transition-all duration-200">
                <div class="px-6 py-5 border-b border-gov-blue-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-gradient-to-r from-gov-gold-100 to-gov-gold-200 rounded-lg mr-3">
                                <svg class="h-5 w-5 text-gov-gold-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gov-blue-900">Lowongan Terbaru</h2>
                        </div>
                        <a href="{{ route('admin.jobs.index') }}" class="inline-flex items-center text-sm text-gov-blue-600 hover:text-gov-blue-800 font-medium transition-colors duration-200">
                            Lihat semua
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @forelse($recent_jobs as $job)
                        <div class="py-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-gradient-to-r from-gov-gold-100 to-gov-gold-200 rounded-full flex items-center justify-center mr-4">
                                        <svg class="h-5 w-5 text-gov-gold-600" fill="none" stroke="currentColor" viewBox="0 0 20 20">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gov-blue-900">{{ $job->title }}</p>
                                        <p class="text-sm text-gray-600">{{ $job->company->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $job->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $job->status === 'aktif' ? 'bg-green-100 text-green-800 border-green-200' : 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                    {{ ucfirst($job->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">Belum ada lowongan baru</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Applications -->
            <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 hover:shadow-md transition-all duration-200">
                <div class="px-6 py-5 border-b border-gov-blue-100">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-gradient-to-r from-purple-100 to-purple-200 rounded-lg mr-3">
                                <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h2 class="text-lg font-semibold text-gov-blue-900">Lamaran Terbaru</h2>
                        </div>
                        <a href="{{ route('admin.applications.index') }}" class="inline-flex items-center text-sm text-gov-blue-600 hover:text-gov-blue-800 font-medium transition-colors duration-200">
                            Lihat semua
                            <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="p-6">
                    @forelse($recent_applications as $application)
                        <div class="py-4 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 bg-gradient-to-r from-purple-100 to-purple-200 rounded-full flex items-center justify-center mr-4">
                                        <span class="text-purple-600 font-semibold text-sm">{{ substr($application->user->name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <p class="text-sm font-semibold text-gov-blue-900">{{ $application->user->name }}</p>
                                        <p class="text-sm text-gray-600">{{ $application->job->title }} - {{ $application->job->company->name }}</p>
                                        <p class="text-xs text-gray-500">{{ $application->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border 
                                    {{ $application->status === 'diproses' ? 'bg-yellow-100 text-yellow-800 border-yellow-200' : '' }}
                                    {{ $application->status === 'diterima' ? 'bg-green-100 text-green-800 border-green-200' : '' }}
                                    {{ $application->status === 'ditolak' ? 'bg-red-100 text-red-800 border-red-200' : '' }}">
                                    {{ ucfirst($application->status) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <p class="mt-2 text-sm text-gray-500">Belum ada lamaran baru</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
