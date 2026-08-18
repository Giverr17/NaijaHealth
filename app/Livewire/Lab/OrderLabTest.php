<?php

namespace App\Livewire\Lab;

use App\Enums\UserRole;
use App\Models\LabOrder;
use App\Models\LabTest;
use App\Models\User;
use App\Services\LabService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Order Lab Test – NaijaHealth')]
class OrderLabTest extends Component
{
    public $patient_id = '';
    public $lab_test_id = '';
    public $clinical_notes = '';

    public function submit(LabService $lab)
    {
        $this->validate([
            'patient_id'     => 'required|exists:users,id',
            'lab_test_id'    => 'required|exists:lab_tests,id',
            'clinical_notes' => 'nullable|string|max:1000',
        ]);

        $patient = User::where('role', UserRole::Patient)->findOrFail($this->patient_id);
        $test = LabTest::where('is_active', true)->findOrFail($this->lab_test_id);

        $lab->orderTest($patient, Auth::user(), $test, $this->clinical_notes ?: null);

        $this->reset(['patient_id', 'lab_test_id', 'clinical_notes']);
        session()->flash('success', 'Lab test ordered successfully.');
    }

    public function render()
    {
        return view('livewire.lab.order-lab-test', [
            'patients' => User::where('role', UserRole::Patient)->orderBy('name')->get(),
            'tests' => LabTest::where('is_active', true)->orderBy('name')->get(),
            'recentOrders' => LabOrder::where('doctor_id', Auth::id())
                ->with(['patient', 'test'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
