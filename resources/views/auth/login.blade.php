@extends('layouts.app')

@section('title', 'Masuk ke Akun Anda')

@section('content')
<!-- Login Page with Government Design -->
<div class="min-h-screen bg-gradient-to-br from-gov-blue via-blue-800 to-blue-900 relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-gov-gold/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-72 h-72 bg-blue-600/5 rounded-full blur-2xl"></div>
    
    <!-- Content Container -->
    <div class="relative min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-lg w-full">
            <!-- Login Card -->
            <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-2xl border border-white/20 p-8 sm:p-10">
                <!-- Header Section -->
                <div class="text-center mb-8">
                    <!-- Logo/Icon -->
                    <div class="mx-auto w-20 h-20 bg-gradient-to-br from-gov-blue to-blue-800 rounded-2xl flex items-center justify-center mb-6 shadow-lg">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                        </svg>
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
                                       class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white @error('password') border-red-400 focus:ring-red-400 @enderror" 
                                       placeholder="Masukkan password Anda">
                            </div>
                            @error('password')
                                <p class="text-sm text-red-600 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <input id="remember" name="remember" type="checkbox" 
                                       class="h-4 w-4 text-gov-blue focus:ring-gov-blue border-gray-300 rounded transition-colors duration-200">
                                <label for="remember" class="ml-3 block text-sm text-gray-700 font-medium">
                                    Ingat saya
                                </label>
                            </div>

                            <div class="text-sm">
                                <a href="#" class="font-semibold text-gov-blue hover:text-blue-800 transition-colors duration-200">
                                    Lupa password?
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Login Button -->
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
                                            <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                                
                                <!-- Text -->
                                <span class="relative">Masuk ke Akun</span>
                                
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

                    <!-- Demo Accounts Section -->
                    <div class="mt-8">
                        <div class="relative">
                            <div class="absolute inset-0 flex items-center">
                                <div class="w-full border-t border-gray-200"></div>
                            </div>
                            <div class="relative flex justify-center text-sm">
                                <span class="px-4 bg-white text-gray-500 font-medium">Akun Demo</span>
                            </div>
                        </div>

                        <div class="mt-6 bg-gray-50 rounded-xl p-4">
                            <div class="text-xs text-gray-600 space-y-2">
                                <div class="flex justify-between items-center py-1">
                                    <span class="font-semibold text-gray-700">Super Admin:</span>
                                    <span class="font-mono">admin@webloker.com / password</span>
                                </div>
                                <div class="flex justify-between items-center py-1">
                                    <span class="font-semibold text-gray-700">UMKM:</span>
                                    <span class="font-mono">budi@warungmaju.com / password</span>
                                </div>
                                <div class="flex justify-between items-center py-1">
                                    <span class="font-semibold text-gray-700">Jobseeker:</span>
                                    <span class="font-mono">ahmad.rizki@gmail.com / password</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
