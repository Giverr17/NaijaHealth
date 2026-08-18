<?php

namespace App\Notifications;

use App\Models\LabOrder;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LabResultReady extends Notification
{
    use Queueable;

    public function __construct(public LabOrder $order) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Lab Result is Ready — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("Your result for **{$this->order->test->name}** is now available.")
            ->action('View Result', route('lab.results.show', $this->order))
            ->line('Thank you for using NaijaHealth.');
    }

    public function toArray($notifiable): array
    {
        return [
            'type'    => 'lab_result_ready',
            'title'   => 'Lab Result Ready',
            'message' => "Your {$this->order->test->name} result is now available.",
            'url'     => route('lab.results.show', $this->order),
            'icon'    => '🧪',
        ];
    }
}
