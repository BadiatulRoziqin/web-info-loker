@extends('layouts.app')

@section('title', 'Kelola Lowongan')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600">
                        <svg class="w-3 h-3 me-2.5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z"/>
                        </svg>
                        Beranda
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 6 10">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                        </svg>
                        <a href="{{ route('umkm.dashboard') }}" class="ms-1 text-sm font-medium text-gray-700 hover:text-blue-600 md:ms-2">UMKM Dashboard</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <svg class="w-3 h-3 text-gray-400 mx-1" fill="none" stroke="currentColor" viewBox="0 0 6 10">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                        </svg>
                        <span class="ms-1 text-sm font-medium text-gray-500 md:ms-2">Kelola Lowongan</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-8 mb-8 border border-gray-100">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between">
                <div>
                    <h1 class="text-4xl font-bold text-gray-800 mb-3">Kelola Lowongan</h1>
                    <p class="text-lg text-gray-600">{{ $company->name ?? 'Manajemen lowongan kerja perusahaan' }}</p>
                </div>
                <div class="flex items-center space-x-3 mt-6 lg:mt-0">
                    <a href="{{ route('umkm.jobs.create') }}" 
                       class="inline-flex items-center px-6 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg shadow-sm hover:bg-blue-700 hover:shadow-md transition-all duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Tambah Lowongan
                    </a>
                </div>
            </div>
        </div>

        <!-- Search and Filter -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8 border border-gray-100">
            <form method="GET" action="{{ route('umkm.jobs.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Cari berdasarkan judul lowongan...">
                    </div>
                </div>
                <div class="md:w-48">
                    <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="tutup" {{ request('status') === 'tutup' ? 'selected' : '' }}>Tutup</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                        Filter
                    </button>
                    <a href="{{ route('umkm.jobs.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition-colors duration-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        @if($jobs->count() > 0)
            <!-- Jobs Grid Header -->
            <div class="bg-gradient-to-r from-slate-50 to-gray-50 rounded-2xl p-8 mb-8 border border-slate-200">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-3xl font-bold text-slate-800 mb-3">Daftar Lowongan</h2>
                        <div class="flex items-center gap-4">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
                                <span class="text-slate-600 font-medium">{{ $jobs->total() }} lowongan tersedia</span>
                            </div>
                            <div class="text-slate-400">•</div>
                            <span class="text-slate-500 text-sm">Diperbarui {{ now()->format('d M Y') }}</span>
                        </div>
                    </div>
                    <div class="hidden lg:flex items-center">
                        <div class="bg-white/80 backdrop-blur-sm rounded-xl p-4 shadow-sm border border-white/50">
                            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jobs List -->
            <div class="space-y-6 mb-8">
                @foreach($jobs as $job)
                    <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-500 border border-slate-100 hover:border-slate-200 overflow-hidden">
                        <!-- Card Header - Mobile Optimized -->
                        <div class="bg-gradient-to-r from-slate-50 via-white to-slate-50 px-4 sm:px-8 py-4 sm:py-6 border-b border-slate-100">
                            <div class="flex flex-col gap-4">
                                <!-- Title and Status -->
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <h3 class="text-xl sm:text-2xl font-bold text-slate-800 leading-tight">
                                        {{ $job->title }}
                                    </h3>
                                    @if($job->status === 'aktif')
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs sm:text-sm font-semibold bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-700 border border-emerald-200 self-start">
                                            <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-emerald-400 rounded-full mr-2 animate-pulse"></div>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs sm:text-sm font-semibold bg-gradient-to-r from-slate-50 to-gray-50 text-slate-600 border border-slate-200 self-start">
                                            <div class="w-1.5 h-1.5 sm:w-2 sm:h-2 bg-slate-400 rounded-full mr-2"></div>
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </div>
                                
                                <!-- Job Info - Mobile Responsive Grid -->
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-6">
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-blue-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="font-medium text-sm sm:text-base text-slate-700 truncate">{{ $job->location }}</span>
                                    </div>
                                    
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-emerald-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582z"/>
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                        <span class="font-semibold text-sm sm:text-base text-emerald-700">{{ App\Helpers\SalaryHelper::format($job->salary) }}</span>
                                    </div>
                                    
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 sm:w-8 sm:h-8 bg-purple-50 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-purple-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 115 5v1H1v-1a5 5 0 015-5z"/>
                                            </svg>
                                        </div>
                                        <span class="font-medium text-sm sm:text-base text-slate-700">{{ $job->applications->count() }} Pelamar</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Content - Responsive Design -->
                        <div class="px-4 sm:px-8 py-4 sm:py-6">
                            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                                <!-- Job Description - Left Column (Mobile: Full width, Desktop: 2/3) -->
                                <div class="lg:col-span-2 space-y-6">
                                    <div>
                                        <h4 class="text-base sm:text-lg font-semibold text-slate-800 mb-3 flex items-center gap-2">
                                            <div class="w-1 h-5 sm:h-6 bg-blue-500 rounded-full"></div>
                                            Deskripsi Pekerjaan
                                        </h4>
                                        <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                                            {{ Str::limit($job->description, 200) }}
                                        </p>
                                    </div>

                                    <!-- Timestamp Info -->
                                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-4">
                                        <div class="flex items-center gap-2 px-3 py-2 bg-slate-50 rounded-lg">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            <span class="text-xs sm:text-sm font-medium text-slate-600">Dibuat {{ $job->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="flex items-center gap-2 px-3 py-2 bg-slate-50 rounded-lg">
                                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                            <span class="text-xs sm:text-sm font-medium text-slate-600">Diperbarui {{ $job->updated_at->diffForHumans() }}</span>
                                        </div>
                                    </div>

                                    <!-- Mobile Action Section -->
                                    <div class="lg:hidden">
                                        <div class="bg-gradient-to-br from-slate-50 to-white p-4 rounded-xl border border-slate-100">
                                            <h5 class="text-xs font-semibold text-slate-700 mb-3 uppercase tracking-wide">Kelola Lowongan</h5>
                                            <div class="space-y-2">
                                                <a href="{{ route('umkm.jobs.show', $job) }}" 
                                                   class="w-full inline-flex items-center justify-center px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-semibold rounded-xl active:scale-95 transition-all duration-200 shadow-sm">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    Lihat Detail
                                                </a>
                                                
                                                <div class="grid grid-cols-2 gap-2">
                                                    <a href="{{ route('umkm.jobs.edit', $job) }}" 
                                                       class="inline-flex items-center justify-center px-3 py-2.5 bg-gradient-to-r from-slate-100 to-slate-200 text-slate-700 text-sm font-semibold rounded-lg active:scale-95 transition-all duration-200">
                                                        <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                        Edit
                                                    </a>
                                                    
                                                    <form action="{{ route('umkm.jobs.destroy', $job) }}" method="POST" class="inline" 
                                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" 
                                                                class="w-full inline-flex items-center justify-center px-3 py-2.5 bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-semibold rounded-lg active:scale-95 transition-all duration-200">
                                                            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1-1H8a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Desktop Action Panel - Right Sidebar (Desktop: 1/3) -->
                                <div class="hidden lg:flex lg:col-span-1 flex-col justify-start">
                                    <div class="bg-gradient-to-br from-slate-50 to-white p-6 rounded-xl border border-slate-100 sticky top-4">
                                        <h5 class="text-sm font-semibold text-slate-700 mb-4 uppercase tracking-wide">Kelola Lowongan</h5>
                                        <div class="space-y-3">
                                            <a href="{{ route('umkm.jobs.show', $job) }}" 
                                               class="w-full inline-flex items-center justify-center px-5 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white text-sm font-semibold rounded-xl hover:from-blue-700 hover:to-blue-800 transform hover:scale-[1.02] transition-all duration-200 shadow-sm hover:shadow-md">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                Lihat Detail
                                            </a>
                                            
                                            <a href="{{ route('umkm.jobs.edit', $job) }}" 
                                               class="w-full inline-flex items-center justify-center px-5 py-3 bg-gradient-to-r from-slate-100 to-slate-200 text-slate-700 text-sm font-semibold rounded-xl hover:from-slate-200 hover:to-slate-300 transform hover:scale-[1.02] transition-all duration-200 shadow-sm hover:shadow-md">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                                Edit Lowongan
                                            </a>
                                            
                                            <form action="{{ route('umkm.jobs.destroy', $job) }}" method="POST" class="w-full" 
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="w-full inline-flex items-center justify-center px-5 py-3 bg-gradient-to-r from-red-500 to-red-600 text-white text-sm font-semibold rounded-xl hover:from-red-600 hover:to-red-700 transform hover:scale-[1.02] transition-all duration-200 shadow-sm hover:shadow-md">
                                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1-1H8a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                    Hapus Lowongan
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <!-- Pagination -->
            <div class="flex justify-center">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 px-4 py-3">
                    {{ $jobs->links() }}
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-xl shadow-lg border border-gray-100">
                <div class="text-center py-16 px-8">
                    <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V6m8 0H8"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-3">Belum Ada Lowongan</h3>
                    <p class="text-gray-600 mb-8 max-w-md mx-auto leading-relaxed">
                        Anda belum memiliki lowongan kerja. Mulai dengan membuat lowongan pertama untuk menarik kandidat terbaik.
                    </p>
                    <div class="space-y-4">
                        <a href="{{ route('umkm.jobs.create') }}" 
                           class="inline-flex items-center px-8 py-3 bg-blue-600 text-white text-sm font-medium rounded-lg shadow-sm hover:bg-blue-700 hover:shadow-md transition-all duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            Tambah Lowongan Pertama
                        </a>
                        <div class="text-sm text-gray-500">
                            <p>💡 <strong>Tips:</strong> Lowongan yang detail dan menarik akan mendapat lebih banyak pelamar berkualitas</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
