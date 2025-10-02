@extends('layouts.app')

@section('title', 'Buat Profil Perusahaan')

@section('content')
<div class="min-h-screen relative overflow-hidden">
    <!-- Professional Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-blue-50/30 to-indigo-100/50">
        <!-- Decorative Elements -->
        <div class="absolute top-20 left-10 w-72 h-72 bg-gradient-to-br from-gov-blue/10 to-blue-600/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-gradient-to-br from-gov-gold/10 to-yellow-500/10 rounded-full blur-3xl"></div>
    </div>
    
    <div class="relative z-10 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            <!-- Professional Header Card -->
            <div class="bg-white/80 backdrop-blur-lg rounded-3xl shadow-2xl border border-white/20 mb-8">
                <div class="px-8 py-8 text-center">
                    <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-600 hover:bg-blue-700 rounded-2xl mb-6">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-gray-900 via-gov-blue to-blue-800 bg-clip-text text-transparent mb-3">
                        Buat Profil Perusahaan
                    </h1>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                        Lengkapi informasi perusahaan Anda untuk mulai posting lowongan dan menjangkau talenta terbaik
                    </p>
                </div>
            </div>

            <!-- Main Form Card -->
            <div class="bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl border border-white/30 overflow-hidden">
                <div class="bg-blue-600 hover:bg-blue-700 px-8 py-6">
                    <h2 class="text-2xl font-bold text-white flex items-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Informasi Perusahaan
                    </h2>
                    <p class="text-blue-100 mt-2">Masukkan detail lengkap tentang perusahaan Anda</p>
                </div>

                <!-- Form -->
                <form action="{{ route('umkm.company.store') }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-8">
                    @csrf

                    <!-- Company Name -->
                    <div class="space-y-3">
                        <label for="name" class="block text-sm font-bold text-gray-800 flex items-center">
                            <svg class="w-4 h-4 text-gov-blue mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            Nama Perusahaan <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text" name="name" id="name" required
                                   value="{{ old('name') }}"
                                   class="block w-full px-4 py-4 text-base border-2 border-gray-200 rounded-xl shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gov-blue/20 focus:border-gov-blue hover:border-gray-300 @error('name') border-red-400 focus:border-red-500 @enderror bg-white/80"
                                   placeholder="Masukkan nama perusahaan">
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        </div>
                        @error('name')
                            <p class="text-sm text-red-600 font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Industry -->
                    <div class="space-y-3">
                        <label for="industry" class="block text-sm font-bold text-gray-800 flex items-center">
                            <svg class="w-4 h-4 text-gov-blue mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                            </svg>
                            Bidang Usaha <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <select name="industry" id="industry" required
                                    class="block w-full px-4 py-4 text-base border-2 border-gray-200 rounded-xl shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gov-blue/20 focus:border-gov-blue hover:border-gray-300 @error('industry') border-red-400 focus:border-red-500 @enderror bg-white/80 appearance-none">
                                <option value="">Pilih bidang usaha</option>
                                <option value="Kuliner" {{ old('industry') == 'Kuliner' ? 'selected' : '' }}>🍽️ Kuliner</option>
                                <option value="Retail" {{ old('industry') == 'Retail' ? 'selected' : '' }}>🏪 Retail</option>
                                <option value="Fashion" {{ old('industry') == 'Fashion' ? 'selected' : '' }}>👗 Fashion</option>
                                <option value="Teknologi" {{ old('industry') == 'Teknologi' ? 'selected' : '' }}>💻 Teknologi</option>
                                <option value="Kesehatan" {{ old('industry') == 'Kesehatan' ? 'selected' : '' }}>🏥 Kesehatan</option>
                                <option value="Pendidikan" {{ old('industry') == 'Pendidikan' ? 'selected' : '' }}>🎓 Pendidikan</option>
                                <option value="Jasa" {{ old('industry') == 'Jasa' ? 'selected' : '' }}>🔧 Jasa</option>
                                <option value="Manufaktur" {{ old('industry') == 'Manufaktur' ? 'selected' : '' }}>🏭 Manufaktur</option>
                                <option value="Pertanian" {{ old('industry') == 'Pertanian' ? 'selected' : '' }}>🌾 Pertanian</option>
                                <option value="Lainnya" {{ old('industry') == 'Lainnya' ? 'selected' : '' }}>📦 Lainnya</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </div>
                        </div>
                        @error('industry')
                            <p class="text-sm text-red-600 font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Address -->
                    <div class="space-y-3">
                        <label for="address" class="block text-sm font-bold text-gray-800 flex items-center">
                            <svg class="w-4 h-4 text-gov-blue mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <textarea name="address" id="address" rows="4" required
                                      class="block w-full px-4 py-4 text-base border-2 border-gray-200 rounded-xl shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gov-blue/20 focus:border-gov-blue hover:border-gray-300 @error('address') border-red-400 focus:border-red-500 @enderror bg-white/80 resize-none"
                                      placeholder="Masukkan alamat lengkap perusahaan, termasuk kota dan kode pos">{{ old('address') }}</textarea>
                            <div class="absolute top-4 right-4 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/>
                                </svg>
                            </div>
                        </div>
                        @error('address')
                            <p class="text-sm text-red-600 font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Logo Upload with Preview -->
                    <div class="space-y-3">
                        <label for="logo" class="block text-sm font-bold text-gray-800 flex items-center">
                            <svg class="w-4 h-4 text-gov-blue mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            Logo Perusahaan
                            <span class="text-xs text-gray-500 ml-2">(Opsional)</span>
                        </label>
                        
                        <div class="relative">
                            <!-- Upload Area (Hidden when preview is shown) -->
                            <div id="upload-area" class="flex justify-center px-6 py-8 border-2 border-dashed border-gray-300 rounded-2xl transition-all duration-300 hover:border-gov-blue hover:bg-gov-blue/5 bg-gradient-to-br from-gray-50 to-white">
                                <div class="text-center space-y-4">
                                    <div class="mx-auto flex items-center justify-center w-16 h-16 bg-blue-600 hover:bg-blue-700 rounded-2xl">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <div class="space-y-2">
                                        <label for="logo" class="relative cursor-pointer">
                                            <span class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl hover:from-blue-700 hover:to-gov-blue transition-all duration-200 shadow-lg hover:shadow-xl">
                                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                                </svg>
                                                Upload Logo
                                            </span>
                                            <input id="logo" name="logo" type="file" class="sr-only" accept="image/*">
                                        </label>
                                        <p class="text-sm text-gray-500">atau drag and drop file di sini</p>
                                    </div>
                                    <div class="flex items-center justify-center space-x-4 text-xs text-gray-400">
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            PNG, JPG, GIF
                                        </span>
                                        <span class="flex items-center">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                            Maksimal 2MB
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Professional Preview Area (Hidden by default) -->
                            <div id="preview-area" class="hidden">
                                <div class="bg-gradient-to-br from-white to-gray-50 border-2 border-gray-200 rounded-2xl p-6 transition-all duration-300">
                                    <div class="flex items-start space-x-6">
                                        <!-- Logo Preview Container -->
                                        <div class="relative flex-shrink-0">
                                            <div class="w-24 h-24 bg-white rounded-xl border-2 border-gray-200 shadow-lg overflow-hidden">
                                                <img id="logo-preview" src="" alt="Logo Preview" class="w-full h-full object-cover">
                                            </div>
                                            <!-- Professional Badge -->
                                            <div class="absolute -top-2 -right-2 w-6 h-6 bg-gradient-to-br from-green-500 to-emerald-600 rounded-full flex items-center justify-center shadow-lg">
                                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <!-- Logo Info & Actions -->
                                        <div class="flex-1 min-w-0">
                                            <div class="space-y-3">
                                                <div>
                                                    <h4 class="text-sm font-bold text-gray-900" id="file-name">Logo dipilih</h4>
                                                    <p class="text-xs text-gray-500" id="file-info">Siap untuk disimpan</p>
                                                </div>
                                                
                                                <div class="flex items-center space-x-3">
                                                    <!-- Change Logo Button -->
                                                    <label for="logo-change" class="inline-flex items-center px-3 py-2 text-xs font-semibold text-gov-blue bg-blue-50 hover:bg-blue-100 rounded-lg cursor-pointer transition-all duration-200">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                        </svg>
                                                        Ganti Logo
                                                    </label>
                                                    <input id="logo-change" name="logo_change" type="file" class="sr-only" accept="image/*">
                                                    
                                                    <!-- Remove Logo Button -->
                                                    <button type="button" id="remove-logo" class="inline-flex items-center px-3 py-2 text-xs font-semibold text-red-600 bg-red-50 hover:bg-red-100 rounded-lg transition-all duration-200">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </div>
                                                
                                                <!-- Quality Indicator -->
                                                <div class="flex items-center space-x-2">
                                                    <div class="flex items-center text-xs text-green-600">
                                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        <span id="quality-text">Kualitas bagus</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        @error('logo')
                            <p class="text-sm text-red-600 font-medium flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <!-- Professional Action Buttons -->
                    <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between pt-8 border-t border-gray-200/60">
                        <div class="text-sm text-gray-500 text-center md:text-left">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Semua data akan tersimpan dengan aman
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center space-y-3 sm:space-y-0 sm:space-x-4 w-full sm:w-auto">
                            <a href="{{ route('home') }}" 
                               class="inline-flex w-full sm:w-auto justify-center items-center px-6 py-3 border-2 border-gray-200 text-gray-700 font-semibold rounded-xl hover:border-gray-300 hover:bg-gray-50 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-300/50">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                                </svg>
                                Kembali
                            </a>

                            <button type="submit" 
                                    class="inline-flex w-full sm:w-auto justify-center items-center px-8 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl hover:from-blue-700 hover:via-gov-blue hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-gov-blue/50 shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                Simpan Profil Perusahaan
                            </button>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const logoInput = document.getElementById('logo');
    const logoChangeInput = document.getElementById('logo-change');
    const uploadArea = document.getElementById('upload-area');
    const previewArea = document.getElementById('preview-area');
    const logoPreview = document.getElementById('logo-preview');
    const fileName = document.getElementById('file-name');
    const fileInfo = document.getElementById('file-info');
    const qualityText = document.getElementById('quality-text');
    const removeButton = document.getElementById('remove-logo');
    
    // Handle file selection for both inputs
    function handleFileSelect(event) {
        const file = event.target.files[0];
        
        if (file) {
            // Validate file type
            const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                alert('Format file tidak didukung. Gunakan PNG, JPG, atau GIF.');
                return;
            }
            
            // Validate file size (2MB)
            const maxSize = 2 * 1024 * 1024;
            if (file.size > maxSize) {
                alert('Ukuran file terlalu besar. Maksimal 2MB.');
                return;
            }
            
            // Read and display the file
            const reader = new FileReader();
            reader.onload = function(e) {
                // Show preview area and hide upload area
                uploadArea.classList.add('hidden');
                previewArea.classList.remove('hidden');
                
                // Set preview image
                logoPreview.src = e.target.result;
                
                // Update file info
                fileName.textContent = file.name;
                const fileSizeKB = Math.round(file.size / 1024);
                fileInfo.textContent = `${fileSizeKB}KB • ${getImageDimensions(e.target.result)}`;
                
                // Update quality indicator
                updateQualityIndicator(file.size);
                
                // Sync the main input with the selected file
                if (event.target.id === 'logo-change') {
                    // Create a new FileList with the selected file for the main input
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    logoInput.files = dt.files;
                }
            };
            reader.readAsDataURL(file);
        }
    }
    
    // Get image dimensions (placeholder for now)
    function getImageDimensions(src) {
        return 'Siap digunakan';
    }
    
    // Update quality indicator based on file size
    function updateQualityIndicator(fileSize) {
        const sizeKB = fileSize / 1024;
        
        if (sizeKB < 100) {
            qualityText.textContent = 'Kualitas ringan';
            qualityText.parentElement.className = 'flex items-center text-xs text-yellow-600';
        } else if (sizeKB < 500) {
            qualityText.textContent = 'Kualitas bagus';
            qualityText.parentElement.className = 'flex items-center text-xs text-green-600';
        } else {
            qualityText.textContent = 'Kualitas tinggi';
            qualityText.parentElement.className = 'flex items-center text-xs text-blue-600';
        }
    }
    
    // Remove logo functionality
    function removeLogo() {
        // Hide preview area and show upload area
        previewArea.classList.add('hidden');
        uploadArea.classList.remove('hidden');
        
        // Clear file inputs
        logoInput.value = '';
        logoChangeInput.value = '';
        
        // Clear preview
        logoPreview.src = '';
        
        // Add smooth transition
        uploadArea.style.opacity = '0';
        setTimeout(() => {
            uploadArea.style.opacity = '1';
        }, 100);
    }
    
    // Drag and drop functionality
    function handleDragOver(e) {
        e.preventDefault();
        uploadArea.classList.add('border-gov-blue', 'bg-gov-blue/10');
    }
    
    function handleDragLeave(e) {
        e.preventDefault();
        uploadArea.classList.remove('border-gov-blue', 'bg-gov-blue/10');
    }
    
    function handleDrop(e) {
        e.preventDefault();
        uploadArea.classList.remove('border-gov-blue', 'bg-gov-blue/10');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            const dt = new DataTransfer();
            dt.items.add(files[0]);
            logoInput.files = dt.files;
            
            // Trigger change event
            const event = new Event('change', { bubbles: true });
            logoInput.dispatchEvent(event);
        }
    }
    
    // Add event listeners
    logoInput.addEventListener('change', handleFileSelect);
    logoChangeInput.addEventListener('change', handleFileSelect);
    removeButton.addEventListener('click', removeLogo);
    
    // Drag and drop event listeners
    uploadArea.addEventListener('dragover', handleDragOver);
    uploadArea.addEventListener('dragleave', handleDragLeave);
    uploadArea.addEventListener('drop', handleDrop);
    
    // Prevent default drag behaviors on the document
    document.addEventListener('dragover', function(e) {
        e.preventDefault();
    });
    
    document.addEventListener('drop', function(e) {
        e.preventDefault();
    });
});
</script>

@endsection
