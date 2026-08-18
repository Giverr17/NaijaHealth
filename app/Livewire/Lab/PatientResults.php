<?php

namespace App\Livewire\Lab;

use App\Models\LabOrder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('My Lab Results – NaijaHealth')]
class PatientResults extends Component
{
    use WithPagination;

    public function render()
    {
        $orders = LabOrder::where('patient_id', Auth::id())
            ->with(['doctor', 'test', 'result'])
            ->latest()
            ->paginate(10);

        return view('livewire.lab.patient-results', compact('orders'));
    }
}
