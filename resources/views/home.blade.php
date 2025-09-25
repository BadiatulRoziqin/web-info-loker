@extends('layouts.app')

@section('title', 'Sistem Informasi Rekrutmen UMKM - Kementerian Koperasi dan UKM RI')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 overflow-hidden">
    <!-- Enhanced Background Pattern -->
    <div class="absolute inset-0 bg-gradient-to-r from-yellow-400/8 via-yellow-300/5 to-transparent"></div>
    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 60 60"%3E%3Cg fill="%23ffffff" fill-opacity="0.02"%3E%3Cpath d="M30 30c0 16.5-13.5 30-30 30s-30-13.5-30-30 13.5-30 30-30 30 13.5 30 30z"/%3E%3C/g%3E%3C/svg%3E')]"></div>
    <div class="absolute top-0 right-0 -mt-40 -mr-40 w-80 h-80 bg-yellow-400/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -mb-40 -ml-40 w-80 h-80 bg-blue-400/5 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 md:py-28">
        <div class="text-center">
            <!-- Enhanced Government Badge - Mobile Optimized -->
            <div class="inline-flex items-center bg-white/15 backdrop-blur-md rounded-full px-4 sm:px-8 py-3 sm:py-4 mb-8 md:mb-12 border border-white/20 shadow-2xl max-w-xs sm:max-w-none mx-auto">
                <div class="h-6 w-6 sm:h-8 sm:w-8 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-full flex items-center justify-center mr-2 sm:mr-4 shadow-lg flex-shrink-0">
                    <svg class="h-3 w-3 sm:h-5 sm:w-5 text-blue-900" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
                <span class="text-white font-bold text-xs sm:text-base tracking-wide text-center leading-tight">Platform Resmi Kementerian Koperasi dan UKM RI</span>
            </div>
            
            <!-- Enhanced Title - Mobile Optimized -->
            <h1 class="text-3xl sm:text-5xl md:text-7xl lg:text-8xl font-black mb-6 md:mb-8 text-white leading-[0.9] tracking-tight">
                <span class="block">Sistem Informasi</span>
                <span class="bg-gradient-to-r from-yellow-400 via-yellow-300 to-yellow-500 bg-clip-text text-transparent block mt-1 md:mt-2">
                    Rekrutmen UMKM
                </span>
            </h1>
            
            <!-- Enhanced Subtitle - Mobile Optimized -->
            <p class="text-lg sm:text-xl md:text-2xl lg:text-3xl mb-10 md:mb-16 text-white max-w-4xl mx-auto leading-relaxed font-light px-4">
                Platform resmi untuk menghubungkan UMKM dengan tenaga kerja berkualitas,
                <br class="hidden md:block">
                <span class="text-yellow-300 font-medium">mendukung pertumbuhan ekonomi nasional</span> melalui pemberdayaan usaha mikro, kecil, dan menengah.
            </p>
            
            <!-- Enhanced CTA Buttons - Mobile Optimized -->
            <div class="flex flex-col sm:flex-row gap-4 md:gap-8 justify-center items-center mb-12 md:mb-16 px-4">
                <a href="{{ route('register') }}?role=jobseeker" class="group relative bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-blue-900 font-bold py-4 md:py-6 px-8 md:px-12 rounded-2xl text-lg md:text-xl transition-all duration-300 shadow-2xl hover:shadow-yellow-500/25 transform hover:-translate-y-2 flex items-center w-full sm:min-w-[280px] justify-center">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-2xl"></div>
                    <svg class="w-5 h-5 md:w-7 md:h-7 mr-2 md:mr-4 group-hover:scale-110 transition-transform duration-300 relative z-10" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                    </svg>
                    <span class="relative z-10">Cari Peluang Kerja</span>
                </a>
                <a href="{{ route('register') }}?role=umkm" class="group relative bg-transparent border-2 md:border-3 border-white hover:border-white hover:bg-white hover:text-blue-900 text-white font-bold py-4 md:py-6 px-8 md:px-12 rounded-2xl text-lg md:text-xl transition-all duration-300 backdrop-blur-sm flex items-center w-full sm:min-w-[280px] justify-center">
                    <svg class="w-5 h-5 md:w-7 md:h-7 mr-2 md:mr-4 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm3 5a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"/>
                    </svg>
                    Daftar UMKM
                </a>
            </div>
            
            <!-- Trust Indicators - Mobile Optimized -->
            <div class="flex flex-col sm:flex-row flex-wrap justify-center items-center gap-4 md:gap-12 px-4">
                <div class="flex items-center backdrop-blur-sm bg-white/10 rounded-full px-4 md:px-6 py-2 md:py-3 border border-white/20 w-full sm:w-auto">
                    <svg class="w-4 h-4 md:w-6 md:h-6 mr-2 md:mr-3 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm3 5a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-bold text-white text-sm md:text-lg text-center">{{ number_format($stats['total_companies']) }}+ UMKM Terdaftar</span>
                </div>
                <div class="flex items-center backdrop-blur-sm bg-white/10 rounded-full px-4 md:px-6 py-2 md:py-3 border border-white/20 w-full sm:w-auto">
                    <svg class="w-4 h-4 md:w-6 md:h-6 mr-2 md:mr-3 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12a3 3 0 003-3a3 3 0 00-3-3a3 3 0 00-3 3a3 3 0 003 3z"/>
                        <path d="M9 14a6.978 6.978 0 00-6.936 6H15.936A6.978 6.978 0 009 14z"/>
                    </svg>
                    <span class="font-bold text-white text-sm md:text-lg text-center">{{ number_format($stats['total_jobseekers']) }}+ Pencari Kerja</span>
                </div>
                <div class="flex items-center backdrop-blur-sm bg-white/10 rounded-full px-4 md:px-6 py-2 md:py-3 border border-white/20 w-full sm:w-auto">
                    <svg class="w-4 h-4 md:w-6 md:h-6 mr-2 md:mr-3 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-bold text-white text-sm md:text-lg text-center">{{ number_format($stats['total_jobs']) }}+ Lowongan Aktif</span>
                </div>
            </div>
        </div>
    </div>
    
