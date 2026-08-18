<?php

namespace App\Livewire\Records;

use App\Enums\AccessRequestStatus;
use App\Models\AccessRequest;
use App\Notifications\RecordAccessResolved;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Access Requests – NaijaHealth')]
class PendingAccessRequests extends Component
{
    public function mount(): void
    {
        if (! Auth::user()->isPatient()) {
            abort(403, 'Only patients can manage their record access requests.');
        }
    }

    public function approve(int $requestId): void
    {
        $request = AccessRequest::where('patient_id', Auth::id())
            ->where('status', AccessRequestStatus::Pending)
            ->findOrFail($requestId);

        $request->update([
            'status'       => AccessRequestStatus::Approved,
            'approved_at'  => now(),
            'responded_at' => now(),
            'expires_at'   => now()->addHours(48),
        ]);

        $request->load(['patient', 'requester']);
        $request->requester->notify(new RecordAccessResolved($request));

        session()->flash('success', "Access granted to Dr. {$request->requester->name} for 48 hours.");
    }

    public function deny(int $requestId): void
    {
        $request = AccessRequest::where('patient_id', Auth::id())
            ->where('status', AccessRequestStatus::Pending)
            ->findOrFail($requestId);

        $request->update([
            'status'       => AccessRequestStatus::Denied,
            'responded_at' => now(),
        ]);

        $request->load(['patient', 'requester']);
        $request->requester->notify(new RecordAccessResolved($request));

        session()->flash('success', "Request from Dr. {$request->requester->name} has been denied.");
    }

    public function render()
    {
        $pending = AccessRequest::with('requester')
            ->where('patient_id', Auth::id())
            ->where('status', AccessRequestStatus::Pending)
            ->latest()
            ->get();

        $history = AccessRequest::with('requester')
            ->where('patient_id', Auth::id())
            ->whereIn('status', [AccessRequestStatus::Approved, AccessRequestStatus::Denied, AccessRequestStatus::Expired])
            ->latest()
            ->limit(10)
            ->get();

        return view('livewire.records.pending-access-requests', compact('pending', 'history'));
    }
}
