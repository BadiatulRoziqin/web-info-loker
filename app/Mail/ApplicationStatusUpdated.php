<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ApplicationStatusUpdated extends Mailable
{
    use Queueable, SerializesModels;

    public $application;

    public function __construct(Application $application)
    {
        $this->application = $application;
    }

    public function envelope(): Envelope
    {
        $statusMap = [
            'diterima' => 'Diterima',
            'ditolak' => 'Ditolak',
            'diproses' => 'Diproses',
        ];

        $statusKey = $this->application->status ?? 'diproses';
        $statusText = $statusMap[$statusKey] ?? ucfirst($statusKey);

        return new Envelope(
            subject: 'Status Lamaran ' . $statusText . ' - ' . $this->application->job->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.application-status-updated',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
