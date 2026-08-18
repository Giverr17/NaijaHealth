<?php

namespace App\Livewire\Doctor\Appointments;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Notifications\AppointmentConfirmed;
use App\Notifications\AppointmentCancelled;
use App\Notifications\AppointmentCompleted;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Manage Appointments – NaijaHealth')]
class Index extends Component
{
    use WithPagination;

    public $statusFilter = '';
    public $dateFilter = '';

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function updatingDateFilter()
    {
        $this->resetPage();
    }

    public function confirm($id)
    {
        $appointment = Appointment::where('doctor_id', Auth::id())->with('patient')->findOrFail($id);
        $appointment->update(['status' => AppointmentStatus::Confirmed]);
        $appointment->patient->notify(new AppointmentConfirmed($appointment));
        session()->flash('success', 'Appointment confirmed.');
    }

    public function cancel($id)
    {
        $appointment = Appointment::where('doctor_id', Auth::id())->with('patient')->findOrFail($id);
        $appointment->update(['status' => AppointmentStatus::Cancelled]);
        $appointment->patient->notify(new AppointmentCancelled($appointment, 'doctor'));
        session()->flash('success', 'Appointment cancelled.');
    }

    public function complete($id)
    {
        $appointment = Appointment::where('doctor_id', Auth::id())->with('patient')->findOrFail($id);
        $appointment->update(['status' => AppointmentStatus::Completed]);
        $appointment->patient->notify(new AppointmentCompleted($appointment));
        session()->flash('success', 'Appointment marked as completed.');
    }

    public function render()
    {
        $appointments = Appointment::where('doctor_id', Auth::id())
            ->with('patient')
            ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
            ->when($this->dateFilter, fn($q) => $q->whereDate('appointment_date', $this->dateFilter))
            ->latest('appointment_date')
            ->paginate(10);

        $stats = [
            'today' => Appointment::where('doctor_id', Auth::id())->whereDate('appointment_date', today())->count(),
            'pending' => Appointment::where('doctor_id', Auth::id())->where('status', AppointmentStatus::Pending)->count(),
            'confirmed' => Appointment::where('doctor_id', Auth::id())->where('status', AppointmentStatus::Confirmed)->count(),
        ];

        return view('livewire.doctor.appointments.index', [
            'appointments' => $appointments,
            'stats' => $stats,
        ]);
    }
}
