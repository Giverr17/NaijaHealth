<?php

namespace App\Notifications;

use App\Models\Consultation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ConsultationResolved extends Notification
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
            ->subject('Consultation Resolved — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your consultation has been marked as resolved.")
            ->line("**Doctor:** {$this->consultation->doctor->name}")
            ->action('View Consultation History', url('/dashboard/consultations'))
            ->line('We hope you received the help you needed. If your symptoms persist, please book a new consultation or visit your nearest clinic.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'consultation_resolved',
            'title' => 'Consultation Resolved',
            'message' => "Your consultation with Dr. {$this->consultation->doctor->name} has been marked as resolved.",
            'url' => '/dashboard/consultations',
            'icon' => '✅',
        ];
    }
}
