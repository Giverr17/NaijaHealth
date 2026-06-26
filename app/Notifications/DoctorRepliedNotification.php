<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class DoctorRepliedNotification extends Notification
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
            ->subject('Your Doctor Has Replied — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("Dr. {$this->consultation->doctor->name} has replied to your consultation.")
            ->action('View Consultation', url("/dashboard/consultations/{$this->consultation->id}"))
            ->line('Log in to read the reply and continue your conversation.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type'    => 'doctor_replied',
            'title'   => 'Doctor Replied 🩺',
            'message' => "Dr. {$this->consultation->doctor->name} replied to your consultation.",
            'url'     => "/dashboard/consultations/{$this->consultation->id}",
            'icon'    => '🩺',
        ];
    }
}
