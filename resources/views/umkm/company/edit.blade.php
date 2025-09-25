@extends('layouts.app')

@section('title', 'Edit Profil Perusahaan')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 font-['Inter','DM_Sans',sans-serif]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-xl shadow-lg">
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-900 via-blue-700 to-gray-600 px-8 py-8 rounded-t-xl">
                <div class="flex items-center">
                    <div class="p-3 bg-white/20 rounded-lg mr-4">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-white">Edit Profil Perusahaan</h1>
                        <p class="text-blue-100 text-sm mt-1">Perbarui informasi dan logo perusahaan Anda</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('umkm.company.update') }}" method="POST" enctype="multipart/form-data" class="px-6 py-6 space-y-6">
                @csrf
                @method('PUT')


                <!-- Company Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Perusahaan *</label>
                    <input type="text" name="name" id="name" required
                           value="{{ old('name', $company->name) }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-300 @enderror"
                           placeholder="Masukkan nama perusahaan">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Industry -->
                <div>
                    <label for="industry" class="block text-sm font-medium text-gray-700">Bidang Usaha *</label>
                    <select name="industry" id="industry" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('industry') border-red-300 @enderror">
                        <option value="">Pilih bidang usaha</option>
                        <option value="Kuliner" {{ old('industry', $company->industry) == 'Kuliner' ? 'selected' : '' }}>Kuliner</option>
                        <option value="Retail" {{ old('industry', $company->industry) == 'Retail' ? 'selected' : '' }}>Retail</option>
                        <option value="Fashion" {{ old('industry', $company->industry) == 'Fashion' ? 'selected' : '' }}>Fashion</option>
                        <option value="Teknologi" {{ old('industry', $company->industry) == 'Teknologi' ? 'selected' : '' }}>Teknologi</option>
                        <option value="Kesehatan" {{ old('industry', $company->industry) == 'Kesehatan' ? 'selected' : '' }}>Kesehatan</option>
                        <option value="Pendidikan" {{ old('industry', $company->industry) == 'Pendidikan' ? 'selected' : '' }}>Pendidikan</option>
                        <option value="Jasa" {{ old('industry', $company->industry) == 'Jasa' ? 'selected' : '' }}>Jasa</option>
                        <option value="Manufaktur" {{ old('industry', $company->industry) == 'Manufaktur' ? 'selected' : '' }}>Manufaktur</option>
                        <option value="Pertanian" {{ old('industry', $company->industry) == 'Pertanian' ? 'selected' : '' }}>Pertanian</option>
                        <option value="Lainnya" {{ old('industry', $company->industry) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('industry')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Address -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700">Alamat Lengkap *</label>
                    <textarea name="address" id="address" rows="3" required
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('address') border-red-300 @enderror"
                              placeholder="Masukkan alamat lengkap perusahaan">{{ old('address', $company->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Professional Logo Upload Section -->
                <div class="bg-gray-50 rounded-xl p-8">
                    <div class="text-center mb-8">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Logo Perusahaan</h3>
                        <p class="text-gray-600">Upload atau perbarui logo perusahaan Anda</p>
                    </div>
                    
                    <div class="max-w-md mx-auto">
                        @if($company->logo)
                            <!-- Current Logo Display -->
                            <div class="mb-8 text-center">
                                <div class="inline-block relative">
                                    <img src="{{ Storage::url($company->logo) }}" alt="{{ $company->name }}" 
                                         class="h-32 w-32 rounded-xl object-cover shadow-lg border-4 border-white mx-auto">
                                    <div class="absolute -bottom-2 -right-2 w-8 h-8 bg-green-500 rounded-full flex items-center justify-center border-2 border-white">
                                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600 mt-3 font-medium">Logo Saat Ini</p>
                            </div>
                        @endif
                        
                        <!-- Upload Area -->
                        <div class="relative">
                            <input id="logo" name="logo" type="file" class="sr-only" accept="image/*" onchange="previewLogo(this)">
                            <label for="logo" class="cursor-pointer">
                                <div class="flex flex-col items-center justify-center px-8 py-12 border-2 border-dashed border-blue-300 rounded-xl bg-gradient-to-br from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 transition-all duration-200 hover:border-blue-400 group">
                                    <div class="relative mb-4">
                                        <div class="w-16 h-16 bg-blue-600 rounded-full flex items-center justify-center shadow-lg group-hover:scale-110 transition-transform">
                                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                                            </svg>
                                        </div>
                                        <div class="absolute -top-1 -right-1 w-6 h-6 bg-yellow-400 rounded-full flex items-center justify-center border-2 border-white">
                                            <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z" clip-rule="evenodd"/>
                                            </svg>
                                        </div>
                                    </div>
                                    <h4 class="text-lg font-bold text-gray-900 mb-2">{{ $company->logo ? 'Ganti Logo Baru' : 'Upload Logo Perusahaan' }}</h4>
                                    <p class="text-sm text-gray-600 mb-4 max-w-xs text-center leading-relaxed">Klik untuk memilih file atau drag & drop logo perusahaan Anda di sini</p>
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200">
                                            PNG, JPG, GIF
                                        </span>
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                            Max 2MB
                                        </span>
                                    </div>
                                    @if($company->logo)
                                        <p class="text-xs text-gray-500 mt-3 text-center">Kosongkan jika tidak ingin mengubah logo</p>
                                    @endif
                                </div>
                            </label>
                        </div>
                        
                        <!-- Preview Area -->
                        <div id="logo-preview" class="hidden mt-6 text-center">
                            <div class="inline-block relative">
                                <img id="preview-image" class="h-24 w-24 rounded-xl object-cover shadow-lg border-4 border-white">
                                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-blue-500 rounded-full flex items-center justify-center border-2 border-white">
                                    <svg class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                            <p class="text-sm text-green-600 mt-2 font-medium">Logo Baru Siap di Upload</p>
                        </div>
                    </div>
                    
                    @error('logo')
                        <div class="mt-4 text-center">
                            <p class="text-sm text-red-600 bg-red-50 border border-red-200 rounded-lg px-4 py-2 inline-block">{{ $message }}</p>
                        </div>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4 pt-8 border-t border-gray-200">
                    <a href="{{ route('umkm.dashboard') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg text-sm font-semibold transition-colors border border-gray-300 hover:border-gray-400 inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-900 hover:bg-blue-800 text-white px-6 py-3 rounded-lg text-sm font-semibold transition-colors shadow-md hover:shadow-lg inline-flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<script>
function previewLogo(input) {
    const preview = document.getElementById('logo-preview');
    const previewImage = document.getElementById('preview-image');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.classList.remove('hidden');
        }
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.classList.add('hidden');
    }
}
</script>
