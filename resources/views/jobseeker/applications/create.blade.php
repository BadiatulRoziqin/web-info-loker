@extends('layouts.app')

@section('title', 'Lamar Pekerjaan - ' . $job->title)

@section('content')
@php($authUser = auth()->user())
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8 mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $job->title }}</h1>
                    <p class="text-lg text-gray-600 mt-2">{{ $job->company->name }}</p>
                    <div class="flex items-center text-gray-500 mt-2">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/>
                        </svg>
                        {{ $job->location }}
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-2xl font-bold text-green-600">{{ App\Helpers\SalaryHelper::format($job->salary) }}</div>
                    <div class="text-sm text-gray-500">Per bulan</div>
                </div>
            </div>
        </div>

        <!-- Application Form -->
        <form action="{{ route('jobseeker.jobs.apply', $job) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf
            
            <!-- Personal Information -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <div class="w-1 h-8 bg-gov-blue rounded-full mr-4"></div>
                    Data Pribadi
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="full_name" value="{{ old('full_name', $authUser->name) }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('full_name') border-red-500 @enderror">
                        @error('full_name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nomor Telepon <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone" value="{{ old('phone', $authUser->phone) }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('phone') border-red-500 @enderror">
                        @error('phone')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tanggal Lahir <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('birth_date') border-red-500 @enderror">
                        @error('birth_date')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <select name="gender" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('gender') border-red-500 @enderror">
                            <option value="">Pilih jenis kelamin</option>
                            <option value="laki-laki" {{ old('gender') == 'laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ old('gender') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('gender')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Alamat Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea name="address" rows="3" required 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('address') border-red-500 @enderror">{{ old('address', $authUser->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Education -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <div class="w-1 h-8 bg-emerald-500 rounded-full mr-4"></div>
                    Pendidikan
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tingkat Pendidikan <span class="text-red-500">*</span>
                        </label>
                        <select name="education_level" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('education_level') border-red-500 @enderror">
                            <option value="">Pilih tingkat pendidikan</option>
                            <option value="SD" {{ old('education_level') == 'SD' ? 'selected' : '' }}>SD</option>
                            <option value="SMP" {{ old('education_level') == 'SMP' ? 'selected' : '' }}>SMP</option>
                            <option value="SMA/SMK" {{ old('education_level') == 'SMA/SMK' ? 'selected' : '' }}>SMA/SMK</option>
                            <option value="D3" {{ old('education_level') == 'D3' ? 'selected' : '' }}>D3</option>
                            <option value="S1" {{ old('education_level') == 'S1' ? 'selected' : '' }}>S1</option>
                            <option value="S2" {{ old('education_level') == 'S2' ? 'selected' : '' }}>S2</option>
                            <option value="S3" {{ old('education_level') == 'S3' ? 'selected' : '' }}>S3</option>
                        </select>
                        @error('education_level')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Nama Institusi <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="institution" value="{{ old('institution') }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('institution') border-red-500 @enderror">
                        @error('institution')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Jurusan/Program Studi</label>
                        <input type="text" name="major" value="{{ old('major') }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('major') border-red-500 @enderror">
                        @error('major')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Tahun Lulus <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="graduation_year" value="{{ old('graduation_year') }}" required 
                               min="1980" max="{{ date('Y') + 10 }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('graduation_year') border-red-500 @enderror">
                        @error('graduation_year')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Work Experience -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <div class="w-1 h-8 bg-yellow-500 rounded-full mr-4"></div>
                    Pengalaman Kerja
                    <span class="ml-2 text-sm font-normal text-gray-500">(Opsional)</span>
                </h2>
                
                <!-- No Experience Option -->
                <div class="mb-6">
                    <label class="flex items-center space-x-3 p-4 border border-gray-200 rounded-xl hover:bg-gray-50 cursor-pointer">
                        <input type="checkbox" id="no-experience" name="no_experience" value="1" 
                               class="w-5 h-5 text-gov-blue border-gray-300 rounded focus:ring-gov-blue focus:ring-2">
                        <span class="text-sm font-medium text-gray-700">
                            Saya belum memiliki pengalaman kerja / Fresh Graduate
                        </span>
                    </label>
                </div>
                
                <div id="experience-container">
                    <!-- Experience entries will be added here -->
                </div>
                
                <div class="flex flex-col sm:flex-row gap-4 mt-6" id="experience-actions">
                    <button type="button" id="add-experience" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition-colors shadow-md">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        Tambah Pengalaman
                    </button>
                </div>
            </div>

            <!-- Skills & Additional Info -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                    <div class="w-1 h-8 bg-purple-500 rounded-full mr-4"></div>
                    Keahlian & Informasi Tambahan
                </h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Keahlian</label>
                        <textarea name="skills" rows="3" placeholder="Sebutkan keahlian yang Anda miliki (pisahkan dengan koma)"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('skills') border-red-500 @enderror">{{ old('skills', $authUser->skills) }}</textarea>
                        @error('skills')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ekspektasi Gaji</label>
                        <input type="text" name="expected_salary" value="{{ old('expected_salary') }}"
                               placeholder="Contoh: 30.000.000"
                               data-expected-salary-input
                               inputmode="numeric"
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('expected_salary') border-red-500 @enderror">
                        @error('expected_salary')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Upload CV <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="cv_file" accept=".pdf,.doc,.docx" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent @error('cv_file') border-red-500 @enderror">
                        <p class="text-xs text-gray-500 mt-2">Format: PDF, DOC, atau DOCX. Maksimal 2MB.</p>
                        @error('cv_file')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-between items-center bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
                <a href="{{ route('jobs.show', $job) }}" class="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 rounded-xl hover:bg-gray-50 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
                
                <button type="submit" class="inline-flex items-center px-8 py-4 bg-blue-900 hover:bg-blue-800 text-white font-bold text-lg rounded-xl hover:from-blue-700 hover:to-blue-800 transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-xl">
                    <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    </svg>
                    Kirim Lamaran
                </button>
            </div>
        </form>
    </div>
</div>

<script>
let experienceCount = 1;

const sanitizeSalary = (value) => (value || '').toString().replace(/\D/g, '');
const formatSalary = (value) => value ? value.replace(/\B(?=(\d{3})+(?!\d))/g, '.') : '';

const expectedSalaryInput = document.querySelector('[data-expected-salary-input]');
let defaultExpectedSalary = '';

if (expectedSalaryInput) {
    defaultExpectedSalary = sanitizeSalary(expectedSalaryInput.dataset.defaultSalary || '');

    const applyFormattedSalary = (rawValue) => {
        const sanitized = sanitizeSalary(rawValue);
        if (sanitized) {
            expectedSalaryInput.value = formatSalary(sanitized);
            expectedSalaryInput.dataset.rawValue = sanitized;
        } else {
            expectedSalaryInput.value = '';
            expectedSalaryInput.dataset.rawValue = '';
        }
    };

    if (sanitizeSalary(expectedSalaryInput.value)) {
        applyFormattedSalary(expectedSalaryInput.value);
    } else if (defaultExpectedSalary) {
        applyFormattedSalary(defaultExpectedSalary);
    }

    expectedSalaryInput.addEventListener('input', () => {
        const sanitized = sanitizeSalary(expectedSalaryInput.value);
        expectedSalaryInput.value = formatSalary(sanitized);
        expectedSalaryInput.dataset.rawValue = sanitized;
    });

    expectedSalaryInput.addEventListener('blur', () => {
        const sanitized = sanitizeSalary(expectedSalaryInput.value);
        if (!sanitized && defaultExpectedSalary) {
            applyFormattedSalary(defaultExpectedSalary);
        } else {
            applyFormattedSalary(sanitized);
        }
    });
}

// Handle no experience checkbox
document.getElementById('no-experience').addEventListener('change', function() {
    const experienceContainer = document.getElementById('experience-container');
    const experienceActions = document.getElementById('experience-actions');
    
    if (this.checked) {
        // Hide experience section and clear any existing entries
        experienceContainer.style.display = 'none';
        experienceActions.style.display = 'none';
        experienceContainer.innerHTML = '';
    } else {
        // Show experience section
        experienceContainer.style.display = 'block';
        experienceActions.style.display = 'flex';
    }
});

document.getElementById('add-experience').addEventListener('click', function() {
    const container = document.getElementById('experience-container');
    const newExperience = document.createElement('div');
    newExperience.className = 'experience-item border border-gray-200 rounded-xl p-6 mb-4 relative';
    newExperience.innerHTML = `
        <button type="button" class="absolute top-4 right-4 text-red-500 hover:text-red-700" onclick="this.parentElement.remove()">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Perusahaan</label>
                <input type="text" name="experience[${experienceCount}][company]" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Posisi/Jabatan</label>
                <input type="text" name="experience[${experienceCount}][position]" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Periode Mulai</label>
                <input type="month" name="experience[${experienceCount}][start_date]" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Periode Selesai</label>
                <input type="month" name="experience[${experienceCount}][end_date]" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Kosongkan jika masih bekerja</p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Pekerjaan</label>
                <textarea name="experience[${experienceCount}][description]" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-gov-blue focus:border-transparent"></textarea>
            </div>
        </div>
    `;
    container.appendChild(newExperience);
    experienceCount++;
});

// Form validation on submit
document.querySelector('form').addEventListener('submit', function(e) {
    if (expectedSalaryInput) {
        let sanitizedSalary = sanitizeSalary(expectedSalaryInput.value);
        if (!sanitizedSalary && defaultExpectedSalary) {
            sanitizedSalary = defaultExpectedSalary;
        }
        expectedSalaryInput.value = sanitizedSalary;
    }

    const requiredFields = [
        'full_name', 'phone', 'birth_date', 'gender', 'address',
        'education_level', 'institution', 'graduation_year', 'cv_file'
    ];
    
    let hasErrors = false;
    
    requiredFields.forEach(function(fieldName) {
        const field = document.querySelector(`[name="${fieldName}"]`);
        if (field && !field.value.trim()) {
            field.classList.add('border-red-500');
            hasErrors = true;
        } else if (field) {
            field.classList.remove('border-red-500');
        }
    });
    
    if (hasErrors) {
        e.preventDefault();
        alert('Mohon lengkapi semua field yang bertanda * (wajib) sebelum mengirim lamaran.');
        window.scrollTo({ top: 0, behavior: 'smooth' });

        if (expectedSalaryInput) {
            const restoreValue = sanitizeSalary(expectedSalaryInput.value || defaultExpectedSalary);
            expectedSalaryInput.value = formatSalary(restoreValue);
        }
    }
});
</script>
@endsection
