<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentConfirmed extends Notification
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
            ->subject('Appointment Confirmed — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("Great news! Your appointment has been confirmed.")
            ->line("**Doctor:** {$this->appointment->doctor->name}")
            ->line("**Date:** {$this->appointment->appointment_date->format('F j, Y')}")
            ->line("**Time:** " . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A'))
            ->action('View My Appointments', url('/dashboard/appointments'))
            ->line('Please arrive 10 minutes early. We look forward to seeing you!');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'appointment_confirmed',
            'title' => 'Appointment Confirmed! ✅',
            'message' => "Your appointment with {$this->appointment->doctor->name} on {$this->appointment->appointment_date->format('M j')} at " . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A') . " has been confirmed.",
            'url' => '/dashboard/appointments',
            'icon' => '✅',
        ];
    }
}
