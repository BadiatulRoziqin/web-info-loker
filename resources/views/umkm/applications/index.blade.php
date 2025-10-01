@extends('layouts.app')

@section('title', 'Kelola Pelamar')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
    <!-- Enhanced Header -->
    <div class="bg-white shadow-xl border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <nav class="text-sm text-gray-500 mb-4 flex items-center">
                <a href="{{ route('umkm.dashboard') }}" class="flex items-center hover:text-blue-600 transition-colors font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                    </svg>
                    Dashboard UMKM
                </a>
                <svg class="mx-2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-semibold flex items-center">
                    <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    Kelola Pelamar
                </span>
            </nav>

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Manajemen Kandidat</h1>
                    <div class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        <span class="font-medium">{{ $company->name }}</span>
                    </div>
                </div>
                <div class="hidden sm:flex items-center space-x-3">
                    <div class="bg-blue-50 px-4 py-2 rounded-full">
                        <span class="text-blue-700 font-semibold">{{ $applications->total() }}</span>
                        <span class="text-blue-600 text-sm">Total Pelamar</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Enhanced Filters -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-gray-900 mb-2">Filter & Pencarian</h2>
                <p class="text-gray-600">Gunakan filter untuk menemukan kandidat dengan kriteria tertentu</p>
            </div>
            <form method="GET" action="{{ route('umkm.applications.index') }}" id="filterForm" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Status Filter -->
                <div class="group">
                    <label for="status" class="block text-sm font-semibold text-gray-700 mb-3">Status Lamaran</label>
                    <div class="relative">
                        <select name="status" id="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white" onchange="document.getElementById('filterForm').submit()">
                            <option value="">🔍 Semua Status</option>
                            <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>⏳ Diproses</option>
                            <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>✅ Diterima</option>
                            <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                        </select>
                    </div>
                </div>

                <!-- Job Filter -->
                <div class="group">
                    <label for="job_id" class="block text-sm font-semibold text-gray-700 mb-3">Posisi Lowongan</label>
                    <div class="relative">
                        <select name="job_id" id="job_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all bg-white" onchange="document.getElementById('filterForm').submit()">
                            <option value="">📋 Semua Lowongan</option>
                            @foreach($jobs as $job)
                                <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                                    {{ $job->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-xl text-sm font-semibold shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Terapkan Filter
                    </button>
                </div>

                <!-- Reset Filter -->
                <div class="md:col-span-3 flex justify-end mt-4">
                    <a href="{{ route('umkm.applications.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-xl text-sm font-medium transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Reset Filter
                    </a>
                </div>
            </form>
        </div>

        @if($applications->count() > 0)
            <!-- Enhanced Applications List -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-8 py-6 border-b border-gray-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-900 flex items-center">
                                <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Daftar Kandidat
                            </h2>
                            <p class="text-gray-600 mt-1">{{ $applications->total() }} kandidat ditemukan</p>
                        </div>
                        <div class="bg-white px-4 py-2 rounded-full shadow-sm">
                            <span class="text-sm text-gray-600">Total: </span>
                            <span class="font-bold text-blue-600">{{ $applications->total() }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="divide-y divide-gray-100">
                    @foreach($applications as $application)
                        <div class="p-8 hover:bg-gray-50 transition-all duration-200 group">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-6 flex-1">
                                    <!-- Enhanced Avatar -->
                                    <div class="relative">
                                        <div class="h-16 w-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg group-hover:shadow-xl transition-shadow duration-200">
                                            <span class="text-white font-bold text-xl">{{ substr($application->user->name, 0, 1) }}</span>
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 w-6 h-6 rounded-full border-2 border-white
                                            @if($application->status === 'diproses') bg-yellow-400
                                            @elseif($application->status === 'diterima') bg-green-400  
                                            @else bg-red-400 @endif">
                                        </div>
                                    </div>
                                    
                                    <!-- Enhanced Info -->
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-start justify-between mb-3">
                                            <div>
                                                <h3 class="text-xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">{{ $application->user->name }}</h3>
                                                <p class="text-gray-600 mt-1 flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                                    </svg>
                                                    {{ $application->user->email }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <!-- Job Info Card -->
                                        <div class="bg-gray-50 rounded-xl p-4 mb-4">
                                            <div class="flex items-center text-sm text-gray-600 mb-2">
                                                <svg class="flex-shrink-0 mr-2 h-4 w-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                                                </svg>
                                                <span class="font-semibold text-gray-700">Posisi yang dilamar:</span>
                                            </div>
                                            <p class="font-bold text-gray-900 text-lg">{{ $application->job->title }}</p>
                                        </div>
                                        
                                        <!-- Meta Info -->
                                        <div class="flex items-center space-x-6 text-sm text-gray-500">
                                            <div class="flex items-center">
                                                <svg class="flex-shrink-0 mr-2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                </svg>
                                                <span>{{ $application->created_at->diffForHumans() }}</span>
                                            </div>
                                            @if($application->expected_salary)
                                            <div class="flex items-center">
                                                <svg class="flex-shrink-0 mr-2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                                </svg>
                                                <span>Ekspektasi: {{ \App\Helpers\SalaryHelper::format($application->expected_salary) }}</span>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Enhanced Actions Panel -->
                                <div class="flex flex-col items-end space-y-4 ml-6">
                                    <!-- Status Badge -->
                                    <div class="flex items-center space-x-3">
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold shadow-sm
                                            @if($application->status === 'diproses') bg-yellow-100 text-yellow-800 border border-yellow-200
                                            @elseif($application->status === 'diterima') bg-green-100 text-green-800 border border-green-200
                                            @else bg-red-100 text-red-800 border border-red-200 @endif">
                                            @if($application->status === 'diproses') ⏳ Diproses
                                            @elseif($application->status === 'diterima') ✅ Diterima  
                                            @else ❌ Ditolak @endif
                                        </span>
                                    </div>
                                    
                                    <!-- Action Buttons -->
                                    <div class="flex flex-col space-y-2 w-full min-w-[200px]">
                                        <a href="{{ route('umkm.applications.show', $application) }}" 
                                           class="inline-flex items-center justify-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl shadow-sm hover:shadow-md transition-all duration-200 transform hover:-translate-y-0.5">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            Lihat Detail
                                        </a>
                                        
                                        <!-- Enhanced Status Selector -->
                                        <form action="{{ route('umkm.applications.update-status', $application) }}" method="POST" class="w-full">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" onchange="this.form.submit()" 
                                                    class="w-full px-4 py-2 border border-gray-300 rounded-xl text-sm font-medium focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white shadow-sm">
                                                <option value="diproses" {{ $application->status === 'diproses' ? 'selected' : '' }}>⏳ Diproses</option>
                                                <option value="diterima" {{ $application->status === 'diterima' ? 'selected' : '' }}>✅ Terima</option>
                                                <option value="ditolak" {{ $application->status === 'ditolak' ? 'selected' : '' }}>❌ Tolak</option>
                                            </select>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            
            <!-- Pagination -->
            <div class="mt-6">
                {{ $applications->appends(request()->query())->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white shadow rounded-lg">
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada pelamar</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        @if($jobs->count() === 0)
                            Buat lowongan kerja terlebih dahulu untuk mulai menerima lamaran.
                        @else
                            Lamaran akan muncul di sini ketika ada yang melamar lowongan Anda.
                        @endif
                    </p>
                    @if($jobs->count() === 0)
                        <div class="mt-6">
                            <a href="{{ route('umkm.jobs.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                                + Posting Lowongan
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
