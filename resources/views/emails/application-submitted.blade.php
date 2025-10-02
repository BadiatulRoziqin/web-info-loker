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
            <h1>Lamaran Baru Telah Masuk</h1>
        </div>

        <div class="content">
            <p>Halo <strong>{{ $application->job->company->user->name }}</strong>,</p>

            <p>Kabar baik! Kandidat baru telah melengkapi lamaran untuk posisi <strong>{{ $application->job->title }}</strong> di <strong>{{ $application->job->company->name }}</strong>. Berikut ringkasannya untuk Anda tinjau.</p>

            <div class="job-info">
                <h3>📋 Informasi Lowongan</h3>
                <p><strong>Posisi</strong> &nbsp;: {{ $application->job->title }}</p>
                <p><strong>Lokasi</strong> &nbsp;: {{ $application->job->location }}</p>
                <p><strong>Tipe Kerja</strong> &nbsp;: {{ ucfirst($application->job->type) }}</p>
                @if($application->job->salary)
                    <p><strong>Rentang Gaji</strong> &nbsp;: {{ App\Helpers\SalaryHelper::format($application->job->salary) }}</p>
                @endif
                <p><strong>Diterima Pada</strong> &nbsp;: {{ $application->created_at->format('d F Y, H:i') }} WIB</p>
            </div>

            <div class="applicant-info">
                <h3>👤 Profil Pelamar</h3>
                <p><strong>Nama</strong> &nbsp;: {{ $application->user->name }}</p>
                <p><strong>Email</strong> &nbsp;: {{ $application->user->email }}</p>
                @if($application->phone)
                    <p><strong>Telepon</strong> &nbsp;: {{ $application->phone }}</p>
                @endif
                @if($application->cover_letter)
                    <p><strong>Pesan Kandidat</strong>:</p>
                    <blockquote style="font-style: italic; background: white; padding: 15px; border-radius: 6px; border-left: 4px solid #3B82F6; margin: 12px 0;">
                        {{ $application->cover_letter }}
                    </blockquote>
                @endif
            </div>

            <p style="margin-top: 24px;">Anda dapat meninjau CV, pengalaman kerja, serta menindaklanjuti kandidat melalui dashboard UMKM.</p>

            <div style="text-align: center;">
                <a href="{{ route('umkm.applications.index') }}" class="button">Buka Dashboard Perekrutan</a>
            </div>

            <p>Terima kasih telah mempercayakan proses rekrutmen Anda kepada Platform Rekrutmen UMKM. Semoga kandidat ini menjadi talenta terbaik berikutnya di tim Anda!</p>
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis dari Platform Job UMKM</p>
            <p>Jika Anda tidak mengharapkan email ini, silakan abaikan.</p>
        </div>
    </div>
</body>
</html>
