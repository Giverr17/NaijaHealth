<?php

namespace App\Livewire\Records;

use App\Enums\AccessRequestStatus;
use App\Models\AccessRequest;
use App\Models\User;
use App\Notifications\RecordAccessRequested;
use App\Services\PatientRecordService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Request Record Access – NaijaHealth')]
class RequestAccess extends Component
{
    public User $patient;
    public string $reason = '';

    public function mount(User $patient, PatientRecordService $service): void
    {
        $user = Auth::user();

        if (! $user->isVerifiedDoctor() && ! $user->isAdmin()) {
            abort(403, 'Only verified doctors may request record access.');
        }

        $this->patient = $patient;

        // If doctor already has access, redirect to view
        if ($service->canAccess($user, $patient)) {
            $this->redirect(route('records.view', $patient), navigate: true);
        }
    }

    public function submitRequest(): void
    {
        $this->validate([
            'reason' => 'required|string|max:1000',
        ]);

        $doctor = Auth::user();

        $request = AccessRequest::create([
            'patient_id'   => $this->patient->id,
            'requester_id' => $doctor->id,
            'status'       => AccessRequestStatus::Pending,
            'reason'       => $this->reason,
            'doctor_state' => $doctor->state,
        ]);

        // Eager-load requester for the notification
        $request->load('requester');

        $this->patient->notify(new RecordAccessRequested($request));

        session()->flash('success', 'Access request sent. You will be notified when the patient responds.');

        $this->redirect(route('records.find'), navigate: true);
    }

    public function render()
    {
        return view('livewire.records.request-access');
    }
}