</div>

<!-- Statistics Section -->
<div class="relative bg-gradient-to-br from-gray-50 via-white to-blue-50/30 py-28 overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-yellow-400/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-400/5 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <div class="inline-flex items-center bg-blue-100 text-blue-800 font-bold px-6 py-3 rounded-full mb-8">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V4a2 2 0 00-2-2H6zm1 2a1 1 0 000 2h6a1 1 0 100-2H7zm6 7a1 1 0 011 1v3a1 1 0 11-2 0v-3a1 1 0 011-1zm-3 3a1 1 0 100 2h.01a1 1 0 100-2H10zm-4 1a1 1 0 011-1h.01a1 1 0 110 2H7a1 1 0 01-1-1zm1-4a1 1 0 100 2h.01a1 1 0 100-2H7zm2 1a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1zm4-4a1 1 0 100 2h.01a1 1 0 100-2H13zM9 9a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1zM7 8a1 1 0 000 2h.01a1 1 0 000-2H7z" clip-rule="evenodd"/>
                </svg>
                Dampak Nyata
            </div>
            <h2 class="text-4xl md:text-6xl font-black mb-6 text-blue-900 leading-tight">
                Membangun Ekonomi 
                <span class="bg-gradient-to-r from-yellow-600 to-yellow-500 bg-clip-text text-transparent">Indonesia Bersama</span>
            </h2>
            <p class="text-2xl text-blue-700 max-w-4xl mx-auto leading-relaxed font-light">
                Bergabunglah dengan ribuan UMKM dan pekerja yang telah merasakan manfaat 
                <span class="font-semibold text-yellow-600">platform rekrutmen resmi pemerintah</span>
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- UMKM Card -->
            <div class="group text-center transform hover:-translate-y-2 transition-all duration-500">
                <div class="relative bg-white rounded-3xl p-10 shadow-xl hover:shadow-2xl border border-blue-100 backdrop-blur-sm overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-500/10 to-transparent rounded-full -mr-16 -mt-16"></div>
                    <div class="relative">
                        <div class="bg-gradient-to-br from-blue-500 to-blue-600 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm3 5a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="text-5xl font-black text-blue-600 mb-3 tracking-tight">{{ number_format($stats['total_companies']) }}</div>
                        <div class="text-blue-800 font-bold text-lg">UMKM Bergabung</div>
                        <div class="text-blue-600 text-sm mt-2">Perusahaan Terdaftar</div>
                    </div>
                </div>
            </div>
            
            <!-- Jobseekers Card -->
            <div class="group text-center transform hover:-translate-y-2 transition-all duration-500">
                <div class="relative bg-white rounded-3xl p-10 shadow-xl hover:shadow-2xl border border-yellow-100 backdrop-blur-sm overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-yellow-500/10 to-transparent rounded-full -mr-16 -mt-16"></div>
                    <div class="relative">
                        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12a3 3 0 003-3a3 3 0 00-3-3a3 3 0 00-3 3a3 3 0 003 3z"/>
                                <path d="M9 14a6.978 6.978 0 00-6.936 6H15.936A6.978 6.978 0 009 14z"/>
                            </svg>
                        </div>
                        <div class="text-5xl font-black text-yellow-600 mb-3 tracking-tight">{{ number_format($stats['total_jobseekers']) }}</div>
                        <div class="text-blue-800 font-bold text-lg">Pencari Kerja</div>
                        <div class="text-yellow-600 text-sm mt-2">Pengguna Aktif</div>
                    </div>
                </div>
            </div>
            
            <!-- Jobs Card -->
            <div class="group text-center transform hover:-translate-y-2 transition-all duration-500">
                <div class="relative bg-white rounded-3xl p-10 shadow-xl hover:shadow-2xl border border-green-100 backdrop-blur-sm overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-green-500/10 to-transparent rounded-full -mr-16 -mt-16"></div>
                    <div class="relative">
                        <div class="bg-gradient-to-br from-green-500 to-green-600 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="text-5xl font-black text-green-600 mb-3 tracking-tight">{{ number_format($stats['total_jobs']) }}</div>
                        <div class="text-blue-800 font-bold text-lg">Lowongan Tersedia</div>
                        <div class="text-green-600 text-sm mt-2">Peluang Karir</div>
                    </div>
                </div>
            </div>
            
            <!-- Applications Card -->
            <div class="group text-center transform hover:-translate-y-2 transition-all duration-500">
                <div class="relative bg-white rounded-3xl p-10 shadow-xl hover:shadow-2xl border border-purple-100 backdrop-blur-sm overflow-hidden">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-500/10 to-transparent rounded-full -mr-16 -mt-16"></div>
                    <div class="relative">
                        <div class="bg-gradient-to-br from-purple-500 to-purple-600 w-20 h-20 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="text-5xl font-black text-purple-600 mb-3 tracking-tight">{{ number_format($stats['total_applications']) }}</div>
                        <div class="text-blue-800 font-bold text-lg">Lamaran Diproses</div>
                        <div class="text-purple-600 text-sm mt-2">Total Aplikasi</div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Success Metrics -->
        <div class="mt-20 bg-gradient-to-r from-blue-900 to-blue-800 rounded-3xl p-12 text-center text-white shadow-2xl">
            <h3 class="text-3xl font-bold mb-6">Tingkat Keberhasilan Platform</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <div class="text-5xl font-black text-yellow-400 mb-2">95%</div>
                    <div class="text-xl">Kepuasan UMKM</div>
                </div>
                <div>
                    <div class="text-5xl font-black text-yellow-400 mb-2">87%</div>
                    <div class="text-xl">Tingkat Penempatan</div>
                </div>
                <div>
                    <div class="text-5xl font-black text-yellow-400 mb-2">92%</div>
                    <div class="text-xl">Retensi Karyawan</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Latest Jobs Section -->
