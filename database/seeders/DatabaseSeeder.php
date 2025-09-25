<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use App\Models\Job;
use App\Models\Application;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Super Admin
        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@webloker.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        // Create UMKM Users
        $umkm1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@warungmaju.com',
            'password' => Hash::make('password'),
            'role' => 'umkm',
        ]);

        $umkm2 = User::create([
            'name' => 'Siti Rahma',
            'email' => 'siti@tokobahagia.com',
            'password' => Hash::make('password'),
            'role' => 'umkm',
        ]);

        // Create Companies
        $company1 = Company::create([
            'user_id' => $umkm1->id,
            'name' => 'Warung Maju Jaya',
            'industry' => 'Kuliner',
            'address' => 'Jl. Raya No. 123, Jakarta Selatan',
        ]);

        $company2 = Company::create([
            'user_id' => $umkm2->id,
            'name' => 'Toko Bahagia',
            'industry' => 'Retail',
            'address' => 'Jl. Merdeka No. 456, Bandung',
        ]);

        // Create Jobs
        Job::create([
            'company_id' => $company1->id,
            'title' => 'Pelayan Restoran',
            'description' => 'Melayani pelanggan dengan ramah, mengambil pesanan, dan menyajikan makanan.',
            'requirements' => 'Pendidikan min SMA, berpengalaman lebih diutamakan, komunikatif',
            'salary' => '3500000',
            'location' => 'Jakarta Selatan',
            'status' => 'aktif',
        ]);

        Job::create([
            'company_id' => $company1->id,
            'title' => 'Chef Assistant',
            'description' => 'Membantu chef utama dalam persiapan makanan dan menjaga kebersihan dapur.',
            'requirements' => 'Pengalaman di dapur, mampu bekerja di bawah tekanan, higienis',
            'salary' => '4000000',
            'location' => 'Jakarta Selatan',
            'status' => 'aktif',
        ]);

        Job::create([
            'company_id' => $company2->id,
            'title' => 'Sales Advisor',
            'description' => 'Melayani customer, menjelaskan produk, dan melakukan penjualan.',
            'requirements' => 'Pendidikan min SMA, pengalaman sales, komunikatif, target oriented',
            'salary' => '3200000',
            'location' => 'Bandung',
            'status' => 'aktif',
        ]);

        // Create Jobseeker Users
        $jobseeker1 = User::create([
            'name' => 'Ahmad Rizki',
            'email' => 'ahmad.rizki@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'jobseeker',
        ]);

        $jobseeker2 = User::create([
            'name' => 'Diana Sari',
            'email' => 'diana.sari@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'jobseeker',
        ]);

        $jobseeker3 = User::create([
            'name' => 'Eko Prasetyo',
            'email' => 'eko.prasetyo@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'jobseeker',
        ]);

        // Create Sample Applications
        Application::create([
            'job_id' => 1, // Pelayan Restoran
            'user_id' => $jobseeker1->id,
            'status' => 'diproses',
        ]);

        Application::create([
            'job_id' => 2, // Chef Assistant
            'user_id' => $jobseeker2->id,
            'status' => 'diterima',
        ]);

        Application::create([
            'job_id' => 3, // Sales Advisor
            'user_id' => $jobseeker3->id,
            'status' => 'diproses',
        ]);
    }
}
