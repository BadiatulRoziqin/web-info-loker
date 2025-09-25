<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Status Lamaran Diperbarui</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { padding: 20px; text-align: center; }
        .header.accepted { background: #10B981; color: white; }
        .header.rejected { background: #EF4444; color: white; }
        .content { padding: 30px; background: #f8f9fa; }
        .job-info { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .status-badge { display: inline-block; padding: 8px 16px; border-radius: 20px; font-weight: bold; margin: 10px 0; }
        .status-accepted { background: #D1FAE5; color: #065F46; }
        .status-rejected { background: #FEE2E2; color: #991B1B; }
        .button { display: inline-block; padding: 12px 24px; background: #3B82F6; color: white; text-decoration: none; border-radius: 6px; margin: 20px 0; }
        .footer { text-align: center; color: #666; font-size: 14px; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header {{ $application->status }}">
            <h1>
                @if($application->status === 'accepted')
                    🎉 Selamat! Lamaran Anda Diterima
                @else
                    📝 Status Lamaran Diperbarui
                @endif
            </h1>
        </div>
        
        <div class="content">
            <p>Halo <strong>{{ $application->user->name }}</strong>,</p>
            
            <p>Kami ingin menginformasikan bahwa status lamaran Anda telah diperbarui.</p>
            
            <div class="job-info">
                <h3>📋 Detail Lowongan</h3>
                <p><strong>Posisi:</strong> {{ $application->job->title }}</p>
                <p><strong>Perusahaan:</strong> {{ $application->job->company->name }}</p>
                <p><strong>Lokasi:</strong> {{ $application->job->location }}</p>
                <p><strong>Tanggal Melamar:</strong> {{ $application->created_at->format('d F Y') }}</p>
                
                <p><strong>Status Terbaru:</strong></p>
                @if($application->status === 'accepted')
                    <span class="status-badge status-accepted">✅ DITERIMA</span>
                    
                    <div style="background: #D1FAE5; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        <p><strong>🎊 Selamat!</strong></p>
                        <p>Lamaran Anda telah diterima oleh <strong>{{ $application->job->company->name }}</strong>. 
                        Tim HR akan segera menghubungi Anda untuk tahap selanjutnya.</p>
                        
                        <p><strong>Langkah selanjutnya:</strong></p>
                        <ul>
                            <li>Pastikan nomor telepon Anda aktif</li>
                            <li>Siapkan dokumen yang diperlukan</li>
                            <li>Tunggu informasi lebih lanjut dari perusahaan</li>
                        </ul>
                    </div>
                @elseif($application->status === 'rejected')
                    <span class="status-badge status-rejected">❌ DITOLAK</span>
                    
                    <div style="background: #FEE2E2; padding: 15px; border-radius: 8px; margin: 15px 0;">
                        <p>Terima kasih atas minat Anda untuk bergabung dengan <strong>{{ $application->job->company->name }}</strong>.</p>
                        <p>Meskipun lamaran Anda tidak dapat kami proses lebih lanjut untuk posisi ini, 
                        kami menghargai waktu dan usaha yang telah Anda berikan.</p>
                        
                        <p><strong>Jangan menyerah!</strong> Terus cari peluang lain yang sesuai dengan kemampuan Anda.</p>
                    </div>
                @endif
            </div>
            
            <div style="text-align: center;">
                @if($application->status === 'accepted')
                    <a href="{{ route('jobseeker.applications.index') }}" class="button">
                        Lihat Detail Lamaran
                    </a>
                @else
                    <a href="{{ route('home') }}" class="button">
                        Cari Lowongan Lain
                    </a>
                @endif
            </div>
            
            @if($application->status === 'accepted')
                <p><strong>Catatan Penting:</strong> Perusahaan akan menghubungi Anda dalam 1-3 hari kerja. 
                Pastikan email dan nomor telepon Anda aktif.</p>
            @else
                <p>Kami mendorong Anda untuk terus mencari peluang kerja lainnya di platform kami. 
                Ada banyak lowongan menarik yang mungkin sesuai dengan profil Anda.</p>
            @endif
        </div>
        
        <div class="footer">
            <p>Email ini dikirim otomatis dari Platform Job UMKM</p>
            <p>Jika Anda memiliki pertanyaan, silakan hubungi support kami.</p>
        </div>
    </div>
</body>
</html>
