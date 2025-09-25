@extends('layouts.app')

@section('title', 'Daftar Akun Baru')

@section('content')
<!-- Register Page with Government Design -->
<div class="min-h-screen bg-gradient-to-br from-gov-blue via-blue-800 to-blue-900 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-gov-gold/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-72 h-72 bg-blue-600/5 rounded-full blur-2xl"></div>
    
    <!-- Content Container -->
    <div class="relative min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-lg w-full">
            <!-- Register Card -->
            <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/20 p-8 sm:p-10">
                <!-- Header Section -->
                <div class="text-center mb-8">
                    <!-- Logo/Icon -->
                    <div class="mx-auto w-20 h-20 bg-gradient-to-br from-gov-blue to-blue-800 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"/>
                        </svg>
                    </div>
                    
                    <!-- Title -->
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Daftar Akun Baru
                    </h1>
                    <p class="text-gray-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-gov-blue hover:text-blue-800 transition-colors duration-200">
                            Masuk di sini
                        </a>
                    </p>
                </div>
                
                <!-- Register Form -->
                <form class="space-y-6" action="{{ route('register') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 gap-6">
                        <!-- Name Field -->
                        <div class="space-y-2">
                            <label for="name" class="block text-sm font-semibold text-gray-700">Nama Lengkap <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                </div>
                                <input id="name" name="name" type="text" autocomplete="name" required 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('name') border-red-400 focus:ring-red-400 @enderror" 
                                       placeholder="Masukkan nama lengkap Anda" value="{{ old('name') }}">
                            </div>
                            @error('name')
                                <p class="text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div class="space-y-2">
                            <label for="email" class="block text-sm font-semibold text-gray-700">Alamat Email <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                                    </svg>
                                </div>
                                <input id="email" name="email" type="email" autocomplete="email" required 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('email') border-red-400 focus:ring-red-400 @enderror" 
                                       placeholder="Masukkan alamat email Anda" value="{{ old('email') }}">
                            </div>
                            @error('email')
                                <p class="text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Role Selection -->
                        <div class="space-y-3">
                            <label class="block text-sm font-semibold text-gray-700">
                                Daftar Sebagai <span class="text-red-500">*</span>
                            </label>
                            <div class="grid grid-cols-1 gap-3">
                                <div class="relative">
                                    <input id="role_jobseeker" name="role" type="radio" value="jobseeker" 
                                           class="sr-only" 
                                           {{ old('role', request('role')) == 'jobseeker' ? 'checked' : '' }}>
                                    <label for="role_jobseeker" class="role-option relative flex items-center p-6 bg-gradient-to-r from-white to-slate-50 border-2 border-slate-200 rounded-2xl cursor-pointer hover:border-gov-blue hover:shadow-xl hover:from-blue-50 hover:to-white transition-all duration-300 group overflow-hidden">
                                        <!-- Professional gradient overlay for selected state -->
                                        <div class="selected-bg absolute inset-0 bg-gradient-to-r from-gov-blue/12 via-blue-600/8 to-gov-blue/12 rounded-2xl opacity-0 transition-all duration-300"></div>
                                        
                                        <!-- Premium animated background pattern -->
                                        <div class="absolute inset-0 bg-gradient-to-br from-transparent via-white/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                        
                                        <!-- Professional icon container -->
                                        <div class="role-icon relative flex items-center justify-center w-16 h-16 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl mr-5 transition-all duration-300 group-hover:from-blue-100 group-hover:to-blue-200 group-hover:scale-105 shadow-lg group-hover:shadow-xl">
                                            <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent rounded-2xl"></div>
                                            <svg class="w-8 h-8 text-blue-600 transition-all duration-300 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                            </svg>
                                        </div>
                                        
                                        <!-- Professional text content -->
                                        <div class="relative flex-1 z-10">
                                            <h3 class="role-title font-bold text-gray-900 text-xl mb-1 transition-colors duration-300">Pencari Kerja</h3>
                                            <p class="role-desc text-sm text-gray-600 transition-colors duration-300 leading-relaxed">Saya ingin mencari pekerjaan dan bergabung dengan perusahaan</p>
                                            <div class="mt-2 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                <div class="w-1.5 h-1.5 bg-gov-blue rounded-full"></div>
                                                <span class="text-xs text-gov-blue font-medium">Akses ke lowongan pekerjaan</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Premium selected indicator -->
                                        <div class="selected-indicator relative ml-4 opacity-0 transform scale-0 transition-all duration-300">
                                            <div class="w-10 h-10 bg-gradient-to-br from-gov-blue to-blue-700 rounded-2xl flex items-center justify-center shadow-2xl border-2 border-white/50">
                                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <!-- Professional border glow effect -->
                                        <div class="selected-glow absolute inset-0 rounded-2xl border-2 border-transparent opacity-0 transition-all duration-300"></div>
                                    </label>
                                </div>
                                
                                <div class="relative">
                                    <input id="role_umkm" name="role" type="radio" value="umkm" 
                                           class="sr-only"
                                           {{ old('role', request('role')) == 'umkm' ? 'checked' : '' }}>
                                    <label for="role_umkm" class="role-option relative flex items-center p-6 bg-gradient-to-r from-white to-slate-50 border-2 border-slate-200 rounded-2xl cursor-pointer hover:border-gov-blue hover:shadow-xl hover:from-blue-50 hover:to-white transition-all duration-300 group overflow-hidden">
                                        <!-- Professional gradient overlay for selected state -->
                                        <div class="selected-bg absolute inset-0 bg-gradient-to-r from-gov-blue/12 via-blue-600/8 to-gov-blue/12 rounded-2xl opacity-0 transition-all duration-300"></div>
                                        
                                        <!-- Premium animated background pattern -->
                                        <div class="absolute inset-0 bg-gradient-to-br from-transparent via-white/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                                        
                                        <!-- Professional icon container -->
                                        <div class="role-icon relative flex items-center justify-center w-16 h-16 bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-2xl mr-5 transition-all duration-300 group-hover:from-emerald-100 group-hover:to-emerald-200 group-hover:scale-105 shadow-lg group-hover:shadow-xl">
                                            <div class="absolute inset-0 bg-gradient-to-br from-white/20 to-transparent rounded-2xl"></div>
                                            <svg class="w-8 h-8 text-emerald-600 transition-all duration-300 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                        </div>
                                        
                                        <!-- Professional text content -->
                                        <div class="relative flex-1 z-10">
                                            <h3 class="role-title font-bold text-gray-900 text-xl mb-1 transition-colors duration-300">UMKM</h3>
                                            <p class="role-desc text-sm text-gray-600 transition-colors duration-300 leading-relaxed">Saya ingin merekrut karyawan dan mengelola lowongan</p>
                                            <div class="mt-2 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                                <div class="w-1.5 h-1.5 bg-emerald-600 rounded-full"></div>
                                                <span class="text-xs text-emerald-600 font-medium">Kelola lowongan & aplikasi</span>
                                            </div>
                                        </div>
                                        
                                        <!-- Premium selected indicator -->
                                        <div class="selected-indicator relative ml-4 opacity-0 transform scale-0 transition-all duration-300">
                                            <div class="w-10 h-10 bg-gradient-to-br from-gov-blue to-blue-700 rounded-2xl flex items-center justify-center shadow-2xl border-2 border-white/50">
                                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                                                </svg>
                                            </div>
                                        </div>
                                        
                                        <!-- Professional border glow effect -->
                                        <div class="selected-glow absolute inset-0 rounded-2xl border-2 border-transparent opacity-0 transition-all duration-300"></div>
                                    </label>
                                </div>
                            </div>
                            @error('role')
                                <p class="text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div class="space-y-2">
                            <label for="password" class="block text-sm font-semibold text-gray-700">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input id="password" name="password" type="password" autocomplete="new-password" required 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('password') border-red-400 focus:ring-red-400 @enderror" 
                                       placeholder="Masukkan password Anda">
                            </div>
                            @error('password')
                                <p class="text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div class="space-y-2">
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required 
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white" 
                                       placeholder="Konfirmasi password Anda">
                            </div>
                        </div>
                    </div>

                    <!-- Register Button -->
                    <div class="pt-4">
                        <button type="submit" class="group relative w-full overflow-hidden">
                            <!-- Background with gradient and glow effect -->
                            <div class="absolute inset-0 bg-gradient-to-r from-gov-blue via-blue-700 to-blue-800 rounded-2xl"></div>
                            <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <!-- Button content -->
                            <div class="relative flex items-center justify-center py-4 px-6 text-white font-bold text-lg tracking-wide transition-all duration-300 group-hover:scale-[1.02]">
                                <!-- Icon -->
                                <div class="absolute left-6 flex items-center">
                                    <div class="w-6 h-6 bg-white/20 rounded-lg flex items-center justify-center group-hover:bg-white/30 transition-colors duration-300">
                                        <svg class="h-4 w-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z"/>
                                        </svg>
                                    </div>
                                </div>
                                
                                <!-- Text -->
                                <span class="relative">Daftar Sekarang</span>
                                
                                <!-- Arrow icon -->
                                <div class="absolute right-6 flex items-center">
                                    <svg class="h-5 w-5 text-white/80 group-hover:text-white group-hover:translate-x-1 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Bottom border accent -->
                            <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-gov-gold via-yellow-400 to-gov-gold opacity-80 group-hover:opacity-100 transition-opacity duration-300"></div>
                            
                            <!-- Shadow -->
                            <div class="absolute inset-0 rounded-2xl shadow-lg group-hover:shadow-2xl transition-shadow duration-300"></div>
                        </button>
                    </div>

                    <!-- Terms & Privacy -->
                    <div class="text-center pt-4">
                        <p class="text-xs text-gray-500">
                            Dengan mendaftar, Anda menyetujui 
                            <a href="#" class="font-semibold text-gov-blue hover:text-blue-800 transition-colors duration-200">Syarat & Ketentuan</a> 
                            dan 
                            <a href="#" class="font-semibold text-gov-blue hover:text-blue-800 transition-colors duration-200">Kebijakan Privasi</a> kami.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Professional Role selection functionality
    const roleInputs = document.querySelectorAll('input[name="role"]');
    const roleOptions = document.querySelectorAll('.role-option');
    
    function updateRoleSelection() {
        roleOptions.forEach((option, index) => {
            const input = roleInputs[index];
            const selectedBg = option.querySelector('.selected-bg');
            const icon = option.querySelector('.role-icon');
            const iconSvg = icon.querySelector('svg');
            const indicator = option.querySelector('.selected-indicator');
            const selectedGlow = option.querySelector('.selected-glow');
            const roleTitle = option.querySelector('.role-title');
            const roleDesc = option.querySelector('.role-desc');
            
            if (input.checked) {
                // SELECTED STATE - Premium Professional Experience
                option.classList.remove('border-slate-200', 'hover:border-gov-blue');
                option.classList.add('border-gov-blue', 'shadow-2xl', 'ring-4', 'ring-gov-blue/20', 'bg-gradient-to-r', 'from-gov-blue/5', 'to-blue-50/80');
                
                // Premium background gradient
                selectedBg.classList.remove('opacity-0');
                selectedBg.classList.add('opacity-100');
                
                // Professional icon transformation
                const isUmkm = input.value === 'umkm';
                if (isUmkm) {
                    icon.classList.remove('bg-gradient-to-br', 'from-emerald-50', 'to-emerald-100');
                    icon.classList.add('bg-gradient-to-br', 'from-gov-blue', 'to-blue-700', 'shadow-2xl', 'scale-110', 'border-2', 'border-white/50');
                    iconSvg.classList.remove('text-emerald-600');
                    iconSvg.classList.add('text-white');
                } else {
                    icon.classList.remove('bg-gradient-to-br', 'from-blue-50', 'to-blue-100');
                    icon.classList.add('bg-gradient-to-br', 'from-gov-blue', 'to-blue-700', 'shadow-2xl', 'scale-110', 'border-2', 'border-white/50');
                    iconSvg.classList.remove('text-blue-600');
                    iconSvg.classList.add('text-white');
                }
                
                // Professional text styling
                roleTitle.classList.add('text-gov-blue', 'text-2xl');
                roleDesc.classList.remove('text-gray-600');
                roleDesc.classList.add('text-gov-blue/80', 'font-medium');
                
                // Premium selected indicator
                indicator.classList.remove('opacity-0', 'scale-0');
                indicator.classList.add('opacity-100', 'scale-100');
                
                // Professional glow effect
                selectedGlow.classList.remove('opacity-0', 'border-transparent');
                selectedGlow.classList.add('opacity-100', 'border-gov-blue/50', 'shadow-2xl', 'shadow-gov-blue/30');
                
            } else {
                // UNSELECTED STATE - Clean Professional
                option.classList.remove('border-gov-blue', 'shadow-2xl', 'ring-4', 'ring-gov-blue/20', 'bg-gradient-to-r', 'from-gov-blue/5', 'to-blue-50/80');
                option.classList.add('border-slate-200', 'hover:border-gov-blue');
                
                // Reset background
                selectedBg.classList.remove('opacity-100');
                selectedBg.classList.add('opacity-0');
                
                // Reset icon styling
                const isUmkm = input.value === 'umkm';
                if (isUmkm) {
                    icon.classList.remove('bg-gradient-to-br', 'from-gov-blue', 'to-blue-700', 'shadow-2xl', 'scale-110', 'border-2', 'border-white/50');
                    icon.classList.add('bg-gradient-to-br', 'from-emerald-50', 'to-emerald-100');
                    iconSvg.classList.remove('text-white');
                    iconSvg.classList.add('text-emerald-600');
                } else {
                    icon.classList.remove('bg-gradient-to-br', 'from-gov-blue', 'to-blue-700', 'shadow-2xl', 'scale-110', 'border-2', 'border-white/50');
                    icon.classList.add('bg-gradient-to-br', 'from-blue-50', 'to-blue-100');
                    iconSvg.classList.remove('text-white');
                    iconSvg.classList.add('text-blue-600');
                }
                
                // Reset text styling
                roleTitle.classList.remove('text-gov-blue', 'text-2xl');
                roleDesc.classList.remove('text-gov-blue/80', 'font-medium');
                roleDesc.classList.add('text-gray-600');
                
                // Hide indicator
                indicator.classList.remove('opacity-100', 'scale-100');
                indicator.classList.add('opacity-0', 'scale-0');
                
                // Remove glow
                selectedGlow.classList.remove('opacity-100', 'border-gov-blue/50', 'shadow-2xl', 'shadow-gov-blue/30');
                selectedGlow.classList.add('opacity-0', 'border-transparent');
            }
        });
    }
    
    // Initialize on page load
    updateRoleSelection();
    
    // Add change event listeners
    roleInputs.forEach(input => {
        input.addEventListener('change', updateRoleSelection);
    });
    
    // Add click event listeners to labels for better UX
    roleOptions.forEach((option, index) => {
        option.addEventListener('click', function(e) {
            e.preventDefault();
            roleInputs[index].checked = true;
            updateRoleSelection();
        });
    });
    
    // Add keyboard support
    roleInputs.forEach((input, index) => {
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                input.checked = true;
                updateRoleSelection();
            }
        });
    });
});
</script>

@endsection
