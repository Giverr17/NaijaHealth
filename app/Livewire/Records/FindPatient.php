<?php

namespace App\Livewire\Records;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\PatientRecordService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Find Patient Records – NaijaHealth')]
class FindPatient extends Component
{
    public string $query = '';

    /** @var \Illuminate\Support\Collection|null */
    public $results = null;

    public function mount(): void
    {
        if (! Auth::user()->isVerifiedDoctor() && ! Auth::user()->isAdmin()) {
            abort(403, 'Only verified doctors may search patient records.');
        }
    }

    public function search(): void
    {
        $this->validate([
            'query' => 'required|string|min:2',
        ]);

        $this->results = User::where('role', UserRole::Patient)
            ->where(function ($q) {
                $q->where('patient_uid', $this->query)
                  ->orWhere('name', 'like', '%' . $this->query . '%')
                  ->orWhere('phone', 'like', '%' . $this->query . '%');
            })
            ->limit(20)
            ->get();
    }

    public function render()
    {
        $service = app(PatientRecordService::class);
        $doctor  = Auth::user();

        return view('livewire.records.find-patient', [
            'service' => $service,
            'doctor'  => $doctor,
        ]);
    }
}
