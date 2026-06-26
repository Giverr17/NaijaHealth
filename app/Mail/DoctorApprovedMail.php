<?php

namespace App\Mail;

use App\Models\DoctorVerification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DoctorApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public DoctorVerification $verification)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Congratulations! Your NaijaHealth Verification is Approved',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.doctor.approved',
            with: [
                'name' => $this->verification->user->name,
                'mdcn_number' => $this->verification->mdcn_number,
            ],
        );
    }
}
