<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationRequested extends Notification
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
            ->subject('New Consultation Request — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("A patient has requested a consultation with you.")
            ->line("**Patient:** {$this->consultation->patient->name}")
            ->line("**Symptoms:** {$this->consultation->symptoms_summary}")
            ->action('View Consultations', url('/doctor/consultations'))
            ->line('Please review and accept or decline this consultation request at your earliest convenience.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'consultation_requested',
            'title' => 'New Consultation Request',
            'message' => "{$this->consultation->patient->name} has requested a consultation: " . \Str::limit($this->consultation->symptoms_summary, 60),
            'url' => '/doctor/consultations',
            'icon' => '🩺',
        ];
    }
}
