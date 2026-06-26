<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PatientRepliedNotification extends Notification
{
    use Queueable;

    public function __construct(public Consultation $consultation) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Patient Replied to Consultation — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your patient has sent a new message in their consultation.")
            ->line("**Patient:** {$this->consultation->patient->name}")
            ->action('View Consultation', url("/doctor/consultations/{$this->consultation->id}"))
            ->line('Please review and respond at your earliest convenience.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type'    => 'patient_replied',
            'title'   => 'Patient Replied',
            'message' => "{$this->consultation->patient->name} sent a message in their consultation.",
            'url'     => "/doctor/consultations/{$this->consultation->id}",
            'icon'    => '💬',
        ];
    }
}
