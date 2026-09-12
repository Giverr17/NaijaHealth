<?php
// app/Livewire/Consultations/ConsultationThread.php

namespace App\Livewire\Consultations;

use Livewire\Component;
use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Events\MessageSent;
use App\Notifications\DoctorRepliedNotification;
use App\Notifications\PatientRepliedNotification;
use App\Services\PatientRecordService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\WithFileUploads;

class ConsultationThread extends Component
{
    use WithFileUploads;

    public Consultation $consultation;
    public string $newMessage = '';
    public $attachment;

    protected $rules = [
        'newMessage' => 'required_without:attachment|max:2000',
        'attachment' => 'nullable|image|max:5120', // Max 5MB images
    ];

    public function mount(Consultation $consultation): void
    {
        $this->consultation = $consultation;
    }

    public function sendMessage(): void
    {
        $this->validate();

        $path = null;
        if ($this->attachment) {
            $path = $this->attachment->store('consultation_attachments', 'public');
        }

        // Save message to database
        $message = ConsultationMessage::create([
            'consultation_id' => $this->consultation->id,
            'sender_id'       => Auth::id(),
            'message'         => $this->newMessage,
            'attachment_path' => $path,
        ]);

        $message->load('sender');

        // Check when the last notification was triggered to prevent spam
        $lastMessage = ConsultationMessage::where('consultation_id', $this->consultation->id)
            ->where('sender_id', Auth::id())
            ->where('id', '!=', $message->id)
            ->orderBy('created_at', 'desc')
            ->first();

        // Only notify if there are no prior messages or the last one was over 30 mins ago
        $shouldNotify = !$lastMessage || $lastMessage->created_at->diffInMinutes(now()) > 30;

        // Update consultation status and notify the other party
        $isDoctor = Auth::id() === $this->consultation->doctor_id;

        if ($isDoctor && in_array($this->consultation->status, [ConsultationStatus::Pending, ConsultationStatus::Active])) {
            $this->consultation->update(['status' => ConsultationStatus::Active]);

            if ($shouldNotify) {
                $this->consultation->patient
                    ->notify(new DoctorRepliedNotification($this->consultation));
            }
        }

        // If the patient sent a message and there is an assigned doctor, notify them
        if (! $isDoctor && $this->consultation->doctor_id && $shouldNotify) {
            $this->consultation->doctor
                ->notify(new PatientRepliedNotification($this->consultation));
        }

        // Broadcast to the private channel via Reverb (for instant Echo updates)
        try {
            broadcast(new MessageSent($message))->toOthers();
        } catch (\Exception $e) {
            // Reverb may not be running — silently continue
        }

        $this->newMessage = '';
        $this->reset('attachment');

        // Dispatch browser event to force-scroll to bottom after sending
        $this->dispatch('messageSent');
    }

    public function markAsRead()
    {
        // Mark messages from the other user as read
        ConsultationMessage::where('consultation_id', $this->consultation->id)
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }

    public function render()
    {
        // Automatically mark messages as read on every render/poll
        $this->markAsRead();
        // Always query fresh from DB — wire:poll and Echo refreshes both benefit from this
        $messages = ConsultationMessage::where('consultation_id', $this->consultation->id)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        $user = Auth::user();

        return view('livewire.consultations.consultation-thread', [
            'messages'   => $messages,
            'canAccess'  => $user->isDoctor() || $user->isAdmin()
                ? app(PatientRecordService::class)->canAccess($user, $this->consultation->patient)
                : null,
        ]);
    }
}