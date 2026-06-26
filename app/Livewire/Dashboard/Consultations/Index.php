<?php

namespace App\Livewire\Dashboard\Consultations;

use App\Models\Consultation;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('My Consultations – NaijaHealth')]
class Index extends Component
{
    use WithPagination;

    public $statusFilter = '';

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $consultations = Consultation::where('patient_id', Auth::id())
            ->with('doctor')
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        return view('livewire.dashboard.consultations.index', [
            'consultations' => $consultations,
        ]);
    }
}
