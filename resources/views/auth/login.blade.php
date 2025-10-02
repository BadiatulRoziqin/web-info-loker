@extends('layouts.auth')

@section('title', 'Masuk ke Akun Anda')

@section('content')
<!-- Login Page with Government Design -->
<div class="min-h-screen bg-gradient-to-br from-[#1d4ed8] via-[#173cc2] to-[#10248f] relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 bg-white/5 mix-blend-soft-light"></div>
    <div class="absolute top-[-10rem] left-[-6rem] w-[36rem] h-[36rem] bg-white/12 rounded-full blur-3xl"></div>
    <div class="absolute bottom-[-8rem] right-[-6rem] w-[32rem] h-[32rem] bg-[#0f2c9c]/35 rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[18rem] h-[18rem] bg-white/8 rounded-full blur-2xl"></div>
    
    <!-- Content Container -->
    <div class="relative min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-lg w-full">
            <!-- Login Card -->
            <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/20 p-8 sm:p-10">
                <!-- Header Section -->
                <div class="text-center mb-8">
                    <!-- Logo/Icon -->
                    <div class="mx-auto w-20 h-20 bg-white rounded-2xl flex items-center justify-center mb-6 shadow-lg border border-blue-100">
                        <img src="{{ asset('images/logo-loker.png') }}" alt="Logo Loker" class="w-14 h-14 object-contain">
                    </div>
                    
                    <!-- Title -->
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">
                        Masuk ke Akun Anda
                    </h1>
                    <p class="text-gray-600">
                        Atau
                        <a href="{{ route('register') }}" class="font-semibold text-gov-blue hover:text-blue-800 transition-colors duration-200">
                            daftar akun baru
                        </a>
                    </p>
                </div>
                
                <!-- Login Form -->
                <form class="space-y-6" action="{{ route('login') }}" method="POST">
                    @csrf
                    
                    <div class="grid grid-cols-1 gap-6">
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

                        <!-- Password Field -->
                        <div class="space-y-2">
                            <label for="password" class="block text-sm font-semibold text-gray-700">Password <span class="text-red-500">*</span></label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input id="password" name="password" type="password" autocomplete="current-password" required 
                                       class="w-full pl-12 pr-14 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('password') border-red-400 focus:ring-red-400 @enderror" 
                                       placeholder="Masukkan password Anda">
                                <button type="button" class="password-toggle absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gov-blue transition-colors" data-target="password">
                                    <svg class="w-5 h-5 password-icon-show" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg class="w-5 h-5 hidden password-icon-hide" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a9.956 9.956 0 012.419-4.362M9.88 9.88a3 3 0 104.24 4.24"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 00-3-3M3 3l18 18"/>
                                    </svg>
                                    <span class="sr-only password-toggle-label">Tampilkan password</span>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember" name="remember" type="checkbox" 
                                       class="h-4 w-4 text-gov-blue focus:ring-gov-blue border-gray-300 rounded">
                                <label for="remember" class="ml-2 block text-sm text-gray-600">
                                    Ingat saya
                                </label>
                            </div>
                            <a href="{{ route('password.request') }}" class="text-sm font-medium text-gov-blue hover:text-blue-700">Lupa password?</a>
                        </div>
                    </div>

                    <!-- Login Button -->
                    <div class="pt-4">
                        <button type="submit" class="group w-full inline-flex items-center justify-center gap-4 px-6 py-4 bg-gradient-to-r from-[#2563eb] via-[#1d4ed8] to-[#0b3bc1] text-white font-bold text-lg rounded-2xl shadow-md transition-all duration-200 hover:shadow-lg hover:from-[#1d4ed8] hover:via-[#1b44b8] hover:to-[#0a329f]">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 group-hover:bg-white/20 transition-colors duration-200">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                </svg>
                            </span>
                            <span>Masuk ke Akun</span>
                            <svg class="h-5 w-5 text-white/80 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const passwordToggles = document.querySelectorAll('.password-toggle');
    passwordToggles.forEach(toggle => {
        const targetId = toggle.dataset.target;
        const input = document.getElementById(targetId);
        const showIcon = toggle.querySelector('.password-icon-show');
        const hideIcon = toggle.querySelector('.password-icon-hide');
        const label = toggle.querySelector('.password-toggle-label');

        toggle.addEventListener('click', () => {
            const isPassword = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPassword ? 'text' : 'password');

            showIcon.classList.toggle('hidden', isPassword);
            hideIcon.classList.toggle('hidden', !isPassword);

            if (label) {
                label.textContent = isPassword ? 'Sembunyikan password' : 'Tampilkan password';
            }
        });
    });
});
</script>
@endpush
