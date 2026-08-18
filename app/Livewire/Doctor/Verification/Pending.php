<?php

namespace App\Livewire\Doctor\Verification;

use App\Enums\DoctorVerificationStatus;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.guest')]
class Pending extends Component
{
    public $verification;

    public function mount()
    {
        $this->verification = Auth::user()->doctorVerification;

        if (!$this->verification || $this->verification->status !== DoctorVerificationStatus::Pending) {
            return redirect()->route('doctor.verify');
        }
    }

    public function refreshStatus()
    {
        $this->verification->refresh();
        
        if ($this->verification->status === DoctorVerificationStatus::Approved) {
            return redirect()->route('doctor.dashboard');
        } elseif ($this->verification->status === DoctorVerificationStatus::Rejected) {
            return redirect()->route('doctor.verification.rejected');
        }
    }

    public function render()
    {
        return view('livewire.doctor.verification.pending');
    }
}
