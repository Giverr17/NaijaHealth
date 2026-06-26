<?php

namespace App\Notifications;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AppointmentBooked extends Notification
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
            ->subject('New Appointment Request — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("A patient has booked an appointment with you.")
            ->line("**Patient:** {$this->appointment->patient->name}")
            ->line("**Date:** {$this->appointment->appointment_date->format('F j, Y')}")
            ->line("**Time:** " . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A'))
            ->line("**Reason:** {$this->appointment->visit_type}")
            ->action('View Appointment', url('/doctor/appointments'))
            ->line('Please confirm or decline this appointment at your earliest convenience.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type' => 'appointment_booked',
            'title' => 'New Appointment Request',
            'message' => "{$this->appointment->patient->name} has booked an appointment on {$this->appointment->appointment_date->format('M j')} at " . \Carbon\Carbon::parse($this->appointment->appointment_time)->format('h:i A') . ".",
            'url' => '/doctor/appointments',
            'icon' => '📅',
        ];
    }
}
