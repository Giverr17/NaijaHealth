<?php

namespace App\Notifications;

use App\Models\AccessRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecordAccessRequested extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public AccessRequest $accessRequest) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $doctor = $this->accessRequest->requester;

        return (new MailMessage)
            ->subject('Medical Record Access Request — NaijaHealth')
            ->greeting("Hello {$notifiable->name},")
            ->line("Dr. {$doctor->name} has requested access to your full medical records.")
            ->line("**Doctor:** {$doctor->name}")
            ->line("**State:** " . ($doctor->state ?? 'Not specified'))
            ->line("**Reason:** " . ($this->accessRequest->reason ?? 'No reason provided'))
            ->line('Access will expire automatically after 48 hours if approved.')
            ->action('Review Request', url('/records/pending-requests'))
            ->line('You can approve or deny this request at any time from your dashboard.');
    }

    public function toArray($notifiable): array
    {
        $doctor = $this->accessRequest->requester;

        return [
            'type'    => 'record_access_requested',
            'title'   => 'Medical Record Access Request',
            'message' => "Dr. {$doctor->name} ({$doctor->state}) has requested access to your medical records.",
            'url'     => '/records/pending-requests',
            'icon'    => '🔒',
            'access_request_id' => $this->accessRequest->id,
        ];
    }
}
