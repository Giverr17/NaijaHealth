<?php

namespace App\Notifications;

use App\Enums\AccessRequestStatus;
use App\Models\AccessRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecordAccessResolved extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public AccessRequest $accessRequest) {}

    public function via($notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $patient  = $this->accessRequest->patient;
        $approved = $this->accessRequest->status === AccessRequestStatus::Approved;
        $decision = $approved ? 'approved' : 'denied';

        $mail = (new MailMessage)
            ->subject("Record Access Request {$decision} — NaijaHealth")
            ->greeting("Hello {$notifiable->name},")
            ->line("{$patient->name} has {$decision} your request to access their medical records.");

        if ($approved) {
            $expiry = $this->accessRequest->expires_at?->format('F j, Y \a\t h:i A') ?? '48 hours from now';
            $mail->line("**Access expires:** {$expiry}")
                 ->action('View Patient Records', url("/records/view/{$patient->id}"));
        }

        return $mail->line('Thank you for using NaijaHealth.');
    }

    public function toArray($notifiable): array
    {
        $patient  = $this->accessRequest->patient;
        $approved = $this->accessRequest->status === AccessRequestStatus::Approved;
        $decision = $approved ? 'approved' : 'denied';

        return [
            'type'    => 'record_access_resolved',
            'title'   => "Record Access Request {$decision}",
            'message' => "{$patient->name} has {$decision} your request to access their medical records.",
            'url'     => $approved ? "/records/view/{$patient->id}" : '/records/find',
            'icon'    => $approved ? '✅' : '❌',
            'access_request_id' => $this->accessRequest->id,
        ];
    }
}
