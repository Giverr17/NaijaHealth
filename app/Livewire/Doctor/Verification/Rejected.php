<?php

namespace App\Livewire\Doctor\Verification;

use App\Enums\DoctorVerificationStatus;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.guest')]
class Rejected extends Component
{
    public $verification;

    public function mount()
    {
        $this->verification = Auth::user()->doctorVerification;

        if (!$this->verification || $this->verification->status !== DoctorVerificationStatus::Rejected) {
            return redirect()->route('doctor.verify');
        }
    }

    public function resubmit()
    {
        // Delete old files if necessary, or just delete the row and redirect to form
        if ($this->verification) {
            $this->verification->delete();
        }

        return redirect()->route('doctor.verify');
    }

    public function render()
    {
        return view('livewire.doctor.verification.rejected');
    }
}
