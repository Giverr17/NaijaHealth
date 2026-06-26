<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationAccepted extends Notification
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
            ->subject('Consultation Accepted — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your consultation request has been accepted by a doctor.")
            ->line("**Doctor:** {$this->consultation->doctor->name}")
            ->line("**Specialization:** {$this->consultation->doctor->specialization}")
            ->action('View My Consultations', url('/dashboard/consultations'))
            ->line('The doctor will review your symptoms and respond shortly. Stay healthy!');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'consultation_accepted',
            'title' => 'Consultation Accepted 🩺',
            'message' => "Dr. {$this->consultation->doctor->name} has accepted your consultation request.",
            'url' => '/dashboard/consultations',
            'icon' => '🩺',
        ];
    }
}
