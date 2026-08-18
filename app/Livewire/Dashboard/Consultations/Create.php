<?php

namespace App\Livewire\Dashboard\Consultations;

use App\Enums\ConsultationStatus;
use App\Enums\DoctorVerificationStatus;
use App\Models\Consultation;
use App\Models\User;
use App\Models\DoctorVerification;
use App\Notifications\ConsultationRequested;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Request Consultation – NaijaHealth')]
class Create extends Component
{
    public $doctor_id = '';
    public $symptoms_category = '';
    public $symptoms_summary = '';

    public function submit()
    {
        $this->validate([
            'symptoms_summary' => 'required|string|min:10|max:2000',
            'symptoms_category' => 'required|string',
        ]);

        $consultation = Consultation::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $this->doctor_id ?: null,
            'symptoms_summary' => "[{$this->symptoms_category}] " . $this->symptoms_summary,
            'status' => ConsultationStatus::Pending,
        ]);

        if ($this->doctor_id) {
            $doctor = User::find($this->doctor_id);
            if ($doctor) {
                $doctor->notify(new ConsultationRequested($consultation));
            }
        }

        session()->flash('success', 'Consultation request submitted successfully!');
        return redirect()->route('dashboard.consultations.index');
    }

    public function render()
    {
        // Get verified doctors
        $verifiedDoctorIds = DoctorVerification::where('status', DoctorVerificationStatus::Approved)->pluck('user_id');
        $doctors = User::whereIn('id', $verifiedDoctorIds)->get();

        return view('livewire.dashboard.consultations.create', [
            'doctors' => $doctors,
        ]);
    }
}
