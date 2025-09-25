@extends('layouts.app')

@section('title', 'Riwayat Lamaran')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gov-blue-50 to-gov-gold-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <x-ui.breadcrumb :items="[
            [
                'label' => 'Beranda',
                'url' => route('home'),
                'icon' => '<svg class=\'w-3 h-3 me-2.5\' aria-hidden=\'true\' xmlns=\'http://www.w3.org/2000/svg\' fill=\'currentColor\' viewBox=\'0 0 20 20\'><path d=\'m19.707 9.293-2-2-7-7a1 1 0 0 0-1.414 0l-7 7-2 2a1 1 0 0 0 1.414 1.414L2 10.414V18a2 2 0 0 0 2 2h3a1 1 0 0 0 1-1v-4a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v4a1 1 0 0 0 1 1h3a2 2 0 0 0 2-2v-7.586l.293.293a1 1 0 0 0 1.414-1.414Z\'/></svg>'
            ],
            [
                'label' => 'Jobseeker Dashboard',
                'url' => route('jobseeker.dashboard')
            ],
            [
                'label' => 'Riwayat Lamaran'
            ]
        ]" />

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-sm border border-gov-blue-100 p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gov-blue-900 mb-2">Riwayat Lamaran</h1>
                    <p class="text-gov-blue-600">Pantau dan kelola status lamaran pekerjaan Anda</p>
                </div>
                <div class="flex items-center space-x-3 mt-4 sm:mt-0">
                    <x-ui.button href="{{ route('jobs.index') }}" variant="primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        Cari Lowongan Lain
                    </x-ui.button>
                </div>
            </div>
        </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Filter -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <form method="GET" action="{{ route('jobseeker.applications.index') }}" class="flex items-end space-x-4">
                <div class="flex-1">
                    <label for="status" class="block text-sm font-medium text-gray-700">Filter berdasarkan status</label>
                    <select name="status" id="status" class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Status</option>
                        <option value="diproses" {{ request('status') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="diterima" {{ request('status') === 'diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                    Filter
                </button>
            </form>
        </div>

        @if($applications->count() > 0)
            <div class="bg-white shadow rounded-lg">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-lg font-medium text-gray-900">Daftar Lamaran ({{ $applications->total() }})</h2>
                </div>
                <div class="divide-y divide-gray-200">
                    @foreach($applications as $application)
                        <div class="p-6 hover:bg-gray-50">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <!-- Company Logo -->
                                    @if($application->job->company->logo)
                                        <img src="{{ Storage::url($application->job->company->logo) }}" 
                                             alt="{{ $application->job->company->name }}" 
                                             class="h-12 w-12 rounded-lg object-cover">
                                    @else
                                        <div class="h-12 w-12 bg-blue-600 rounded-lg flex items-center justify-center">
                                            <span class="text-white font-medium">{{ substr($application->job->company->name, 0, 1) }}</span>
                                        </div>
                                    @endif
                                    
                                    <!-- Job Info -->
                                    <div class="ml-4 flex-1">
                                        <h3 class="text-lg font-medium text-gray-900">{{ $application->job->title }}</h3>
                                        <p class="text-sm text-gray-600">{{ $application->job->company->name }}</p>
                                        <div class="flex items-center mt-1 text-sm text-gray-500">
                                            <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ $application->job->location }}
                                            
                                            <svg class="flex-shrink-0 ml-4 mr-1.5 h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                                            </svg>
                                            {{ App\Helpers\SalaryHelper::format($application->job->salary) }}
                                        </div>
                                        
                                        <div class="flex items-center mt-2 text-xs text-gray-500">
                                            <svg class="flex-shrink-0 mr-1.5 h-4 w-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                            </svg>
                                            Melamar {{ $application->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Status and Actions -->
                                <div class="flex items-center space-x-4">
                                    <!-- Status -->
                                    <div class="text-center">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                            @if($application->status === 'diproses') bg-yellow-100 text-yellow-800
                                            @elseif($application->status === 'diterima') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            @if($application->status === 'diproses')
                                                <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                </svg>
                                                Sedang Diproses
                                            @elseif($application->status === 'diterima')
                                                <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                Diterima 🎉
                                            @else
                                                <svg class="-ml-0.5 mr-1.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                </svg>
                                                Tidak Lolos
                                            @endif
                                        </span>
                                        
                                        @if($application->status === 'diterima')
                                            <p class="text-xs text-green-600 mt-1 font-medium">
                                                Selamat! Tunggu konfirmasi selanjutnya
                                            </p>
                                        @elseif($application->status === 'diproses')
                                            <p class="text-xs text-yellow-600 mt-1">
                                                Perusahaan sedang meninjau lamaran Anda
                                            </p>
                                        @else
                                            <p class="text-xs text-gray-500 mt-1">
                                                Tetap semangat! Ada banyak peluang lain
                                            </p>
                                        @endif
                                    </div>
                                    
                                    <!-- Actions -->
                                    <div class="flex flex-col space-y-2">
                                        <a href="{{ route('jobs.show', $application->job) }}" 
                                           class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                            Lihat Lowongan
                                        </a>
                                        @if($application->cv_file)
                                            <a href="{{ Storage::url($application->cv_file) }}" 
                                               target="_blank" 
                                               class="text-gray-600 hover:text-gray-900 text-sm font-medium">
                                                Lihat CV
                                            </a>
                                        @endif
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
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada lamaran</h3>
                    <p class="mt-1 text-sm text-gray-500">Mulai melamar pekerjaan yang sesuai dengan minat dan keahlian Anda.</p>
                    <div class="mt-6">
                        <a href="{{ route('jobs.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium">
                            Cari Lowongan Kerja
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
