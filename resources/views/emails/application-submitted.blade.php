<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lamaran Baru Diterima</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: #3B82F6; color: white; padding: 20px; text-align: center; }
        .content { padding: 30px; background: #f8f9fa; }
        .job-info { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .applicant-info { background: #e3f2fd; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .button { display: inline-block; padding: 12px 24px; background: #3B82F6; color: white; text-decoration: none; border-radius: 6px; margin: 20px 0; }
        .footer { text-align: center; color: #666; font-size: 14px; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Lamaran Baru Diterima!</h1>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $application->job->company->user->name }}</strong>,</p>
            
            <p>Anda mendapat lamaran baru untuk lowongan kerja di perusahaan <strong>{{ $application->job->company->name }}</strong>.</p>
            
            <div class="job-info">
                <h3>📋 Detail Lowongan</h3>
                <p><strong>Posisi:</strong> {{ $application->job->title }}</p>
                <p><strong>Lokasi:</strong> {{ $application->job->location }}</p>
                <p><strong>Tipe:</strong> {{ ucfirst($application->job->type) }}</p>
                @if($application->job->salary_min)
                    <p><strong>Gaji:</strong> {{ App\Helpers\SalaryHelper::format($application->job->salary) }}</p>
                @endif
            </div>
            
            <div class="applicant-info">
                <h3>👤 Detail Pelamar</h3>
                <p><strong>Nama:</strong> {{ $application->user->name }}</p>
                <p><strong>Email:</strong> {{ $application->user->email }}</p>
                <p><strong>Tanggal Melamar:</strong> {{ $application->created_at->format('d F Y, H:i') }}</p>
                @if($application->cover_letter)
                    <p><strong>Surat Lamaran:</strong></p>
                    <p style="font-style: italic; background: white; padding: 15px; border-radius: 4px;">
                        {{ $application->cover_letter }}
                    </p>
                @endif
            </div>
            
            <div style="text-align: center;">
                <a href="{{ route('umkm.applications.index') }}" class="button">
                    Lihat Semua Lamaran
                </a>
            </div>
            
            <p>Silakan login ke dashboard UMKM Anda untuk melihat detail lengkap dan mengelola lamaran ini.</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis dari Platform Job UMKM</p>
            <p>Jika Anda tidak mengharapkan email ini, silakan abaikan.</p>
        </div>
    </div>
</body>
</html>
