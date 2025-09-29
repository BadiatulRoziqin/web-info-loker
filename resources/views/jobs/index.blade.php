@extends('layouts.app')

@section('title', 'Lowongan Pekerjaan')

@section('content')
<!-- Jobs Listing Page with Professional Design -->
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-slate-100">
    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-[#1d4ed8] via-[#173cc2] to-[#10248f] relative overflow-hidden">
        <div class="absolute inset-0 bg-white/5 mix-blend-soft-light"></div>
        <div class="absolute top-[-6rem] left-[-4rem] w-[28rem] h-[28rem] bg-white/15 rounded-full blur-3xl"></div>
        <div class="absolute bottom-[-5rem] right-[-3rem] w-[24rem] h-[24rem] bg-[#0f2c9c]/30 rounded-full blur-3xl"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
            <div class="text-center">
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">
                    Temukan Pekerjaan 
                    <span class="text-gov-gold">Impian Anda</span>
                </h1>
                <p class="text-xl sm:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto">
                    Bergabunglah dengan ribuan pencari kerja yang telah menemukan karir terbaik mereka melalui platform kami
                </p>
                
                <!-- Search Form -->
                <div class="max-w-4xl mx-auto">
                    <form method="GET" action="{{ route('jobs.index') }}" class="bg-white/95 backdrop-blur-sm rounded-2xl p-6 shadow-2xl border border-white/20">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Kata Kunci</label>
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white" 
                                       placeholder="Cari pekerjaan...">
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">Lokasi</label>
                                <select name="location" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white">
                                    <option value="">Semua Lokasi</option>
                                    @foreach($locations as $location)
                                        <option value="{{ $location }}" {{ request('location') == $location ? 'selected' : '' }}>
                                            {{ $location }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">&nbsp;</label>
                                <button type="submit" class="w-full bg-gradient-to-r from-[#2563eb] via-[#1d4ed8] to-[#0b3bc1] text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 shadow-md hover:shadow-lg hover:from-[#1d4ed8] hover:via-[#1b44b8] hover:to-[#0a329f]">
                                    <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    Cari Pekerjaan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Jobs Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        @if($jobs->count() > 0)
            <!-- Results Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">
                        Lowongan Tersedia
                    </h2>
                    <p class="text-gray-600">
                        Menampilkan {{ $jobs->count() }} dari {{ $jobs->total() }} lowongan pekerjaan
                    </p>
                </div>
            </div>

            <!-- Jobs Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                @foreach($jobs as $job)
                    <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-gray-100 overflow-hidden group hover:scale-[1.02]">
                        <!-- Job Card Header -->
                        <div class="p-6 border-b border-gray-100">
                            <div class="flex items-start justify-between mb-4">
                                <div class="flex-1">
                                    <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-gov-blue transition-colors duration-200">
                                        {{ $job->title }}
                                    </h3>
                                    <p class="text-gov-blue font-semibold">{{ $job->company->name }}</p>
                                </div>
                                <div class="ml-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <div class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></div>
                                        Aktif
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Job Info -->
                            <div class="space-y-3">
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    {{ $job->location }}
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                    <span class="font-semibold text-green-600">{{ App\Helpers\SalaryHelper::format($job->salary) }}</span>
                                </div>
                                <div class="flex items-center text-gray-600">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                    </svg>
                                    {{ $job->applications->count() }} pelamar
                                </div>
                            </div>
                        </div>

                        <!-- Job Description -->
                        <div class="p-6">
                            <p class="text-gray-600 text-sm leading-relaxed mb-4">
                                {{ Str::limit($job->description, 120) }}
                            </p>
                            
                            <div class="flex items-center justify-between">
                                <span class="text-xs text-gray-500">
                                    {{ $job->created_at->diffForHumans() }}
                                </span>
                                <a href="{{ route('jobs.show', $job) }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-[#2563eb] via-[#1d4ed8] to-[#0b3bc1] text-white font-semibold rounded-lg transition-all duration-200 shadow-md hover:shadow-lg hover:from-[#1d4ed8] hover:via-[#1b44b8] hover:to-[#0a329f]">
                                    Lihat Detail
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="flex justify-center">
                {{ $jobs->withQueryString()->links() }}
            </div>

        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Tidak Ada Lowongan Ditemukan</h3>
                <p class="text-gray-600 mb-6">Coba ubah kata kunci pencarian atau filter lokasi Anda.</p>
                <a href="{{ route('jobs.index') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-[#2563eb] via-[#1d4ed8] to-[#0b3bc1] text-white font-semibold rounded-xl transition-all duration-200 shadow-md hover:shadow-lg hover:from-[#1d4ed8] hover:via-[#1b44b8] hover:to-[#0a329f]">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Lihat Semua Lowongan
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
