@extends('layouts.auth')

@section('title', 'Daftar Akun Baru')

@section('content')
<!-- Register Page with Government Design -->
<div class="min-h-screen bg-gradient-to-br from-[#1d4ed8] via-[#173cc2] to-[#10248f] relative overflow-hidden">
    <!-- Background Elements -->
    <div class="absolute inset-0 bg-white/5 mix-blend-soft-light"></div>
    <div class="absolute top-[-10rem] left-[-6rem] w-[36rem] h-[36rem] bg-white/12 rounded-full blur-3xl"></div>
    <div class="absolute bottom-[-8rem] right-[-6rem] w-[32rem] h-[32rem] bg-[#0f2c9c]/35 rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[18rem] h-[18rem] bg-white/8 rounded-full blur-2xl"></div>
    
    <!-- Content Container -->
    <div class="relative min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-lg w-full">
            <!-- Register Card -->
            <div class="bg-white/95 backdrop-blur-sm rounded-3xl shadow-[0_35px_100px_rgba(15,23,42,0.35)] border border-white/30 p-8 sm:p-10">
                <!-- Header Section -->
                <div class="text-center mb-8">
                    <!-- Logo/Icon -->
                    <div class="mx-auto w-20 h-20 bg-white rounded-2xl flex items-center justify-center mb-6 shadow-lg border border-blue-100">
                        <img src="{{ asset('images/logo-loker.png') }}" alt="Logo Loker" class="w-14 h-14 object-contain">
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
                        <div class="space-y-4">
                            <label class="block text-sm font-semibold text-gray-700">
                                Daftar Sebagai <span class="text-red-500">*</span>
                            </label>

                            <input type="hidden" name="role" id="role-input" value="{{ old('role', request('role', 'jobseeker')) }}">

                            <div class="relative" id="role-dropdown">
                                <button type="button" id="role-dropdown-button" class="relative w-full rounded-3xl border border-white/40 bg-gradient-to-br from-white/96 via-white/92 to-white/88 px-7 py-6 backdrop-blur-xl shadow-[0_25px_60px_rgba(15,23,42,0.12)] transition-all duration-300 hover:shadow-[0_35px_80px_rgba(15,23,42,0.18)] focus:outline-none focus:ring-4 focus:ring-gov-blue/25">
                                    <div id="role-button-glow" class="absolute inset-0 rounded-3xl opacity-0 transition-opacity duration-300 pointer-events-none bg-gradient-to-r from-gov-blue/25 via-blue-400/15 to-emerald-300/20"></div>
                                    <div class="relative flex items-center justify-between gap-6">
                                        <div class="flex items-start gap-5">
                                            <div id="role-button-icon" class="shrink-0"></div>
                                            <div class="space-y-2">
                                                <span id="role-button-badge" class="inline-flex items-center px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] rounded-full"></span>
                                                <h3 id="role-button-title" class="text-2xl font-black text-slate-900 leading-tight"></h3>
                                                <p id="role-button-desc" class="text-sm text-slate-600 leading-relaxed"></p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <span id="role-button-meta" class="hidden sm:inline-flex items-center px-3 py-1 text-[11px] font-semibold uppercase tracking-wider rounded-full bg-slate-100 text-slate-600">Dipilih</span>
                                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 bg-white shadow-inner">
                                                <svg id="role-dropdown-arrow" class="w-5 h-5 text-slate-600 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                                            </span>
                                        </div>
                                    </div>
                                </button>

                                <div id="role-dropdown-panel" class="hidden absolute inset-x-0 z-20 mt-3 rounded-3xl border border-white/40 bg-white/96 backdrop-blur-xl shadow-[0_35px_80px_rgba(15,23,42,0.22)] overflow-hidden">
                                    <div class="flex flex-col divide-y divide-slate-100/60">
                                        <button type="button" class="role-dropdown-item relative text-left px-7 py-6 transition-all duration-200" data-role="jobseeker">
                                            <div class="role-dropdown-highlight absolute inset-0 rounded-3xl border border-transparent bg-gradient-to-br from-blue-500/10 via-blue-300/5 to-blue-100/10 opacity-0 transition-opacity duration-200"></div>
                                            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                                                <div class="flex items-start gap-4">
                                                    <div class="role-dropdown-icon w-14 h-14 rounded-3xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-inner">
                                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                                    </div>
                                                    <div class="space-y-2">
                                                        <span class="role-dropdown-badge inline-flex items-center px-3 py-1 text-[11px] font-semibold uppercase tracking-wider rounded-full bg-blue-100 text-blue-700">Talenta Profesional</span>
                                                        <h4 class="text-lg font-semibold text-slate-900">Pencari Kerja</h4>
                                                        <p class="text-sm text-slate-600">Temukan peluang karir eksklusif dan kelola lamaran secara profesional.</p>
                                                    </div>
                                                </div>
                                                <div class="role-dropdown-check inline-flex h-9 w-9 items-center justify-center rounded-full border border-gov-blue/30 bg-gov-blue/10 text-gov-blue opacity-0 transform translate-y-2 transition-all duration-200">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                </div>
                                            </div>
                                        </button>

                                        <button type="button" class="role-dropdown-item relative text-left px-7 py-6 transition-all duration-200" data-role="umkm">
                                            <div class="role-dropdown-highlight absolute inset-0 rounded-3xl border border-transparent bg-gradient-to-br from-emerald-500/10 via-emerald-300/5 to-emerald-100/10 opacity-0 transition-opacity duration-200"></div>
                                            <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                                                <div class="flex items-start gap-4">
                                                    <div class="role-dropdown-icon w-14 h-14 rounded-3xl bg-emerald-50 flex items-center justify-center text-emerald-600 shadow-inner">
                                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                                    </div>
                                                    <div class="space-y-2">
                                                        <span class="role-dropdown-badge inline-flex items-center px-3 py-1 text-[11px] font-semibold uppercase tracking-wider rounded-full bg-emerald-50 text-emerald-600">Partner UMKM</span>
                                                        <h4 class="text-lg font-semibold text-slate-900">UMKM</h4>
                                                        <p class="text-sm text-slate-600">Kelola lowongan dan proses rekrutmen dengan panel terintegrasi.</p>
                                                    </div>
                                                </div>
                                                <div class="role-dropdown-check inline-flex h-9 w-9 items-center justify-center rounded-full border border-emerald-500/40 bg-emerald-500/10 text-emerald-600 opacity-0 transform translate-y-2 transition-all duration-200">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                                </div>
                                            </div>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div id="role-detail-card" class="rounded-3xl border border-white/40 bg-white/85 backdrop-blur-xl px-6 py-6 shadow-inner">
                                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                                    <div>
                                        <h3 id="role-detail-title" class="text-2xl font-black text-gray-900">Pencari Kerja</h3>
                                        <p id="role-detail-desc" class="mt-2 text-sm text-gray-600">Akseskan profil profesional Anda ke ekosistem UMKM nasional dan temukan peluang karir yang terkurasi.</p>
                                    </div>
                                    <div id="role-detail-badge" class="inline-flex items-center px-3 py-1 text-xs font-semibold uppercase tracking-wide rounded-full bg-blue-100 text-blue-700">Talenta Profesional</div>
                                </div>
                                <div id="role-detail-features" class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3"></div>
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
                                       class="w-full pl-12 pr-14 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-gov-blue focus:border-transparent transition-all duration-200 bg-gray-50 focus:bg-white" 
                                       placeholder="Konfirmasi password Anda">
                                <button type="button" class="password-toggle absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gov-blue transition-colors" data-target="password_confirmation">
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
                        </div>
                    </div>

                    <!-- Register Button -->
                    <div class="pt-4">
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-4 px-6 py-4 bg-gradient-to-r from-[#2563eb] via-[#1d4ed8] to-[#0b3bc1] text-white font-bold text-lg rounded-2xl shadow-md transition-all duration-200 hover:shadow-lg hover:from-[#1d4ed8] hover:via-[#1b44b8] hover:to-[#0a329f]">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6zM16 7a1 1 0 10-2 0v1h-1a1 1 0 100 2h1v1a1 1 0 102 0v-1h1a1 1 0 100-2h-1V7z" />
                                </svg>
                            </span>
                            <span>Daftar Sekarang</span>
                            <svg class="h-5 w-5 text-white/80 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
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
    const roleInput = document.getElementById('role-input');
    const dropdownButton = document.getElementById('role-dropdown-button');
    const dropdownWrapper = document.getElementById('role-dropdown');
    const dropdownPanel = document.getElementById('role-dropdown-panel');
    const dropdownArrow = document.getElementById('role-dropdown-arrow');
    const dropdownItems = Array.from(document.querySelectorAll('.role-dropdown-item'));

    const buttonIcon = document.getElementById('role-button-icon');
    const buttonBadge = document.getElementById('role-button-badge');
    const buttonTitle = document.getElementById('role-button-title');
    const buttonDesc = document.getElementById('role-button-desc');
    const buttonGlow = document.getElementById('role-button-glow');
    const buttonMeta = document.getElementById('role-button-meta');

    const detailTitle = document.getElementById('role-detail-title');
    const detailDesc = document.getElementById('role-detail-desc');
    const detailBadge = document.getElementById('role-detail-badge');
    const detailFeatures = document.getElementById('role-detail-features');

    const roleConfig = {
        jobseeker: {
            icon: { text: '🔍', classes: ['bg-blue-500/10', 'text-blue-600', 'border', 'border-blue-300/40'] },
            badge: { text: 'Talenta Profesional', classes: ['bg-blue-100', 'text-blue-700'] },
            title: 'Pencari Kerja',
            buttonDesc: 'Akseskan profil profesional Anda ke ekosistem UMKM nasional.',
            detailDesc: 'Akseskan profil profesional Anda ke ekosistem UMKM nasional dan temukan peluang karir yang terkurasi.',
            detailBadgeClasses: ['bg-blue-100', 'text-blue-700'],
            features: [
                { text: 'Notifikasi peluang real-time', classes: ['bg-blue-50', 'text-blue-600'] },
                { text: 'Dashboard lamaran terpadu', classes: ['bg-blue-50', 'text-blue-600'] }
            ]
        },
        umkm: {
            icon: { text: '🏢', classes: ['bg-emerald-500/10', 'text-emerald-600', 'border', 'border-emerald-300/40'] },
            badge: { text: 'Partner UMKM', classes: ['bg-emerald-50', 'text-emerald-600'] },
            title: 'UMKM',
            buttonDesc: 'Kelola lowongan dan proses rekrutmen dengan panel terintegrasi.',
            detailDesc: 'Kelola lowongan, proses seleksi, dan perkembangan talenta melalui panel rekrutmen yang terintegrasi.',
            detailBadgeClasses: ['bg-emerald-50', 'text-emerald-600'],
            features: [
                { text: 'Sistem pelacakan pelamar', classes: ['bg-emerald-50', 'text-emerald-700'] },
                { text: 'Analitik kebutuhan tenaga kerja', classes: ['bg-emerald-50', 'text-emerald-700'] }
            ]
        }
    };

    function closeDropdown() {
        dropdownPanel.classList.add('hidden');
        dropdownArrow.classList.remove('rotate-180');
        buttonGlow.classList.remove('opacity-100');
        dropdownWrapper.classList.remove('ring-4', 'ring-gov-blue/25');
    }

    function openDropdown() {
        dropdownPanel.classList.remove('hidden');
        dropdownArrow.classList.add('rotate-180');
        buttonGlow.classList.add('opacity-100');
        dropdownWrapper.classList.add('ring-4', 'ring-gov-blue/25');
    }

    function renderRole(role) {
        const config = roleConfig[role] || roleConfig.jobseeker;

        buttonIcon.className = 'w-16 h-16 rounded-[22px] flex items-center justify-center text-3xl shadow-[inset_0_6px_18px_rgba(148,163,184,0.18)] backdrop-blur-sm ' + config.icon.classes.join(' ');
        buttonIcon.textContent = config.icon.text;

        buttonBadge.className = 'inline-flex items-center px-3 py-1 text-xs font-semibold uppercase tracking-wide rounded-full ' + config.badge.classes.join(' ');
        buttonBadge.textContent = config.badge.text;

        buttonTitle.textContent = config.title;
        buttonDesc.textContent = config.buttonDesc;

        detailTitle.textContent = config.title;
        detailDesc.textContent = config.detailDesc;
        detailBadge.className = 'inline-flex items-center px-3 py-1 text-xs font-semibold uppercase tracking-wide rounded-full ' + config.detailBadgeClasses.join(' ');
        detailBadge.textContent = config.badge.text;

        detailFeatures.innerHTML = '';
        config.features.forEach(feature => {
            const item = document.createElement('div');
            item.className = 'flex items-center gap-2 px-4 py-3 rounded-2xl text-xs font-medium shadow-[0_10px_25px_rgba(15,23,42,0.08)] border border-white/50 backdrop-blur-sm ' + feature.classes.join(' ');
            item.innerHTML = `<span class="flex h-6 w-6 items-center justify-center rounded-full bg-white/70 text-current">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </span>${feature.text}`;
            detailFeatures.appendChild(item);
        });

        dropdownItems.forEach(item => {
            const highlight = item.querySelector('.role-dropdown-highlight');
            const checkIcon = item.querySelector('.role-dropdown-check');
            const iconWrap = item.querySelector('.role-dropdown-icon');
            const badge = item.querySelector('.role-dropdown-badge');

            if (item.dataset.role === role) {
                checkIcon.classList.remove('opacity-0', 'translate-y-2');
                checkIcon.classList.add('opacity-100', 'translate-y-0');
                if (highlight) {
                    highlight.classList.add('opacity-100');
                    highlight.classList.remove('opacity-0');
                }
                iconWrap.classList.add('shadow-[0_10px_25px_rgba(37,99,235,0.18)]');
                badge.classList.add('ring-2', 'ring-white', 'shadow');
            } else {
                checkIcon.classList.add('opacity-0', 'translate-y-2');
                checkIcon.classList.remove('opacity-100', 'translate-y-0');
                if (highlight) {
                    highlight.classList.remove('opacity-100');
                    highlight.classList.add('opacity-0');
                }
                iconWrap.classList.remove('shadow-[0_10px_25px_rgba(37,99,235,0.18)]');
                badge.classList.remove('ring-2', 'ring-white', 'shadow');
            }
        });

        roleInput.value = role;
    }

    dropdownButton.addEventListener('click', function() {
        const isHidden = dropdownPanel.classList.contains('hidden');
        if (isHidden) {
            openDropdown();
        } else {
            closeDropdown();
        }
    });

    dropdownItems.forEach(item => {
        item.addEventListener('click', function() {
            renderRole(item.dataset.role);
            closeDropdown();
        });
    });

    document.addEventListener('click', function(e) {
        if (!dropdownButton.contains(e.target) && !dropdownPanel.contains(e.target)) {
            closeDropdown();
        }
    });

    renderRole(roleInput.value || 'jobseeker');

    // Password visibility toggles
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

@endsection
