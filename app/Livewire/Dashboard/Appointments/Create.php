<?php

namespace App\Livewire\Dashboard\Appointments;

use App\Enums\AppointmentStatus;
use App\Enums\DoctorVerificationStatus;
use App\Models\Appointment;
use App\Models\User;
use App\Models\DoctorVerification;
use App\Notifications\AppointmentBooked;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Book Appointment – NaijaHealth')]
class Create extends Component
{
    public $doctor_id = '';
    public $appointment_date = '';
    public $appointment_time = '';
    public $reason = '';
    public $notes = '';

    // Available time slots (30-min intervals from 9am to 4pm)
    public $availableSlots = [];

    public function updatedDoctorId()
    {
        $this->loadSlots();
    }

    public function updatedAppointmentDate()
    {
        $this->loadSlots();
    }

    public function loadSlots()
    {
        $this->availableSlots = [];
        $this->appointment_time = '';

        if (!$this->doctor_id || !$this->appointment_date) {
            return;
        }

        // Generate all possible 30-min slots from 09:00 to 16:00
        $allSlots = [];
        for ($hour = 9; $hour <= 16; $hour++) {
            $allSlots[] = sprintf('%02d:00', $hour);
            if ($hour < 16) {
                $allSlots[] = sprintf('%02d:30', $hour);
            }
        }

        // Get already booked slots for this doctor on this date
        $bookedSlots = Appointment::where('doctor_id', $this->doctor_id)
            ->where('appointment_date', $this->appointment_date)
            ->whereNotIn('status', [AppointmentStatus::Cancelled])
            ->pluck('appointment_time')
            ->map(fn($t) => \Carbon\Carbon::parse($t)->format('H:i'))
            ->toArray();

        // Build available/booked status
        $this->availableSlots = collect($allSlots)->map(function ($slot) use ($bookedSlots) {
            return [
                'time' => $slot,
                'display' => \Carbon\Carbon::createFromFormat('H:i', $slot)->format('h:i A'),
                'available' => !in_array($slot, $bookedSlots),
            ];
        })->toArray();
    }

    public function selectSlot($time)
    {
        $this->appointment_time = $time;
    }

    public function submit()
    {
        $this->validate([
            'doctor_id' => 'required|exists:users,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|string',
            'reason' => 'required|string|max:255',
        ]);

        // Double-check slot is still available
        $exists = Appointment::where('doctor_id', $this->doctor_id)
            ->where('appointment_date', $this->appointment_date)
            ->where('appointment_time', $this->appointment_time)
            ->whereNotIn('status', [AppointmentStatus::Cancelled])
            ->exists();

        if ($exists) {
            $this->addError('appointment_time', 'This time slot was just booked. Please select another.');
            $this->loadSlots();
            return;
        }

        $appointment = Appointment::create([
            'patient_id' => Auth::id(),
            'doctor_id' => $this->doctor_id,
            'appointment_date' => $this->appointment_date,
            'appointment_time' => $this->appointment_time,
            'status' => AppointmentStatus::Pending,
            'visit_type' => $this->reason,
            'notes' => $this->notes,
        ]);

        $doctor = User::find($this->doctor_id);
        if ($doctor) {
            $doctor->notify(new AppointmentBooked($appointment));
        }

        session()->flash('success', 'Appointment booked successfully! Awaiting doctor confirmation.');
        return redirect()->route('dashboard.appointments.index');
    }

    public function render()
    {
        $verifiedDoctorIds = DoctorVerification::where('status', DoctorVerificationStatus::Approved)->pluck('user_id');
        $doctors = User::whereIn('id', $verifiedDoctorIds)->get();

        return view('livewire.dashboard.appointments.create', [
            'doctors' => $doctors,
        ]);
    }
}
