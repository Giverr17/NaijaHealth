<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentCancelled extends Notification
{
    use Queueable;

    public function __construct(
        public Appointment $appointment,
        public string $cancelledBy = 'doctor' // 'doctor' | 'patient'
    ) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $who = $this->cancelledBy === 'doctor'
            ? $this->appointment->doctor->name
            : $this->appointment->patient->name;

        return (new MailMessage)
            ->subject('Appointment Cancelled — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("An appointment has been cancelled.")
            ->line("**Cancelled by:** {$who}")
            ->line("**Date was:** {$this->appointment->appointment_date->format('F j, Y')}")
            ->line("**Time was:** " . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A'))
            ->action('Book a New Appointment', url('/dashboard/appointments/create'))
            ->line('We apologize for the inconvenience. Please rebook at a convenient time.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'appointment_cancelled',
            'title' => 'Appointment Cancelled',
            'message' => "Your appointment on {$this->appointment->appointment_date->format('M j')} at " . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A') . " has been cancelled.",
            'url' => $this->cancelledBy === 'doctor' ? '/dashboard/appointments' : '/doctor/appointments',
            'icon' => '❌',
        ];
    }
}
