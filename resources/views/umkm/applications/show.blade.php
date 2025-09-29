@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="mb-6 flex items-center text-sm text-gray-500">
            <a href="{{ route('umkm.dashboard') }}" class="hover:text-gov-blue transition-colors">Dashboard UMKM</a>
            <svg class="mx-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('umkm.applications.index') }}" class="hover:text-gov-blue transition-colors">Lamaran Masuk</a>
            <svg class="mx-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-900 font-medium">Detail Lamaran</span>
        </nav>

        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Detail Pelamar</h1>
                    <p class="text-gray-600 mt-2">{{ $application->job->title }}</p>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="px-4 py-2 rounded-full text-sm font-medium
                        @if($application->status == 'diproses') bg-yellow-100 text-yellow-800
                        @elseif($application->status == 'diterima') bg-green-100 text-green-800
                        @elseif($application->status == 'ditolak') bg-red-100 text-red-800
                        @endif">
                        {{ ucfirst($application->status) }}
                    </span>
                </div>
            </div>
            
            <!-- Navigation -->
            <div class="flex space-x-4">
                <a href="{{ route('umkm.applications.index') }}" 
                   class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Content -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Personal Information -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-1 h-8 bg-gov-blue rounded-full mr-4"></div>
                        Data Pribadi
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                            <p class="text-gray-900 font-medium">{{ $application->full_name ?? $application->user->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Email</label>
                            <p class="text-gray-900">{{ $application->user->email }}</p>
                        </div>
                        @if($application->phone)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Nomor Telepon</label>
                            <p class="text-gray-900">{{ $application->phone }}</p>
                        </div>
                        @endif
                        @if($application->birth_date)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Tanggal Lahir</label>
                            <p class="text-gray-900">{{ \Carbon\Carbon::parse($application->birth_date)->format('d F Y') }}</p>
                        </div>
                        @endif
                        @if($application->gender)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Jenis Kelamin</label>
                            <p class="text-gray-900">{{ ucfirst($application->gender) }}</p>
                        </div>
                        @endif
                        @if($application->address)
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Alamat</label>
                            <p class="text-gray-900">{{ $application->address }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Education -->
                @if($application->education_level || $application->institution)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-1 h-8 bg-emerald-500 rounded-full mr-4"></div>
                        Pendidikan
                    </h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($application->education_level)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Tingkat Pendidikan</label>
                            <p class="text-gray-900 font-medium">{{ $application->education_level }}</p>
                        </div>
                        @endif
                        @if($application->institution)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Institusi</label>
                            <p class="text-gray-900">{{ $application->institution }}</p>
                        </div>
                        @endif
                        @if($application->major)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Jurusan</label>
                            <p class="text-gray-900">{{ $application->major }}</p>
                        </div>
                        @endif
                        @if($application->graduation_year)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Tahun Lulus</label>
                            <p class="text-gray-900">{{ $application->graduation_year }}</p>
                        </div>
                        @endif
                    </div>
                </div>
                @endif

                <!-- Work Experience -->
                @if($application->work_experience)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-1 h-8 bg-yellow-500 rounded-full mr-4"></div>
                        Pengalaman Kerja
                    </h2>
                    
                    @php
                        $experiences = json_decode($application->work_experience, true) ?? [];
                    @endphp
                    
                    @forelse($experiences as $experience)
                    <div class="border border-gray-200 rounded-xl p-6 mb-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @if(!empty($experience['company']))
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-1">Perusahaan</label>
                                <p class="text-gray-900 font-medium">{{ $experience['company'] }}</p>
                            </div>
                            @endif
                            @if(!empty($experience['position']))
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-1">Posisi</label>
                                <p class="text-gray-900">{{ $experience['position'] }}</p>
                            </div>
                            @endif
                            @if(!empty($experience['start_date']))
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-1">Periode Mulai</label>
                                <p class="text-gray-900">{{ \Carbon\Carbon::parse($experience['start_date'])->format('F Y') }}</p>
                            </div>
                            @endif
                            @if(!empty($experience['end_date']))
                            <div>
                                <label class="block text-sm font-semibold text-gray-600 mb-1">Periode Selesai</label>
                                <p class="text-gray-900">{{ \Carbon\Carbon::parse($experience['end_date'])->format('F Y') }}</p>
                            </div>
                            @endif
                            @if(!empty($experience['description']))
                            <div class="md:col-span-2">
                                <label class="block text-sm font-semibold text-gray-600 mb-1">Deskripsi</label>
                                <p class="text-gray-900">{{ $experience['description'] }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">Fresh Graduate / Belum ada pengalaman kerja</p>
                    @endforelse
                </div>
                @endif

                <!-- Skills -->
                @if($application->skills)
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <div class="w-1 h-8 bg-purple-500 rounded-full mr-4"></div>
                        Keahlian
                    </h2>
                    <p class="text-gray-900">{{ $application->skills }}</p>
                </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-8">
                <!-- Status Update -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Update Status</h3>
                    
                    <form action="{{ route('umkm.applications.update-status', $application) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')
                        
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Status Lamaran</label>
                            <select name="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent">
                                <option value="diproses" {{ $application->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="diterima" {{ $application->status == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="ditolak" {{ $application->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full px-4 py-3 bg-blue-600 text-white font-semibold rounded-xl shadow-sm transition-all duration-200 hover:bg-blue-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            Update Status
                        </button>
                    </form>
                </div>

                <!-- Application Info -->
                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Info Lamaran</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Tanggal Melamar</label>
                            <p class="text-gray-900">{{ $application->created_at->format('d F Y, H:i') }}</p>
                        </div>
                        
                        @if($application->expected_salary)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">Ekspektasi Gaji</label>
                            <p class="text-gray-900">{{ \App\Helpers\SalaryHelper::format($application->expected_salary) }}</p>
                        </div>
                        @endif
                        
                        @if($application->cv_file)
                        <div>
                            <label class="block text-sm font-semibold text-gray-600 mb-1">CV</label>
                            <a href="{{ Storage::url($application->cv_file) }}" target="_blank" 
                               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Download CV
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
