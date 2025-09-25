@extends('layouts.app')

@section('title', 'Posting Lowongan Baru')

@section('content')
<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow">
            <!-- Header -->
            <div class="px-6 py-4 border-b border-gray-200">
                <h1 class="text-2xl font-bold text-gray-900">Posting Lowongan Baru</h1>
                <p class="mt-1 text-sm text-gray-600">{{ $company->name }}</p>
            </div>

            <!-- Form -->
            <form action="{{ route('umkm.jobs.store') }}" method="POST" class="px-6 py-6 space-y-6">
                @csrf

                <!-- Job Title -->
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700">Posisi/Jabatan *</label>
                    <input type="text" name="title" id="title" required
                           value="{{ old('title') }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('title') border-red-300 @enderror"
                           placeholder="Contoh: Sales Executive, Chef, Kasir">
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Location -->
                <div>
                    <label for="location" class="block text-sm font-medium text-gray-700">Lokasi Kerja *</label>
                    <input type="text" name="location" id="location" required
                           value="{{ old('location') }}"
                           class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('location') border-red-300 @enderror"
                           placeholder="Contoh: Jakarta Selatan, Bandung, Surabaya">
                    @error('location')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Salary -->
                <div>
                    <label for="salary" class="block text-sm font-medium text-gray-700">Gaji/Upah *</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-sm font-medium">Rp</span>
                        </div>
                        <input type="text" name="salary" id="salary" required
                               value="{{ old('salary') }}"
                               class="mt-1 block w-full pl-12 pr-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('salary') border-red-300 @enderror"
                               placeholder="Masukkan angka (contoh: 4000000)"
                               oninput="formatRupiah(this)">
                        <input type="hidden" name="salary_raw" id="salary_raw" value="">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Format otomatis akan diterapkan (4000000 → 4.000.000)</p>
                    @error('salary')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Job Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Deskripsi Pekerjaan *</label>
                    <textarea name="description" id="description" rows="5" required
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-300 @enderror"
                              placeholder="Jelaskan tugas dan tanggung jawab dari posisi ini...">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Requirements -->
                <div>
                    <label for="requirements" class="block text-sm font-medium text-gray-700">Persyaratan *</label>
                    <textarea name="requirements" id="requirements" rows="5" required
                              class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('requirements') border-red-300 @enderror"
                              placeholder="Jelaskan kualifikasi dan persyaratan yang dibutuhkan...">{{ old('requirements') }}</textarea>
                    @error('requirements')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status Lowongan *</label>
                    <select name="status" id="status" required
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 @error('status') border-red-300 @enderror">
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif (Menerima Lamaran)</option>
                        <option value="tutup" {{ old('status') == 'tutup' ? 'selected' : '' }}>Tutup (Tidak Menerima Lamaran)</option>
                    </select>
                    @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tips -->
                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Tips membuat lowongan yang menarik:</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <ul class="list-disc pl-5 space-y-1">
                                    <li>Gunakan judul posisi yang jelas dan spesifik</li>
                                    <li>Jelaskan tanggung jawab dan benefit dengan detail</li>
                                    <li>Sebutkan persyaratan yang realistis</li>
                                    <li>Cantumkan range gaji yang kompetitif</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-3 pt-6 border-t border-gray-200">
                    <a href="{{ route('umkm.jobs.index') }}" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Batal
                    </a>
                    <button type="submit" class="bg-blue-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Posting Lowongan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

<script>
function formatRupiah(input) {
    // Hapus semua karakter non-digit
    let value = input.value.replace(/\D/g, '');
    
    // Simpan nilai asli tanpa format
    document.getElementById('salary_raw').value = value;
    
    // Format dengan titik sebagai pemisah ribuan
    if (value) {
        value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    
    // Set nilai yang sudah diformat ke input
    input.value = value;
}

// Format nilai awal saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    const salaryInput = document.getElementById('salary');
    if (salaryInput.value) {
        formatRupiah(salaryInput);
    }
});

// Pastikan form mengirim nilai yang benar
document.querySelector('form').addEventListener('submit', function() {
    const salaryInput = document.getElementById('salary');
    const rawValue = salaryInput.value.replace(/\D/g, '');
    
    // Set nilai tanpa format untuk dikirim ke server
    salaryInput.value = rawValue;
});
</script>
