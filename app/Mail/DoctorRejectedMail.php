<?php

namespace App\Mail;

use App\Models\DoctorVerification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DoctorRejectedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public DoctorVerification $verification,
        public string $reason
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Important: Regarding your NaijaHealth Verification',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.doctor.rejected',
            with: [
                'name' => $this->verification->user->name,
                'reason' => $this->reason,
            ],
        );
    }
}
