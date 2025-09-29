@extends('layouts.app')

@section('title', 'Kelola Pelamar')

@section('content')
<div class="min-h-screen bg-gray-50">
    <!-- Header -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <nav class="text-sm text-gray-500 mb-3 flex items-center">
                <a href="{{ route('umkm.dashboard') }}" class="hover:text-gov-blue transition-colors">Dashboard UMKM</a>
                <svg class="mx-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="text-gray-900 font-medium">Lamaran Masuk</span>
            </nav>

            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Kelola Pelamar</h1>
                    <p class="text-gray-600">{{ $company->name }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Filters -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <form method="GET" action="{{ route('umkm.applications.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Status Filter -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                <!-- Job Filter -->
                <div>
                    <label for="job_id" class="block text-sm font-medium text-gray-700">Lowongan</label>
                    <select name="job_id" id="job_id" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Lowongan</option>
                        @foreach($jobs as $job)
                            <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                                {{ $job->title }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit Button -->
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                        Filter
                    </button>
                </div>
            </form>
        </div>

        @if($applications->count() > 0)
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Daftar Pelamar ({{ $applications->total() }})</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($applications as $application)
                        <div class="p-6 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <!-- Avatar -->
                                    <div class="h-12 w-12 bg-blue-600 rounded-full flex items-center justify-center">
                                        <span class="text-white font-medium">{{ substr($application->user->name, 0, 1) }}</span>
                                    </div>
                                    
                                    <!-- Info -->
                                    <div class="ml-4 flex-1">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $application->user->name }}</h3>
                                        <p class="text-sm text-gray-600">{{ $application->user->email }}</p>
                                        <div class="flex items-center mt-1 text-sm text-gray-500">
                                            <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M6 6V5a5 5 0 1110 0v1H6zM4 7a2 2 0 012-2h8a2 2 0 012 2v7a2 2 0 01-2 2H6a2 2 0 01-2-2V7z" clip-rule="evenodd"/>
                                            </svg>
                                            Melamar untuk: <span class="font-medium">{{ $application->job->title }}</span>
                                        </div>
                                        <div class="flex items-center mt-1 text-sm text-gray-500">
                                            <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $application->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status and Actions -->
                                <div class="flex items-center space-x-4">
                                    <!-- Status -->
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($application->status === 'diproses') bg-yellow-100 text-yellow-800
                                        @elseif($application->status === 'diterima') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                    
                                    <!-- Actions -->
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('umkm.applications.show', $application) }}" 
                                           class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                            Lihat Detail
                                        </a>
                                        
                                        <!-- Status Change Dropdown -->
                                        <div class="relative">
                                            <form action="{{ route('umkm.applications.update-status', $application) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" onchange="this.form.submit()" 
                                                        class="text-sm border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500">
                                                    <option value="diproses" {{ $application->status === 'diproses' ? 'selected' : '' }}>
                                                        Diproses
                                                    </option>
                                                    <option value="diterima" {{ $application->status === 'diterima' ? 'selected' : '' }}>
                                                        Terima
                                                    </option>
                                                    <option value="ditolak" {{ $application->status === 'ditolak' ? 'selected' : '' }}>
                                                        Tolak
                                                    </option>
                                                </select>
                                            </form>
                                        </div>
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
