<?php

namespace App\Livewire\Dashboard\Appointments;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Notifications\AppointmentCancelled;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('My Appointments – NaijaHealth')]
class Index extends Component
{
    use WithPagination;

    public $statusFilter = '';

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function cancel($id)
    {
        $appointment = Appointment::where('patient_id', Auth::id())->with('doctor')->findOrFail($id);

        if ($appointment->status === AppointmentStatus::Pending) {
            $appointment->update(['status' => AppointmentStatus::Cancelled]);
            if ($appointment->doctor) {
                $appointment->doctor->notify(new AppointmentCancelled($appointment, 'patient'));
            }
            session()->flash('success', 'Appointment cancelled.');
        }
    }

    public function render()
    {
        $appointments = Appointment::where('patient_id', Auth::id())
            ->with('doctor')
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->latest('appointment_date')
            ->paginate(10);

        return view('livewire.dashboard.appointments.index', [
            'appointments' => $appointments,
        ]);
    }
}
