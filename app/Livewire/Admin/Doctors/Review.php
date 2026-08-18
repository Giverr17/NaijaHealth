<?php

namespace App\Livewire\Admin\Doctors;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Enums\DoctorVerificationStatus;
use App\Models\DoctorVerification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\DoctorApprovedMail;
use App\Mail\DoctorRejectedMail;

#[Layout('layouts.app')]
class Review extends Component
{
    public DoctorVerification $verification;

    public $showRejectModal = false;
    public $rejection_reason = '';

    public function mount(DoctorVerification $verification)
    {
        $this->verification = $verification;
    }

    public function downloadDocument($type)
    {
        $path = $type === 'license' ? $this->verification->license_file_path : $this->verification->id_file_path;
        
        if (Storage::exists($path)) {
            return Storage::download($path);
        }
        
        session()->flash('error', 'File not found on server.');
    }

    public function approve()
    {
        $this->verification->update([
            'status' => DoctorVerificationStatus::Approved,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id(),
            'rejection_reason' => null
        ]);

        // Send approval email
        Mail::to($this->verification->user->email)->send(new DoctorApprovedMail($this->verification));

        session()->flash('success', 'Doctor successfully verified and approved.');
        return redirect()->route('admin.doctors.pending');
    }

    public function reject()
    {
        $this->validate([
            'rejection_reason' => 'required|string|min:10'
        ]);

        $this->verification->update([
            'status' => DoctorVerificationStatus::Rejected,
            'reviewed_at' => now(),
            'reviewed_by' => Auth::id(),
            'rejection_reason' => $this->rejection_reason
        ]);

        // Send rejection email
        Mail::to($this->verification->user->email)->send(new DoctorRejectedMail($this->verification, $this->rejection_reason));

        session()->flash('success', 'Application rejected. The doctor has been notified.');
        return redirect()->route('admin.doctors.pending');
    }

    public function render()
    {
        return view('livewire.admin.doctors.review');
    }
}
