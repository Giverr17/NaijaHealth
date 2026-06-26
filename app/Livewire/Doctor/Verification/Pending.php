<?php

namespace App\Livewire\Doctor\Verification;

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

        if (!$this->verification || $this->verification->status !== 'pending') {
            return redirect()->route('doctor.verify');
        }
    }

    public function refreshStatus()
    {
        $this->verification->refresh();
        
        if ($this->verification->status === 'approved') {
            return redirect()->route('doctor.dashboard');
        } elseif ($this->verification->status === 'rejected') {
            return redirect()->route('doctor.verification.rejected');
        }
    }

    public function render()
    {
        return view('livewire.doctor.verification.pending');
    }
}
