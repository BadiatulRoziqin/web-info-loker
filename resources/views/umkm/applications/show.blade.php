@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Enhanced Breadcrumb -->
        <nav class="mb-8 flex items-center text-sm">
            <a href="{{ route('umkm.dashboard') }}" class="flex items-center text-gray-500 hover:text-blue-600 transition-colors font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                </svg>
                Dashboard UMKM
            </a>
            <svg class="mx-2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <a href="{{ route('umkm.applications.index') }}" class="flex items-center text-gray-500 hover:text-blue-600 transition-colors font-medium">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                Kelola Pelamar
            </a>
            <svg class="mx-2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
            <span class="text-gray-900 font-bold flex items-center">
                <svg class="w-4 h-4 mr-1 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                Profil Kandidat
            </span>
        </nav>

        <!-- Enhanced Header -->
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 overflow-hidden mb-8">
            <!-- Header Background -->
            <div class="bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 px-8 py-8 text-white relative overflow-hidden">
                <div class="absolute inset-0 bg-black/10"></div>
                <div class="relative z-10">
                    <div class="flex items-start justify-between mb-6">
                        <div class="flex items-start space-x-6">
                            <!-- Avatar -->
                            <div class="relative">
                                <div class="h-20 w-20 bg-white/20 backdrop-blur rounded-2xl flex items-center justify-center shadow-2xl">
                                    <span class="text-white font-bold text-2xl">{{ substr($application->user->name, 0, 1) }}</span>
                                </div>
                                <div class="absolute -bottom-2 -right-2 w-8 h-8 rounded-full border-4 border-white shadow-lg
                                    @if($application->status === 'diproses') bg-yellow-400
                                    @elseif($application->status === 'diterima') bg-green-400  
                                    @else bg-red-400 @endif">
                                </div>
                            </div>
                            
                            <div>
                                <h1 class="text-3xl font-bold mb-2">{{ $application->user->name }}</h1>
                                <div class="flex items-center text-blue-100 mb-3">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0V6a2 2 0 012 2v6a2 2 0 01-2 2H6a2 2 0 01-2-2V8a2 2 0 012-2V6"/>
                                    </svg>
                                    <span class="font-semibold">Melamar untuk: {{ $application->job->title }}</span>
                                </div>
                                <div class="flex items-center text-blue-100">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Melamar {{ $application->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Status Badge -->
                        <div class="text-right">
                            <span class="inline-flex items-center px-6 py-3 rounded-2xl text-sm font-bold shadow-lg backdrop-blur
                                @if($application->status === 'diproses') bg-yellow-400/90 text-yellow-900
                                @elseif($application->status === 'diterima') bg-green-400/90 text-green-900
                                @else bg-red-400/90 text-red-900 @endif">
                                @if($application->status === 'diproses') ⏳ Sedang Diproses
                                @elseif($application->status === 'diterima') ✅ Diterima
                                @else ❌ Ditolak @endif
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Decorative Elements -->
                <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16"></div>
                <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/5 rounded-full -ml-12 -mb-12"></div>
            </div>
            
            <!-- Navigation -->
            <div class="px-8 py-4 bg-gray-50 border-t border-gray-100">
                <div class="flex items-center justify-between">
                    <a href="{{ route('umkm.applications.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-white border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 hover:border-gray-400 transition-all duration-200 shadow-sm hover:shadow-md">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Kembali ke Daftar
                    </a>
                    
                    <div class="flex items-center space-x-2 text-sm text-gray-600">
                        <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>ID Lamaran: #{{ $application->id }}</span>
                    </div>
                </div>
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

            <!-- Enhanced Sidebar -->
            <div class="space-y-8">
                <!-- Status Management Card -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 px-6 py-4 border-b border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 mr-3 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                            Manajemen Status
                        </h3>
                        <p class="text-gray-600 text-sm mt-1">Ubah status lamaran kandidat</p>
                    </div>
                    
                    <div class="p-6">
                        <form action="{{ route('umkm.applications.update-status', $application) }}" method="POST" class="space-y-6">
                            @csrf
                            @method('PUT')
                            
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-3">Status Lamaran</label>
                                <div class="relative">
                                    <select name="status" class="w-full px-4 py-4 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white text-gray-900 font-medium transition-all appearance-none">
                                        <option value="diproses" {{ $application->status == 'diproses' ? 'selected' : '' }}>⏳ Sedang Diproses</option>
                                        <option value="diterima" {{ $application->status == 'diterima' ? 'selected' : '' }}>✅ Diterima</option>
                                        <option value="ditolak" {{ $application->status == 'ditolak' ? 'selected' : '' }}>❌ Ditolak</option>
                                    </select>
                                    <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>
                            
                            <button type="submit" class="w-full px-6 py-4 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center">
                                Update Status
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Application Details Card -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-emerald-50 to-green-50 px-6 py-4 border-b border-gray-100">
                        <h3 class="text-xl font-bold text-gray-900 flex items-center">
                            <svg class="w-6 h-6 mr-3 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            Info Lamaran
                        </h3>
                        <p class="text-gray-600 text-sm mt-1">Detail informasi lamaran</p>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="bg-gray-50 rounded-xl p-4">
                            <label class="block text-sm font-bold text-gray-600 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a2 2 0 012-2h4a2 2 0 012 2v4m-6 8h6m-6 4h6m2 0H7a2 2 0 01-2-2V5a2 2 0 012-2h10a2 2 0 012 2v14a2 2 0 01-2 2z"/>
                                </svg>
                                Tanggal Melamar
                            </label>
                            <p class="text-gray-900 font-semibold text-lg">{{ $application->created_at->format('d F Y') }}</p>
                            <p class="text-gray-600 text-sm">{{ $application->created_at->format('H:i') }} WIB</p>
                        </div>
                        
                        @if($application->expected_salary)
                        <div class="bg-gray-50 rounded-xl p-4">
                            <label class="block text-sm font-bold text-gray-600 mb-2 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                                Ekspektasi Gaji
                            </label>
                            <p class="text-gray-900 font-bold text-xl text-green-600">{{ \App\Helpers\SalaryHelper::format($application->expected_salary) }}</p>
                        </div>
                        @endif
                        
                        @if($application->cv_file)
                        <div class="bg-gray-50 rounded-xl p-4">
                            <label class="block text-sm font-bold text-gray-600 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Curriculum Vitae
                            </label>
                            <a href="{{ Storage::url($application->cv_file) }}" target="_blank" 
                               class="inline-flex items-center px-4 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white rounded-xl shadow-lg hover:shadow-xl transform hover:-translate-y-0.5 transition-all duration-200 font-semibold w-full justify-center">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Download CV
                            </a>
                        </div>
                        @endif

                        <!-- Quick Actions -->
                        <div class="border-t border-gray-200 pt-4">
                            <h4 class="text-sm font-bold text-gray-600 mb-3 flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                                Aksi Cepat
                            </h4>
                            <div class="grid grid-cols-1 gap-2">
                                @if($application->status === 'diproses')
                                <form action="{{ route('umkm.applications.update-status', $application) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="diterima">
                                    <button type="submit" class="w-full px-4 py-2 bg-green-100 hover:bg-green-200 text-green-800 rounded-lg text-sm font-semibold transition-colors flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Terima Kandidat
                                    </button>
                                </form>
                                <form action="{{ route('umkm.applications.update-status', $application) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="status" value="ditolak">
                                    <button type="submit" class="w-full px-4 py-2 bg-red-100 hover:bg-red-200 text-red-800 rounded-lg text-sm font-semibold transition-colors flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                        Tolak Kandidat
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
