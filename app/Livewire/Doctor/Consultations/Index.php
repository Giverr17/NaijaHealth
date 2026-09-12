<?php

namespace App\Livewire\Doctor\Consultations;

use App\Enums\ConsultationStatus;
use App\Models\Consultation;
use App\Notifications\ConsultationAccepted;
use App\Notifications\ConsultationResolved;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Patient Consultations – NaijaHealth')]
class Index extends Component
{
    use WithPagination;

    public $statusFilter = '';

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function accept($id)
    {
        $consultation = Consultation::where('doctor_id', Auth::id())
            ->orWhereNull('doctor_id')
            ->with('patient')
            ->findOrFail($id);
            
        $consultation->update([
            'status' => ConsultationStatus::Active,
            'doctor_id' => Auth::id(),
        ]);
        
        $consultation->patient->notify(new ConsultationAccepted($consultation));
        
        session()->flash('success', 'Consultation accepted. You can now converse with the patient.');
        
        return redirect()->route('doctor.consultations.show', $consultation);
    }

    public function resolveConsultation($id)
    {
        $consultation = Consultation::where('doctor_id', Auth::id())->with('patient')->findOrFail($id);
        $consultation->update(['status' => ConsultationStatus::Resolved, 'resolved_at' => now()]);
        $consultation->patient->notify(new ConsultationResolved($consultation));
        session()->flash('success', 'Consultation marked as resolved.');
    }

    public function render()
    {
        $consultations = Consultation::where(function ($q) {
                $q->where('doctor_id', Auth::id())
                  ->orWhereNull('doctor_id');
            })
            ->with('patient')
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest()
            ->paginate(10);

        return view('livewire.doctor.consultations.index', [
            'consultations' => $consultations,
        ]);
    }
}
