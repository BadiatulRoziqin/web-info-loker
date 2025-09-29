# 📌 Web Info Loker (Hiring Platform UMKM)

Aplikasi web berbasis Laravel untuk memfasilitasi UMKM dalam memposting lowongan kerja, serta membantu pencari kerja (jobseeker) menemukan pekerjaan.  
Super Admin berfungsi sebagai pengelola platform, UMKM dapat memposting lowongan, dan jobseeker dapat melamar pekerjaan dengan mudah.

---

## 🚀 Tech Stack
- **Backend**: Laravel 12 (PHP 8.2+)  
- **Frontend**: Blade (Laravel Blade Template Engine + TailwindCSS)  
- **Database**: MySQL  
- **Integrasi**: WhatsApp API (opsional untuk notifikasi cepat) / Email (untuk notifikasi lamaran & status)  

---

## 👥 Roles
### 🔹 Super Admin (Platform Owner)
- Moderasi UMKM baru & lowongan (opsional)  
- Pantau aktivitas & laporan global  

### 🔹 UMKM (HR/Owner)
- Buat profil perusahaan/usahanya  
- Upload & kelola lowongan  
- Review & kelola pelamar  
- Update status lamaran (diproses, diterima, ditolak)  

### 🔹 Jobseeker (Pelamar)
- Buat akun pribadi  
- Cari & lamar lowongan  
- Upload CV / isi profil  
- Pantau status lamaran  

---

## 📄 Halaman & Fitur
- **Authentication**: Login / Register (role-based: UMKM atau Jobseeker), Reset password via email  
- **Landing Page**:  
  - Hero section: CTA “Daftar sebagai UMKM” & “Cari Loker”  
  - List lowongan terbaru  
  - Statistik singkat (jumlah UMKM, jumlah loker aktif)  

- **Dashboard UMKM**:  
  - Profil Usaha → Nama, bidang, alamat, logo  
  - Kelola Lowongan → tambah/edit/hapus job, atur status (aktif/tutup)  
  - Kelola Pelamar → lihat daftar pelamar per loker, download CV, update status lamaran  

- **Dashboard Pelamar**:  
  - Profil Pelamar → biodata, pengalaman, upload CV  
  - Cari Loker → filter posisi, lokasi, gaji  
  - Riwayat Lamaran → daftar lowongan yang sudah dilamar + statusnya  

- **Dashboard Super Admin (opsional)**:  
  - Moderasi UMKM baru (approve/ban)  
  - Lihat semua lowongan & pelamar  
  - Statistik global (jumlah loker, jumlah pelamar, jumlah UMKM)  

---

## 🔄 Alur Utama
1. UMKM daftar akun → isi profil → posting lowongan.  
2. Pelamar daftar akun → cari lowongan → apply.  
3. UMKM review lamaran → update status → pelamar dapat notifikasi via email/WhatsApp (opsional).  

---

## 🗂 Struktur Database

### Tabel: users
- id  
- name  
- email  
- password  
- role (super_admin / umkm / jobseeker)  
- created_at  
- updated_at  

### Tabel: companies
- id  
- user_id (relasi ke users)  
- name  
- industry  
- address  
- logo  
- created_at  
- updated_at  

### Tabel: jobs
- id  
- company_id (relasi ke companies)  
- title  
- description  
- requirements  
- salary  
- location  
- status (aktif/tutup)  
- created_at  
- updated_at  

### Tabel: applications
- id  
- job_id (relasi ke jobs)  
- user_id (pelamar, relasi ke users)  
- cv_file  
- status (diproses / diterima / ditolak)  
- created_at  
- updated_at  

---

## ⚙️ Instalasi & Setup

1. Clone repository:
   ```bash
   git clone https://github.com/username/web-loker.git
   cd web-loker
   ```

2. Install dependencies:
   ```bash
   composer install
   npm install && npm run dev
   ```

3. Salin file `.env` dan sesuaikan konfigurasi database:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. Migrasi database:
   ```bash
   php artisan migrate
   ```

5. Jalankan server:
   ```bash
   php artisan serve
   ```

6. Akses aplikasi di `http://127.0.0.1:8000`

---

## 📌 Status Project
✅ Authentication (Login/Register)  
✅ Role-based Dashboard (Super Admin, UMKM, Jobseeker)  
✅ Posting & Kelola Lowongan  
✅ Melamar Lowongan (Jobseeker)  
✅ Moderasi & Statistik (Super Admin, opsional)  

🚧 Fitur tambahan dapat dikembangkan sesuai kebutuhan.

---

## 🛠 Pembaruan Terbaru
- 29 Sep 2025 — Modal interaktif pada halaman `admin/users` untuk aksi **Lihat** & **Edit** lengkap dengan validasi aman dan AJAX.
- 29 Sep 2025 — Perbaikan bug lamaran jobseeker pertama kali & penyempurnaan default ekspektasi gaji.
