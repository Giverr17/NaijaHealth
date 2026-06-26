<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentCompleted extends Notification
{
    use Queueable;

    public function __construct(public Appointment $appointment) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Appointment Completed — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your appointment has been marked as completed.")
            ->line("**Doctor:** {$this->appointment->doctor->name}")
            ->line("**Date:** {$this->appointment->appointment_date->format('F j, Y')}")
            ->action('View Consultation History', url('/dashboard/appointments'))
            ->line('Thank you for using NaijaHealth. We hope you are feeling better!');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'appointment_completed',
            'title' => 'Appointment Completed',
            'message' => "Your appointment with {$this->appointment->doctor->name} on {$this->appointment->appointment_date->format('M j')} has been completed.",
            'url' => '/dashboard/appointments',
            'icon' => '🎉',
        ];
    }
}
