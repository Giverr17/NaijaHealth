<?php

namespace App\Livewire\Doctor\Verification;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use App\Enums\DoctorVerificationStatus;
use App\Models\DoctorVerification;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.guest')]
class Verify extends Component
{
    use WithFileUploads;

    public int $step = 1;

    // Step 1 Fields
    public string $legal_name = '';
    public string $mdcn_number = '';
    public string $specialty = '';
    public string $experience_years = '';
    public string $nma_number = '';
    public string $hospital_name = '';
    public string $state = '';
    public string $lga = '';
    public string $hospital_address = '';

    // Step 2 Fields
    public $license_file;
    public $id_file;

    public function mount()
    {
        // If already submitted, redirect
        $verification = Auth::user()->doctorVerification;
        if ($verification) {
            if ($verification->status === DoctorVerificationStatus::Pending) {
                return redirect()->route('doctor.verification.pending');
            } elseif ($verification->status === DoctorVerificationStatus::Approved) {
                return redirect()->route('doctor.dashboard');
            } elseif ($verification->status === DoctorVerificationStatus::Rejected) {
                return redirect()->route('doctor.verification.rejected');
            }
        }
    }

    public function nextStep()
    {
        if ($this->step === 1) {
            $this->validate([
                'legal_name' => 'required|string|max:255',
                'mdcn_number' => 'required|string|unique:doctor_verifications,mdcn_number',
                'specialty' => 'required|string',
                'experience_years' => 'required|string',
                'hospital_name' => 'required|string|max:255',
                'state' => 'required|string',
                'lga' => 'required|string',
                'hospital_address' => 'required|string',
            ]);
        } elseif ($this->step === 2) {
            $this->validate([
                'license_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120', // 5MB max
                'id_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
        }

        $this->step++;
    }

    public function previousStep()
    {
        $this->step--;
    }

    public function submit()
    {
        // Final validation to be safe
        $this->validate([
            'legal_name' => 'required|string|max:255',
            'mdcn_number' => 'required|string|unique:doctor_verifications,mdcn_number',
            'specialty' => 'required|string',
            'experience_years' => 'required|string',
            'hospital_name' => 'required|string|max:255',
            'state' => 'required|string',
            'lga' => 'required|string',
            'hospital_address' => 'required|string',
            'license_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'id_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        // Store files privately
        $licensePath = $this->license_file->store('private/doctor_documents');
        $idPath = $this->id_file->store('private/doctor_documents');

        DoctorVerification::create([
            'user_id' => Auth::id(),
            'legal_name' => $this->legal_name,
            'mdcn_number' => $this->mdcn_number,
            'specialty' => $this->specialty,
            'experience_years' => $this->experience_years,
            'nma_number' => $this->nma_number,
            'hospital_name' => $this->hospital_name,
            'state' => $this->state,
            'lga' => $this->lga,
            'hospital_address' => $this->hospital_address,
            'license_file_path' => $licensePath,
            'id_file_path' => $idPath,
            'status' => DoctorVerificationStatus::Pending,
        ]);

        return redirect()->route('doctor.verification.pending');
    }

    public function render()
    {
        return view('livewire.doctor.verification.verify');
    }
}
