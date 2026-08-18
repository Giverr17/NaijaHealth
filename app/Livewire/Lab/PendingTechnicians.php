<?php

namespace App\Livewire\Lab;

use App\Models\LabTechnicianProfile;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Pending Lab Technicians – NaijaHealth')]
class PendingTechnicians extends Component
{
    public function mount(): void
    {
        $user = Auth::user();

        // Accessible to admins and verified doctors only
        if (! ($user->isAdmin() || $user->isVerifiedDoctor())) {
            abort(403, 'You do not have permission to verify lab technicians.');
        }
    }

    public function verify(int $profileId): void
    {
        $profile = LabTechnicianProfile::findOrFail($profileId);

        $profile->update([
            'verified'       => true,
            'verified_by_id' => Auth::id(),
            'verified_at'    => now(),
        ]);

        session()->flash('success', "Lab technician {$profile->user->name} has been verified.");
    }

    public function render()
    {
        $pending = LabTechnicianProfile::with('user', 'verifiedBy')
            ->where('verified', false)
            ->latest()
            ->get();

        return view('livewire.lab.pending-technicians', compact('pending'));
    }
}
