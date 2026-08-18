<?php

namespace App\Livewire\Records;

use App\Models\User;
use App\Services\PatientRecordService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Patient History – NaijaHealth')]
class ViewPatientHistory extends Component
{
    public User $patient;

    /** @var array */
    public array $history = [];

    public function mount(User $patient, PatientRecordService $service): void
    {
        $doctor = Auth::user();

        if (! $doctor->isVerifiedDoctor() && ! $doctor->isAdmin()) {
            abort(403, 'Only verified doctors may view patient records.');
        }

        if (! $service->canAccess($doctor, $patient)) {
            abort(403, 'You do not have permission to view this patient\'s records. Please request access first.');
        }

        $this->patient = $patient;
        $this->history = $service->getFullHistory($patient, $doctor);
    }

    public function render()
    {
        return view('livewire.records.view-patient-history', [
            'patient'       => $this->patient,
            'consultations' => $this->history['consultations'],
            'labOrders'     => $this->history['lab_orders'],
        ]);
    }
}