<div class="relative bg-gradient-to-br from-white via-blue-50/20 to-white py-28 overflow-hidden">
    <!-- Background Decorations -->
    <div class="absolute top-0 right-0 w-80 h-80 bg-yellow-400/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-80 h-80 bg-blue-400/5 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-20">
            <div class="inline-flex items-center bg-gradient-to-r from-yellow-100 to-yellow-50 border border-yellow-200 rounded-full px-8 py-4 mb-8">
                <svg class="w-6 h-6 text-yellow-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/>
                </svg>
                <span class="text-yellow-800 font-bold text-base tracking-wide">Peluang Terkini</span>
            </div>
            <h2 class="text-4xl md:text-6xl font-black text-blue-900 mb-8 leading-tight">
                Lowongan Kerja
                <span class="bg-gradient-to-r from-yellow-600 to-yellow-500 bg-clip-text text-transparent block">Terbaru</span>
            </h2>
            <p class="text-2xl text-blue-700 max-w-4xl mx-auto leading-relaxed font-light">
                Jelajahi kesempatan karir terbaik dari <span class="font-semibold text-yellow-600">UMKM terpercaya</span> di seluruh Indonesia. 
                <br class="hidden md:block">
                Temukan posisi yang sesuai dengan keahlian dan minat profesional Anda.
            </p>
        </div>

        @if($latestJobs->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @foreach($latestJobs as $job)
                    <div class="group relative bg-white rounded-3xl shadow-xl hover:shadow-2xl transition-all duration-500 p-8 border border-blue-100 hover:border-yellow-200 hover:-translate-y-3 backdrop-blur-sm overflow-hidden">
                        <!-- Card Background Decoration -->
                        <div class="absolute top-0 right-0 w-24 h-24 bg-gradient-to-br from-yellow-400/10 to-transparent rounded-full -mr-12 -mt-12"></div>
                        
                        <div class="relative">
                            <div class="flex items-start justify-between mb-6">
                                <div class="flex-1">
                                    <div class="flex items-center justify-between mb-4">
                                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold {{ $job->status === 'aktif' ? 'bg-gradient-to-r from-green-100 to-green-50 text-green-800 border border-green-200' : 'bg-gradient-to-r from-gray-100 to-gray-50 text-gray-700 border border-gray-200' }}">
                                            <div class="w-2 h-2 bg-current rounded-full mr-2"></div>
                                            {{ $job->status === 'aktif' ? 'Aktif' : ucfirst($job->status) }}
                                        </span>
                                        <span class="text-sm text-blue-600 bg-blue-50 px-3 py-1 rounded-lg font-medium border border-blue-100">
                                            {{ $job->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    
                                    <h3 class="text-2xl font-bold text-blue-900 mb-4 group-hover:text-yellow-600 transition-colors duration-300 leading-tight">{{ $job->title }}</h3>
                                    
                                    <div class="space-y-3 mb-6">
                                        <div class="flex items-center text-blue-700">
                                            <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm3 5a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-bold text-blue-900">{{ $job->company->name }}</div>
                                                <div class="text-sm text-blue-600">Perusahaan</div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center text-blue-700">
                                            <div class="w-10 h-10 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-bold text-blue-900">{{ $job->location }}</div>
                                                <div class="text-sm text-yellow-600">Lokasi</div>
                                            </div>
                                        </div>
                                        
                                        <div class="flex items-center text-green-700">
                                            <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mr-3 group-hover:scale-110 transition-transform duration-300">
                                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                    <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/>
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <div class="font-bold text-blue-900">{{ App\Helpers\SalaryHelper::format($job->salary) }}</div>
                                                <div class="text-sm text-green-600">Gaji</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <p class="text-blue-700 text-base mb-8 leading-relaxed line-clamp-3 bg-blue-50/50 p-4 rounded-2xl border border-blue-100">
                                {{ Str::limit($job->description, 140) }}
                            </p>
                            
                            <div class="border-t border-blue-100 pt-6">
                                @auth
                                    @if(auth()->user()->isJobseeker())
                                        <a href="{{ route('jobs.show', $job) }}" class="w-full bg-gradient-to-r from-yellow-500 to-yellow-600 hover:from-yellow-600 hover:to-yellow-700 text-white px-8 py-4 rounded-2xl text-base font-bold transition-all duration-300 flex items-center justify-center shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                                            <svg class="w-5 h-5 mr-3 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                            Lamar Posisi Ini
                                        </a>
                                    @else
                                        <a href="{{ route('jobs.show', $job) }}" class="w-full text-center text-blue-700 hover:text-blue-900 text-base font-bold py-4 border-2 border-blue-200 hover:border-blue-300 rounded-2xl hover:bg-blue-50 transition-all duration-300">
                                            Lihat Detail Lengkap →
                                        </a>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="w-full bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-blue-900 px-8 py-4 rounded-2xl text-base font-bold transition-all duration-300 flex items-center justify-center shadow-lg hover:shadow-xl">
                                        <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 3a1 1 0 011 1v12a1 1 0 11-2 0V4a1 1 0 011-1zm7.707 3.293a1 1 0 010 1.414L9.414 9H17a1 1 0 110 2H9.414l1.293 1.293a1 1 0 01-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        Masuk untuk Melamar
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="text-center mt-20">
                <a href="{{ route('jobs.index') }}" class="group relative inline-flex items-center bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-bold py-6 px-12 rounded-2xl text-xl transition-all duration-300 shadow-2xl hover:shadow-blue-500/25 transform hover:-translate-y-2">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-2xl"></div>
                    <svg class="w-6 h-6 mr-4 group-hover:scale-110 transition-transform duration-300 relative z-10" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span class="relative z-10">Jelajahi Semua Peluang Kerja</span>
                    <svg class="w-5 h-5 ml-3 group-hover:translate-x-1 transition-transform duration-300 relative z-10" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </a>
            </div>
        @else
            <div class="text-center py-16">
                <div class="bg-gray-100 rounded-full w-24 h-24 flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0v2a2 2 0 01-2 2H10a2 2 0 01-2-2V6m8 0H8"/>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Sedang Mempersiapkan Lowongan</h3>
                <p class="text-gray-600 mb-6 max-w-md mx-auto">Platform sedang dalam proses menghimpun lowongan kerja terbaik dari berbagai UMKM di Indonesia.</p>
                <a href="{{ route('register') }}" class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg transition-colors duration-300">
                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    Daftar untuk Notifikasi
                </a>
            </div>
        @endif
    </div>
</div>

<!-- How It Works Section -->
<div class="bg-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center bg-blue-50 rounded-full px-4 py-2 mb-4">
                <svg class="w-5 h-5 text-blue-600 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                </svg>
                <span class="text-blue-700 font-semibold text-sm">Mekanisme Platform</span>
            </div>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                Alur Kerja Sistem Rekrutmen
            </h2>
            <p class="text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed">
                Proses yang terstruktur dan transparan untuk menghubungkan UMKM dengan tenaga kerja berkualitas
                melalui sistem yang telah diverifikasi oleh Kementerian Koperasi dan UKM RI.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            <!-- Step 1 -->
            <div class="relative text-center group">
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 border-2 border-blue-100 hover:border-blue-200">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Registrasi & Verifikasi</h3>
                    <p class="text-gray-600 leading-relaxed">Daftarkan diri sebagai pencari kerja atau UMKM. Semua akun melalui proses verifikasi untuk memastikan kredibilitas.</p>
                </div>
                <div class="hidden md:block absolute top-10 -right-6 w-12 h-0.5 bg-gradient-to-r from-blue-300 to-green-300"></div>
            </div>

            <!-- Step 2 -->
            <div class="relative text-center group">
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 border-2 border-green-100 hover:border-green-200">
                    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Pencarian & Matching</h3>
                    <p class="text-gray-600 leading-relaxed">Sistem AI mencocokan keahlian pencari kerja dengan kebutuhan UMKM. Proses yang efisien dan akurat.</p>
                </div>
                <div class="hidden md:block absolute top-10 -right-6 w-12 h-0.5 bg-gradient-to-r from-green-300 to-yellow-400"></div>
            </div>

            <!-- Step 3 -->
            <div class="text-center group">
                <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 border-2 border-yellow-100 hover:border-yellow-200">
                    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Penempatan & Monitoring</h3>
                    <p class="text-gray-600 leading-relaxed">Fasilitasi penempatan kerja dan monitoring berkelanjutan untuk memastikan kesuksesan kerjasama.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="relative bg-gradient-to-br from-blue-900 via-blue-800 to-blue-900 overflow-hidden">
    <!-- Enhanced Background Elements -->
    <div class="absolute inset-0 bg-gradient-to-r from-yellow-400/8 via-yellow-300/5 to-transparent"></div>
    <div class="absolute top-0 left-0 w-full h-full bg-[url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80"%3E%3Cg fill="%23ffffff" fill-opacity="0.02"%3E%3Cpath d="M40 40c0 22-18 40-40 40s-40-18-40-40 18-40 40-40 40 18 40 40z"/%3E%3C/g%3E%3C/svg%3E')]"></div>
    <div class="absolute top-0 right-0 -mt-20 -mr-20 w-96 h-96 bg-yellow-400/3 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 -mb-20 -ml-20 w-96 h-96 bg-blue-400/3 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32">
        <div class="text-center">
            <!-- Enhanced Government Badge -->
            <div class="inline-flex items-center bg-white/15 backdrop-blur-md rounded-full px-10 py-5 mb-12 border border-white/20 shadow-2xl">
                <div class="h-10 w-10 bg-gradient-to-br from-yellow-400 to-yellow-500 rounded-full flex items-center justify-center mr-4 shadow-lg">
                    <svg class="w-6 h-6 text-blue-900" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <span class="text-white font-black text-xl tracking-wide">Platform Resmi Kementerian Koperasi dan UKM RI</span>
            </div>
            
            <!-- Enhanced Title -->
            <h2 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-10 leading-[0.9] tracking-tight">
                <span class="block">Bergabunglah dengan</span>
                <span class="bg-gradient-to-r from-yellow-400 via-yellow-300 to-yellow-500 bg-clip-text text-transparent block mt-2">
                    Ekosistem Ketenagakerjaan UMKM
                </span>
            </h2>
            
            <!-- Enhanced Subtitle -->
            <p class="text-2xl md:text-3xl text-blue-100 mb-16 max-w-5xl mx-auto leading-relaxed font-light">
                Wujudkan <span class="text-yellow-200 font-medium">visi Indonesia maju</span> melalui pemberdayaan UMKM dan penciptaan lapangan kerja berkualitas. 
                <br class="hidden md:block">
                Bersama kita membangun ekonomi yang kuat dan berkelanjutan.
            </p>
            
            <!-- Enhanced CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-8 justify-center items-center mb-20">
                <a href="{{ route('register') }}" class="group relative bg-gradient-to-r from-yellow-400 to-yellow-500 hover:from-yellow-500 hover:to-yellow-600 text-blue-900 font-black py-7 px-14 rounded-3xl text-2xl transition-all duration-300 shadow-2xl hover:shadow-yellow-500/25 transform hover:-translate-y-3 flex items-center min-w-[320px] justify-center">
                    <div class="absolute inset-0 bg-gradient-to-r from-white/20 to-transparent rounded-3xl"></div>
                    <svg class="w-8 h-8 mr-4 group-hover:scale-110 transition-transform duration-300 relative z-10" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                    </svg>
                    <span class="relative z-10">Mulai Bergabung Sekarang</span>
                </a>
                <a href="{{ route('jobs.index') }}" class="group relative bg-transparent border-3 border-white/30 hover:border-white hover:bg-white hover:text-blue-900 text-white font-black py-7 px-14 rounded-3xl text-2xl transition-all duration-300 backdrop-blur-sm flex items-center min-w-[320px] justify-center">
                    <svg class="w-8 h-8 mr-4 group-hover:scale-110 transition-transform duration-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"/>
                    </svg>
                    Eksplorasi Peluang Kerja
                </a>
            </div>
            
            <!-- Enhanced Trust Indicators -->
            <div class="bg-gradient-to-r from-white/10 to-white/5 backdrop-blur-sm rounded-3xl p-10 border border-white/20 shadow-2xl">
                <p class="text-yellow-200 text-lg font-bold mb-8 tracking-wide">Dipercaya oleh Seluruh Indonesia:</p>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="flex flex-col items-center bg-white/5 rounded-2xl p-6 backdrop-blur-sm border border-white/10">
                        <div class="w-16 h-16 bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2H4zm3 5a1 1 0 011-1h4a1 1 0 110 2H8a1 1 0 01-1-1z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="text-4xl font-black text-white mb-2">10,000+</div>
                        <div class="text-yellow-200 font-bold text-lg">UMKM Terdaftar</div>
                    </div>
                    <div class="flex flex-col items-center bg-white/5 rounded-2xl p-6 backdrop-blur-sm border border-white/10">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 12a3 3 0 003-3a3 3 0 00-3-3a3 3 0 00-3 3a3 3 0 003 3z"/>
                                <path d="M9 14a6.978 6.978 0 00-6.936 6H15.936A6.978 6.978 0 009 14z"/>
                            </svg>
                        </div>
                        <div class="text-4xl font-black text-white mb-2">500,000+</div>
                        <div class="text-blue-200 font-bold text-lg">Tenaga Kerja</div>
                    </div>
                    <div class="flex flex-col items-center bg-white/5 rounded-2xl p-6 backdrop-blur-sm border border-white/10">
                        <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-2xl flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="text-4xl font-black text-white mb-2">34</div>
                        <div class="text-green-200 font-bold text-lg">Provinsi</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
